<?php

namespace Database\Seeders;

use App\Models\SupportMessage;
use App\Models\User;
use Illuminate\Database\Seeder;

class SupportMessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@learnbuddy.lk')->first();
        $student = User::where('email', 'student@learnbuddy.lk')->first();

        $tickets = [
            [
                'user_id' => $student?->id,
                'name' => 'Chamari Silva',
                'email' => 'student@learnbuddy.lk',
                'phone' => '+94771000003',
                'subject' => 'Inquiry regarding physical batch session timings',
                'category' => 'courses',
                'message' => "Hello LearnBuddy Team,\n\nI am enrolled in the Full-Stack Web Development batch in Colombo. Could you please confirm if Saturday sessions start at 9:00 AM or 9:30 AM?\n\nThank you,\nChamari",
                'status' => SupportMessage::STATUS_PENDING,
                'admin_reply' => null,
                'replied_at' => null,
                'replied_by' => null,
                'ip_address' => '127.0.0.1',
                'created_at' => now()->subHours(3),
            ],
            [
                'user_id' => null,
                'name' => 'Kasun Wickramasinghe',
                'email' => 'kasun.w@example.com',
                'phone' => '+94712345678',
                'subject' => 'Payment receipt verification for Batch 04',
                'category' => 'billing',
                'message' => "Hi Support,\n\nI made an online bank transfer of LKR 45,000 yesterday for course registration. My order number is LB-89211. Could you please verify the payment so I can get access to course materials?\n\nBest regards,\nKasun",
                'status' => SupportMessage::STATUS_PENDING,
                'admin_reply' => null,
                'replied_at' => null,
                'replied_by' => null,
                'ip_address' => '127.0.0.1',
                'created_at' => now()->subHours(6),
            ],
            [
                'user_id' => null,
                'name' => 'Sanduni Jayaratne',
                'email' => 'sanduni.j@example.com',
                'phone' => '+94765432109',
                'subject' => 'Password reset link not received',
                'category' => 'account',
                'message' => "Dear Team,\n\nI requested a password reset link to my registered email address, but I have not received it yet. Can someone help reset my access?\n\nThanks,\nSanduni",
                'status' => SupportMessage::STATUS_REPLIED,
                'admin_reply' => "Hello Sanduni,\n\nWe checked our mail delivery logs and resent your verification OTP. Please also check your Spam/Junk folder. Your account access has been refreshed.\n\nWarm regards,\nLearnBuddy Support Team",
                'replied_at' => now()->subHours(12),
                'replied_by' => $admin?->id,
                'ip_address' => '127.0.0.1',
                'created_at' => now()->subDays(1),
            ],
            [
                'user_id' => null,
                'name' => 'Ruwan Bandara',
                'email' => 'ruwan.b@example.com',
                'phone' => '+94701122334',
                'subject' => 'Video player buffering issue in lesson 4',
                'category' => 'technical',
                'message' => "Hello,\n\nThe video player on Lesson 4 keeps buffering even though my connection is high speed. Is there an issue with the video stream?\n\nRuwan",
                'status' => SupportMessage::STATUS_REPLIED,
                'admin_reply' => "Hi Ruwan,\n\nThank you for notifying us. The video CDN cache has been purged and optimized for Sri Lankan ISPs. It should now stream smoothly at 1080p and 720p.\n\nLearnBuddy Support Team",
                'replied_at' => now()->subDay(),
                'replied_by' => $admin?->id,
                'ip_address' => '127.0.0.1',
                'created_at' => now()->subDays(2),
            ],
        ];

        foreach ($tickets as $ticket) {
            SupportMessage::create($ticket);
        }
    }
}
