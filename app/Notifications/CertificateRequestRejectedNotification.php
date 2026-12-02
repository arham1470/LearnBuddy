<?php

namespace App\Notifications;

use App\Models\Course;
use App\Models\UserNotificationPreference;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CertificateRequestRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [10, 60, 180];

    public function __construct(
        public Course $course,
        public string $reason
    ) {}

    public function via(object $notifiable): array
    {
        $prefs = UserNotificationPreference::forUser($notifiable);
        $channels = [];

        if ($prefs->canReceive('enrollment', 'database')) {
            $channels[] = 'database';
        }

        if ($prefs->canReceive('enrollment', 'mail')) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Certificate Request Update: {$this->course->title} · NCIIT CAMPUS")
            ->greeting("Hello {$notifiable->name},")
            ->line("Your certificate request for **{$this->course->title}** was not approved at this time.")
            ->line("Instructor Feedback: **{$this->reason}**")
            ->action('View Certificate Eligibility', route('certificates.eligibility', $this->course))
            ->line('You may address the feedback and submit a new request from the course eligibility page.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'certificate_request_rejected',
            'title' => 'Certificate Request Returned',
            'body' => "Your certificate request for '{$this->course->title}' requires attention: {$this->reason}",
            'icon' => 'fas fa-exclamation-circle',
            'action_url' => route('certificates.eligibility', $this->course),
            'metadata' => [
                'course_id' => $this->course->id,
                'reason' => $this->reason,
            ],
        ];
    }
}
