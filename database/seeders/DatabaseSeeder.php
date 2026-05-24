<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Task;
use App\Models\Reminder;
use App\Models\TaskNote;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Dynamically get emails of all existing users in the database
        $existingEmails = User::pluck('email')->toArray();
        
        // Ensure test and demo accounts are always included
        $emails = array_unique(array_merge(['test@example.com', 'demo@example.com'], $existingEmails));

        foreach ($emails as $email) {
            // Find or create user
            $user = User::where('email', $email)->first();
            if ($user) {
                // Clean old user-specific data to ensure seeding is repeatable and clean
                DB::connection('mongodb')->table('tasks')->where('user_id', $user->id)->delete();
                DB::connection('mongodb')->table('categories')->where('user_id', $user->id)->delete();
                DB::connection('mongodb')->table('reminders')->where('user_id', $user->id)->delete();
                DB::connection('mongodb')->table('task_notes')->where('user_id', $user->id)->delete();
                DB::connection('mongodb')->table('activity_logs')->where('user_id', $user->id)->delete();
            } else {
                $user = User::create([
                    'name' => $email === 'demo@example.com' ? 'Demo Planner' : 'Test User',
                    'email' => $email,
                    'password' => Hash::make('password'),
                    'timezone' => 'Asia/Kolkata',
                    'avatar' => null,
                    'notification_preferences' => [
                        'theme' => 'dark',
                        'email' => true,
                        'browser' => true,
                        'quiet_hours' => false,
                    ]
                ]);
            }

            // 1. Seed high-quality categories
            $categoriesData = [
                ['name' => 'Work & Projects', 'color' => '#3B82F6', 'icon' => 'fa-briefcase'],
                ['name' => 'Personal & Life', 'color' => '#8B5CF6', 'icon' => 'fa-house'],
                ['name' => 'Health & Fitness', 'color' => '#10B981', 'icon' => 'fa-heart-pulse'],
                ['name' => 'Finance & Wealth', 'color' => '#F59E0B', 'icon' => 'fa-wallet'],
                ['name' => 'Education & Learning', 'color' => '#EC4899', 'icon' => 'fa-graduation-cap'],
                ['name' => 'Travel & Leisure', 'color' => '#06B6D4', 'icon' => 'fa-plane'],
            ];

            $categories = [];
            foreach ($categoriesData as $cat) {
                $categories[] = Category::create([
                    'user_id' => $user->id,
                    'name' => $cat['name'],
                    'color' => $cat['color'],
                    'icon' => $cat['icon'],
                ]);
            }

            // Map categories by name for easy reference
            $catMap = [];
            foreach ($categories as $c) {
                $catMap[$c->name] = $c;
            }

            // 2. Seed completed tasks over the past year (to populate the completed heatmap in Analytics beautifully!)
            $tasksCompleted = 0;
            
            // Disable events during bulk archival seeding to speed up and keep logs clean
            Task::withoutEvents(function () use ($user, $categories, &$tasksCompleted) {
                for ($i = 365; $i >= 0; $i--) {
                    $date = Carbon::today()->subDays($i);
                    $rand = rand(0, 100);
                    $completionsCount = 0;
                    
                    if ($rand > 88) {
                        $completionsCount = rand(3, 5); // Peak day
                    } elseif ($rand > 45) {
                        $completionsCount = rand(1, 2); // Normal day
                    }
                    
                    for ($j = 0; $j < $completionsCount; $j++) {
                        $category = $categories[array_rand($categories)];
                        
                        $titles = [
                            'Review project roadmap', 'Sync with design team', 'Prepare weekly status report',
                            'Morning cardio session', 'Update budget spreadsheet', 'Read chapter of technical book',
                            'Schedule dentist appointment', 'Pay electricity bill', 'Refactor database queries',
                            'Write API integration tests', 'Plan weekend getaway', 'Prepare presentation slides',
                            'Meditation & mindfulness', 'Clean work desk', 'Research market trends',
                            'Draft email to stakeholders', 'Grocery shopping list', 'Back up local files',
                            'Debug user authentication issue', 'Review pull requests', 'Submit travel expenses',
                            'Update portfolio site', 'Practice coding challenges', 'Organize digital folders'
                        ];
                        
                        $title = $titles[array_rand($titles)] . ' (Archive #' . (++$tasksCompleted) . ')';
                        
                        $completedAt = clone $date;
                        $completedAt->setTime(rand(9, 18), rand(0, 59), rand(0, 59));
                        
                        $createdAt = clone $completedAt;
                        $createdAt->subDays(rand(1, 5));
                        
                        $dueDate = clone $completedAt;
                        if (rand(0, 1) === 1) {
                            $dueDate->addHours(rand(1, 24));
                        } else {
                            $dueDate->subHours(rand(1, 12));
                        }

                        Task::create([
                            'user_id' => $user->id,
                            'category_id' => $category->id,
                            'title' => $title,
                            'description' => 'Automatically completed archive entry for robust analytics and productivity trends.',
                            'priority' => ['low', 'medium', 'high', 'critical'][array_rand(['low', 'medium', 'high', 'critical'])],
                            'status' => 'completed',
                            'due_date' => $dueDate->format('Y-m-d'),
                            'due_time' => $dueDate->format('H:i:s'),
                            'completed_at' => $completedAt,
                            'created_at' => $createdAt,
                            'tags' => ['Archive', str_replace(' & ', '-', $category->name)],
                        ]);
                    }
                }
            });

            // 3. Seed Active Tasks (Pending, In Progress, Overdue, and Future)
            
            // --- TODAY'S FOCUS TASKS ---
            $task1 = Task::create([
                'user_id' => $user->id,
                'category_id' => $catMap['Work & Projects']->id,
                'title' => 'Prepare TaskMinder deployment checklist',
                'description' => 'Write a comprehensive release plan listing MongoDB Atlas endpoints, secure credentials, environment variables, and production server specs.',
                'priority' => 'critical',
                'status' => 'in_progress',
                'due_date' => Carbon::today()->format('Y-m-d'),
                'due_time' => '17:00:00',
                'tags' => ['deployment', 'production', 'mgo-atlas'],
            ]);

            $task2 = Task::create([
                'user_id' => $user->id,
                'category_id' => $catMap['Work & Projects']->id,
                'title' => 'Complete full walkthrough of all app pages',
                'description' => 'Perform an intensive manual page sweep on the live server, verifying zero console warnings and validating the responsive layouts.',
                'priority' => 'high',
                'status' => 'pending',
                'due_date' => Carbon::today()->format('Y-m-d'),
                'due_time' => '15:30:00',
                'tags' => ['qa-testing', 'verification'],
            ]);

            $task3 = Task::create([
                'user_id' => $user->id,
                'category_id' => $catMap['Health & Fitness']->id,
                'title' => 'Evening 5km run & deep stretching session',
                'description' => 'Maintain fitness goals! Run through the local park route and follow up with a 15-minute static stretch routine.',
                'priority' => 'medium',
                'status' => 'pending',
                'due_date' => Carbon::today()->format('Y-m-d'),
                'due_time' => '19:30:00',
                'tags' => ['cardio', 'fitness'],
            ]);

            $task4 = Task::create([
                'user_id' => $user->id,
                'category_id' => $catMap['Finance & Wealth']->id,
                'title' => 'Review monthly recurring cloud subscriptions',
                'description' => 'Check invoices for AWS, MongoDB, Vercel, and GitHub to clean up unused instances and optimize monthly hosting budgets.',
                'priority' => 'low',
                'status' => 'pending',
                'due_date' => Carbon::today()->format('Y-m-d'),
                'due_time' => '12:00:00',
                'tags' => ['finances', 'billing'],
            ]);

            // --- OVERDUE TASKS ---
            $task5 = Task::create([
                'user_id' => $user->id,
                'category_id' => $catMap['Work & Projects']->id,
                'title' => 'Draft project architecture proposal presentation',
                'description' => 'Prepare Google Slides mapping the client-server endpoints, MongoDB replica set clustering, and real-time reminders cron architecture.',
                'priority' => 'high',
                'status' => 'pending',
                'due_date' => Carbon::today()->subDays(3)->format('Y-m-d'),
                'due_time' => '11:00:00',
                'tags' => ['architecture', 'slides', 'client'],
            ]);

            $task6 = Task::create([
                'user_id' => $user->id,
                'category_id' => $catMap['Finance & Wealth']->id,
                'title' => 'Pay quarterly commercial insurance premium',
                'description' => 'Invoice #INS-8029-A. Make payment via corporate credit card before late penalties are applied.',
                'priority' => 'critical',
                'status' => 'pending',
                'due_date' => Carbon::today()->subDays(2)->format('Y-m-d'),
                'due_time' => '17:00:00',
                'tags' => ['bills', 'corporate'],
            ]);

            $task7 = Task::create([
                'user_id' => $user->id,
                'category_id' => $catMap['Education & Learning']->id,
                'title' => 'Finish Laravel design patterns book chapter 4',
                'description' => 'Read through structural patterns including Adapter, Bridge, and Composite, highlighting practical Laravel Eloquent examples.',
                'priority' => 'low',
                'status' => 'in_progress',
                'due_date' => Carbon::today()->subDays(5)->format('Y-m-d'),
                'due_time' => '21:00:00',
                'tags' => ['education', 'reading'],
            ]);

            // --- UPCOMING TASKS (NEXT 7 DAYS) ---
            $task8 = Task::create([
                'user_id' => $user->id,
                'category_id' => $catMap['Work & Projects']->id,
                'title' => 'Weekly technical sync with stakeholders',
                'description' => 'Deliver updates on the completed MongoDB migration, show performance charts, and review the upcoming analytics metrics.',
                'priority' => 'medium',
                'status' => 'pending',
                'due_date' => Carbon::today()->addDays(2)->format('Y-m-d'),
                'due_time' => '10:00:00',
                'tags' => ['meeting', 'sync'],
            ]);

            $task9 = Task::create([
                'user_id' => $user->id,
                'category_id' => $catMap['Personal & Life']->id,
                'title' => 'Schedule annual car maintenance service',
                'description' => 'Take the sedan to the service center for full fluid replacement, wheel alignment, brake checking, and diagnostic sweep.',
                'priority' => 'medium',
                'status' => 'pending',
                'due_date' => Carbon::today()->addDays(4)->format('Y-m-d'),
                'due_time' => '09:00:00',
                'tags' => ['maintenance', 'vehicle'],
            ]);

            $task10 = Task::create([
                'user_id' => $user->id,
                'category_id' => $catMap['Personal & Life']->id,
                'title' => 'Purchase birthday gift for elder sister',
                'description' => 'Order a personalized ceramic coffee mug set and hand-signed greeting card from local artisanal store.',
                'priority' => 'low',
                'status' => 'pending',
                'due_date' => Carbon::today()->addDays(5)->format('Y-m-d'),
                'due_time' => '14:00:00',
                'tags' => ['gift', 'family'],
            ]);

            $task11 = Task::create([
                'user_id' => $user->id,
                'category_id' => $catMap['Travel & Leisure']->id,
                'title' => 'Outline summer weekend vacation itinerary',
                'description' => 'Book the eco-resort cabins, map highway pit stops, and list essential beachside hiking gear.',
                'priority' => 'low',
                'status' => 'pending',
                'due_date' => Carbon::today()->addDays(6)->format('Y-m-d'),
                'due_time' => '18:00:00',
                'tags' => ['travel', 'itinerary'],
            ]);

            $task12 = Task::create([
                'user_id' => $user->id,
                'category_id' => $catMap['Work & Projects']->id,
                'title' => 'Perform full system backup & verification',
                'description' => 'Dump all MongoDB Atlas collections, verify integrity, upload encrypted archive to secure S3 storage bucket.',
                'priority' => 'high',
                'status' => 'pending',
                'due_date' => Carbon::today()->addDays(3)->format('Y-m-d'),
                'due_time' => '23:00:00',
                'tags' => ['backup', 'security'],
            ]);

            // --- FUTURE TASKS (BEYOND 7 DAYS) ---
            $task13 = Task::create([
                'user_id' => $user->id,
                'category_id' => $catMap['Personal & Life']->id,
                'title' => 'Renew passport application online',
                'description' => 'Compile biometric photos, fill out forms, pay processing fee online, and schedule embassy appointment.',
                'priority' => 'medium',
                'status' => 'pending',
                'due_date' => Carbon::today()->addDays(15)->format('Y-m-d'),
                'due_time' => '11:00:00',
                'tags' => ['documents', 'admin'],
            ]);

            $task14 = Task::create([
                'user_id' => $user->id,
                'category_id' => $catMap['Finance & Wealth']->id,
                'title' => 'Prepare tax declaration documentation',
                'description' => 'Download all bank statements, investment sheets, donation receipts, and consult our tax advisor.',
                'priority' => 'high',
                'status' => 'pending',
                'due_date' => Carbon::today()->addDays(25)->format('Y-m-d'),
                'due_time' => '15:00:00',
                'tags' => ['taxes', 'wealth'],
            ]);

            // --- SOFT-DELETED TASKS (FOR TRASH BIN DEMO) ---
            $task15 = Task::create([
                'user_id' => $user->id,
                'category_id' => $catMap['Work & Projects']->id,
                'title' => 'Obsolete architecture diagrams reference',
                'description' => 'Old structural sketches from initial phase 1 brainstorming sessions, replaced by the final scalable replica-set plan.',
                'priority' => 'low',
                'status' => 'pending',
                'due_date' => Carbon::today()->subDays(10)->format('Y-m-d'),
                'due_time' => '12:00:00',
                'tags' => ['discarded', 'diagrams'],
            ]);
            $task15->delete(); // Soft delete it!

            $task16 = Task::create([
                'user_id' => $user->id,
                'category_id' => $catMap['Personal & Life']->id,
                'title' => 'Clean dusty storage boxes in garage shelf C',
                'description' => 'Throw away broken items, label seasonal decorations, and sweep the surrounding shelf space.',
                'priority' => 'low',
                'status' => 'pending',
                'due_date' => Carbon::today()->subDays(15)->format('Y-m-d'),
                'due_time' => '10:00:00',
                'tags' => ['cleanup', 'garage'],
            ]);
            $task16->delete(); // Soft delete it!


            // 4. Seed High-Impact Reminders
            
            // --- INSTANT POPUP REMINDER (DUE NOW FOR LIVE DEMO!) ---
            // When they open the web application, this due browser reminder will trigger immediately in real-time!
            $reminder1Time = Carbon::now()->subMinutes(2);
            $reminder1 = Reminder::create([
                'user_id' => $user->id,
                'task_id' => $task2->id,
                'remind_at' => $reminder1Time,
                'channel' => 'both',
                'is_sent' => false,
                'message' => '🚨 TaskMinder QA Alert: Please perform a comprehensive page sweep and verify zero console errors!',
            ]);
            $task2->update(['reminder_at' => $reminder1Time]);

            // --- UPCOMING REMINDERS ---
            $reminder2Time = Carbon::now()->addHours(2);
            Reminder::create([
                'user_id' => $user->id,
                'task_id' => $task1->id,
                'remind_at' => $reminder2Time,
                'channel' => 'browser',
                'is_sent' => false,
                'message' => 'System Check: Prepare TaskMinder deployment checklist. Review production Atlas URI mapping.',
            ]);
            $task1->update(['reminder_at' => $reminder2Time]);

            $reminder3Time = Carbon::now()->addDays(2)->subHours(1);
            Reminder::create([
                'user_id' => $user->id,
                'task_id' => $task8->id,
                'remind_at' => $reminder3Time,
                'channel' => 'email',
                'is_sent' => false,
                'message' => 'Reminder: Synced meeting with stakeholders starts in 1 hour.',
            ]);
            $task8->update(['reminder_at' => $reminder3Time]);

            // --- HISTORICAL SENT REMINDERS ---
            Reminder::create([
                'user_id' => $user->id,
                'task_id' => $task6->id,
                'remind_at' => Carbon::now()->subDays(2),
                'channel' => 'both',
                'is_sent' => true,
                'sent_at' => Carbon::now()->subDays(2),
                'message' => 'URGENT: Quarterly commercial insurance premium bill is due.',
            ]);

            Reminder::create([
                'user_id' => $user->id,
                'task_id' => $task5->id,
                'remind_at' => Carbon::now()->subDays(3),
                'channel' => 'email',
                'is_sent' => true,
                'sent_at' => Carbon::now()->subDays(3),
                'message' => 'Prepare client architecture proposal presentation slides.',
            ]);


            // 5. Seed Task Notes
            TaskNote::create([
                'user_id' => $user->id,
                'task_id' => $task1->id,
                'content' => 'Completed initial structure. Set the primary Mongo credentials in security vault; ready to map secondary users.',
            ]);

            TaskNote::create([
                'user_id' => $user->id,
                'task_id' => $task1->id,
                'content' => 'Reminder: Need to confirm database retention policy and auto-backup sizes before S3 dump.',
            ]);

            TaskNote::create([
                'user_id' => $user->id,
                'task_id' => $task2->id,
                'content' => 'Heatmap, statistics widgets, custom categories list, and dark theme toggling have been verified green. Zero console warnings!',
            ]);

            TaskNote::create([
                'user_id' => $user->id,
                'task_id' => $task5->id,
                'content' => 'Gathered slides feedback from structural engineers. We will emphasize the replica-set auto-failover metrics first.',
            ]);


            // 6. Seed Realistic Activity Logs
            ActivityLog::create([
                'user_id' => $user->id,
                'task_id' => $task1->id,
                'action' => 'created',
                'description' => "Task 'Prepare TaskMinder deployment checklist' was created.",
                'metadata' => ['priority' => 'critical', 'status' => 'in_progress'],
                'created_at' => Carbon::now()->subHours(2),
            ]);

            ActivityLog::create([
                'user_id' => $user->id,
                'task_id' => $task2->id,
                'action' => 'created',
                'description' => "Task 'Complete full walkthrough of all app pages' was created.",
                'metadata' => ['priority' => 'high', 'status' => 'pending'],
                'created_at' => Carbon::now()->subHours(4),
            ]);

            ActivityLog::create([
                'user_id' => $user->id,
                'task_id' => null,
                'action' => 'settings_updated',
                'description' => "User settings and notification preferences were updated.",
                'metadata' => ['timezone' => 'Asia/Kolkata', 'theme' => 'dark'],
                'created_at' => Carbon::now()->subHours(6),
            ]);

            ActivityLog::create([
                'user_id' => $user->id,
                'task_id' => null,
                'action' => 'category_created',
                'description' => "Category 'Work & Projects' was created.",
                'metadata' => ['color' => '#3B82F6', 'icon' => 'fa-briefcase'],
                'created_at' => Carbon::now()->subDays(1),
            ]);

            ActivityLog::create([
                'user_id' => $user->id,
                'task_id' => null,
                'action' => 'category_created',
                'description' => "Category 'Health & Fitness' was created.",
                'metadata' => ['color' => '#10B981', 'icon' => 'fa-heart-pulse'],
                'created_at' => Carbon::now()->subDays(1),
            ]);
        }
    }
}
