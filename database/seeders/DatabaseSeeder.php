<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\AiChatMessage;
use App\Models\AiChatSession;
use App\Models\ExamAttempt;
use App\Models\ExamConfig;
use App\Models\Notification;
use App\Models\PaymentTransaction;
use App\Models\Purchase;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\StoreItem;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Topic;
use App\Models\Inventory;
use App\Models\User;
use App\Models\UserAchievement;
use App\Models\UserTopicPerformance;
use App\Models\Subject;
use Database\Factories\AttemptAnswerFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $subjects = collect([
            'Mathematics' => ['Algebra', 'Geometry', 'Trigonometry', 'Calculus'],
            'Science' => ['Biology', 'Chemistry', 'Physics', 'Earth Science'],
            'English' => ['Reading Comprehension', 'Grammar', 'Writing', 'Vocabulary'],
            'Social Studies' => ['History', 'Geography', 'Economics', 'Civics'],
        ])->map(function (array $topics, string $subjectName) {
            return Subject::factory()->create([
                'name' => $subjectName,
                'slug' => Str::slug($subjectName),
                'description' => 'Foundational ' . strtolower($subjectName) . ' topics for ATHENA students.',
            ]);
        });

        $topics = collect();

        $subjects->each(function (Subject $subject) use (&$topics, $subjects) {
            $subjectTopics = match ($subject->name) {
                'Mathematics' => ['Algebra', 'Geometry', 'Trigonometry', 'Calculus'],
                'Science' => ['Biology', 'Chemistry', 'Physics', 'Earth Science'],
                'English' => ['Reading Comprehension', 'Grammar', 'Writing', 'Vocabulary'],
                'Social Studies' => ['History', 'Geography', 'Economics', 'Civics'],
                default => ['General'],
            };

            foreach ($subjectTopics as $topicName) {
                $topics->push(Topic::factory()->create([
                    'subject_id' => $subject->id,
                    'name' => $topicName,
                    'slug' => Str::slug($topicName),
                    'description' => 'Practice exercises for ' . $topicName . '.',
                ]));
            }
        });

        $questions = collect();

        foreach ($topics as $topic) {
            foreach (range(1, 5) as $index) {
                $question = Question::factory()->create([
                    'subject_id' => $topic->subject_id,
                    'topic_id' => $topic->id,
                    'difficulty' => fake()->randomElement(['easy', 'medium', 'hard']),
                    'statement' => 'What is the best answer for ' . strtolower($topic->name) . ' question ' . $index . '?',
                ]);

                $correctLetter = fake()->randomElement(['A', 'B', 'C', 'D']);
                foreach (['A', 'B', 'C', 'D'] as $letter) {
                    QuestionOption::factory()->create([
                        'question_id' => $question->id,
                        'option_letter' => $letter,
                        'option_text' => fake()->sentence(8, true),
                        'is_correct' => $letter === $correctLetter,
                    ]);
                }

                $questions->push($question);
            }
        }

        $achievementsData = [
            ['title' => 'First Steps', 'description' => 'Complete your first lesson.', 'category' => 'study', 'xp_reward' => 25, 'coin_reward' => 60, 'unlock_rule' => 'Complete one lesson'],
            ['title' => 'Exam Challenger', 'description' => 'Finish your first full exam.', 'category' => 'exams', 'xp_reward' => 100, 'coin_reward' => 150, 'unlock_rule' => 'Complete a full exam attempt'],
            ['title' => 'Consistency', 'description' => 'Login 7 days in a row.', 'category' => 'streak', 'xp_reward' => 80, 'coin_reward' => 120, 'unlock_rule' => 'Maintain a 7-day login streak'],
            ['title' => 'Perfect Score', 'description' => 'Earn 100% on an exam.', 'category' => 'exams', 'xp_reward' => 150, 'coin_reward' => 200, 'unlock_rule' => 'Score 100% on a completed exam'],
            ['title' => 'Knowledge Collector', 'description' => 'Master 10 topics.', 'category' => 'special', 'xp_reward' => 120, 'coin_reward' => 180, 'unlock_rule' => 'Master 10 topics with high accuracy'],
        ];

        $achievements = collect($achievementsData)->map(fn (array $achievement) => Achievement::factory()->create($achievement));

        $plans = collect([
            ['name' => 'Starter', 'monthly_price' => 4.99, 'yearly_price' => 49.99, 'features' => ['extra_attempts' => 1, 'priority_support' => false, 'bonus_coins' => 100, 'access_premium_questions' => false], 'is_active' => true],
            ['name' => 'Student', 'monthly_price' => 12.99, 'yearly_price' => 129.99, 'features' => ['extra_attempts' => 3, 'priority_support' => true, 'bonus_coins' => 400, 'access_premium_questions' => true], 'is_active' => true],
            ['name' => 'Pro', 'monthly_price' => 29.99, 'yearly_price' => 299.99, 'features' => ['extra_attempts' => 6, 'priority_support' => true, 'bonus_coins' => 1200, 'access_premium_questions' => true], 'is_active' => true],
        ])->map(fn (array $plan) => SubscriptionPlan::factory()->create($plan));

        $storeItems = collect([
            ['name' => 'Bronze Avatar', 'description' => 'A friendly starter avatar.', 'category' => 'avatar', 'price_coins' => 100, 'image_url' => null, 'is_active' => true],
            ['name' => 'Study Booster', 'description' => 'Increase coins earned from lessons.', 'category' => 'booster', 'price_coins' => 450, 'image_url' => null, 'is_active' => true],
            ['name' => 'Dark Theme', 'description' => 'Activate the night mode theme.', 'category' => 'theme', 'price_coins' => 200, 'image_url' => null, 'is_active' => true],
            ['name' => 'Gold Badge', 'description' => 'Special achievement badge for your profile.', 'category' => 'effect', 'price_coins' => 600, 'image_url' => null, 'is_active' => true],
        ])->map(fn (array $item) => StoreItem::factory()->create($item));

        $demoUsers = collect([
            ['full_name' => 'Ana Maria', 'email' => 'ana@example.com', 'grade' => '11', 'coins' => 500, 'xp' => 950, 'streak_days' => 4],
            ['full_name' => 'Santiago Perez', 'email' => 'santiago@example.com', 'grade' => '12', 'coins' => 1200, 'xp' => 1800, 'streak_days' => 9],
            ['full_name' => 'Juliana Gomez', 'email' => 'juliana@example.com', 'grade' => '10', 'coins' => 260, 'xp' => 420, 'streak_days' => 2],
        ])->map(fn (array $attributes) => User::factory()->create(array_merge([
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
        ], $attributes)));

        foreach ($demoUsers as $user) {
            Subscription::factory()->create([
                'user_id' => $user->id,
                'subscription_plan_id' => $plans->random()->id,
                'start_date' => now()->subDays(fake()->numberBetween(1, 20))->format('Y-m-d'),
                'end_date' => now()->addDays(fake()->numberBetween(10, 40))->format('Y-m-d'),
                'status' => 'active',
                'auto_renew' => fake()->boolean(60),
            ]);

            PaymentTransaction::factory()->count(2)->create(['user_id' => $user->id]);
            Purchase::factory()->count(2)->create(['user_id' => $user->id]);
            Inventory::factory()->count(2)->create(['user_id' => $user->id]);

            foreach (range(1, 3) as $index) {
                $config = ExamConfig::factory()->create([
                    'user_id' => $user->id,
                    'exam_type' => fake()->randomElement(['quick', 'full', 'practice']),
                    'difficulty' => fake()->randomElement(['easy', 'medium', 'hard']),
                    'extra_time' => fake()->numberBetween(0, 20),
                    'adaptive_enabled' => fake()->boolean(40),
                ]);

                $config->subjects()->attach($subjects->random(rand(1, 3))->pluck('id')->toArray());

                $attempt = ExamAttempt::factory()->create([
                    'user_id' => $user->id,
                    'exam_config_id' => $config->id,
                    'mode' => fake()->randomElement(['quick', 'full', 'adaptive', 'practice']),
                    'started_at' => now()->subDays(fake()->numberBetween(1, 14)),
                    'finished_at' => now()->subDays(fake()->numberBetween(0, 1)),
                    'status' => 'completed',
                ]);

                AttemptAnswerFactory::new()->count(4)->create(['exam_attempt_id' => $attempt->id]);
            }

            Notification::factory()->count(3)->create(['user_id' => $user->id]);

            $session = AiChatSession::factory()->create([
                'user_id' => $user->id,
                'topic' => 'Exam strategy for ' . $subjects->random()->name,
                'started_at' => now()->subDays(fake()->numberBetween(1, 10)),
            ]);

            AiChatMessage::factory()->count(3)->create(['session_id' => $session->id]);

            foreach ($achievements->random(rand(1, 3)) as $achievement) {
                UserAchievement::factory()->create([
                    'user_id' => $user->id,
                    'achievement_id' => $achievement->id,
                    'unlocked_at' => now()->subDays(fake()->numberBetween(1, 15)),
                ]);
            }

            foreach ($topics->random(3) as $topic) {
                UserTopicPerformance::create([
                    'user_id' => $user->id,
                    'topic_id' => $topic->id,
                    'correct_count' => fake()->numberBetween(5, 15),
                    'incorrect_count' => fake()->numberBetween(0, 5),
                    'omitted_count' => fake()->numberBetween(0, 3),
                    'mastery_score' => fake()->randomFloat(2, 0.7, 0.98),
                ]);
            }
        }

        User::factory(10)->create();
    }
}
