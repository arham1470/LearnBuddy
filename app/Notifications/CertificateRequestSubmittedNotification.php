<?php

namespace App\Notifications;

use App\Models\Course;
use App\Models\User;
use App\Models\UserNotificationPreference;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CertificateRequestSubmittedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [10, 60, 180];

    public function __construct(
        public Course $course,
        public User $student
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
            ->subject("Certificate Approval Requested: {$this->course->title} · NCIIT CAMPUS")
            ->greeting("Hello {$notifiable->name},")
            ->line("**{$this->student->name}** has completed **{$this->course->title}** and requested certificate approval.")
            ->action('Review Certificate Requests', route('management.certificates.approvals'))
            ->line('Please review the student\'s completion and approve or reject the certificate request.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'certificate_request_submitted',
            'title' => 'Certificate Approval Requested',
            'body' => "{$this->student->name} requested a certificate for '{$this->course->title}'.",
            'icon' => 'fas fa-award',
            'action_url' => route('management.certificates.approvals'),
            'metadata' => [
                'course_id' => $this->course->id,
                'student_id' => $this->student->id,
            ],
        ];
    }
}
