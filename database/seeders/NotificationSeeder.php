<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();

        foreach ($users as $user) {
            // Create sample notifications
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Welcome to Restaurant Management System',
                'message' => 'We are happy to have you onboard! Start managing your restaurant efficiently.',
                'type' => 'system',
                'is_read' => false,
                'sent_at' => now()->subDays(1),
            ]);

            Notification::create([
                'user_id' => $user->id,
                'title' => 'System Update',
                'message' => 'New features have been added to the system. Check out the analytics dashboard!',
                'type' => 'system',
                'is_read' => false,
                'sent_at' => now()->subHours(5),
            ]);
        }

        $this->command->info('Notifications created successfully!');
    }
}