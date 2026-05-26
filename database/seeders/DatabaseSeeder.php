<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\ExamAttempt;
use App\Models\ExamConfig;
use App\Models\Inventory;
use App\Models\Notification;
use App\Models\PaymentTransaction;
use App\Models\Purchase;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\StoreItem;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Topic;
use App\Models\User;
use App\Models\UserAchievement;
use App\Models\UserTopicPerformance;
use App\Models\Subject;
use Database\Factories\AttemptAnswerFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $subjects = collect([
            ['name' => 'Mathematics', 'slug' => 'mathematics', 'description' => 'Basic mathematics topics.'],
            ['name' => 'Science', 'slug' => 'science', 'description' => 'Basic science topics.'],
            ['name' => 'English', 'slug' => 'english', 'description' => 'Basic English topics.'],
        ])->map(fn (array $attributes) => Subject::factory()->create($attributes));

        $topics = collect([
            ['subject' => $subjects[0], 'name' => 'Algebra', 'slug' => 'algebra', 'description' => 'Basic algebra practice.'],
            ['subject' => $subjects[0], 'name' => 'Geometry', 'slug' => 'geometry', 'description' => 'Basic geometry practice.'],
            ['subject' => $subjects[1], 'name' => 'Biology', 'slug' => 'biology', 'description' => 'Basic biology practice.'],
            ['subject' => $subjects[2], 'name' => 'Grammar', 'slug' => 'grammar', 'description' => 'Basic grammar practice.'],
        ])->map(fn (array $attributes) => Topic::factory()->create([
            'subject_id' => $attributes['subject']->id,
            'name' => $attributes['name'],
            'slug' => $attributes['slug'],
            'description' => $attributes['description'],
        ]));

        $users = collect([
            ['full_name' => 'Ana Maria', 'email' => 'ana@example.com', 'grade' => '11', 'coins' => 500, 'xp' => 950, 'streak_days' => 4],
            ['full_name' => 'Santiago Perez', 'email' => 'santiago@example.com', 'grade' => '12', 'coins' => 1200, 'xp' => 1800, 'streak_days' => 9],
        ])->map(fn (array $attributes) => User::factory()->create(array_merge($attributes, [
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
        ])));

        $achievements = collect([
            ['title' => 'First Steps', 'description' => 'Complete your first lesson.', 'category' => 'study', 'xp_reward' => 25, 'coin_reward' => 60, 'unlock_rule' => 'Complete one lesson'],
            ['title' => 'Perfect Score', 'description' => 'Earn 100% on an exam.', 'category' => 'exams', 'xp_reward' => 150, 'coin_reward' => 200, 'unlock_rule' => 'Score 100% on a completed exam'],
        ])->map(fn (array $attributes) => Achievement::factory()->create($attributes));

        collect([
            ['name' => 'Starter', 'price' => 4.99, 'duration_days' => 30, 'description' => 'Starter plan with basic access.', 'is_active' => true],
            ['name' => 'Student', 'price' => 12.99, 'duration_days' => 30, 'description' => 'Student plan with premium lessons.', 'is_active' => true],
        ])->each(fn (array $attributes) => SubscriptionPlan::factory()->create($attributes));

        collect([
            ['name' => 'Bronze Avatar', 'description' => 'A friendly starter avatar.', 'category' => 'avatar', 'price_coins' => 100, 'image_url' => null, 'is_active' => true],
            ['name' => 'Dark Theme', 'description' => 'Activate the night mode theme.', 'category' => 'theme', 'price_coins' => 200, 'image_url' => null, 'is_active' => true],
        ])->each(fn (array $attributes) => StoreItem::factory()->create($attributes));

        foreach ($topics as $topic) {
            $question = Question::factory()->create([
                'subject_id' => $topic->subject_id,
                'topic_id' => $topic->id,
                'statement' => 'Which answer is most correct for ' . $topic->name . '?',
                'difficulty' => 'easy',
            ]);

            foreach (['A', 'B', 'C', 'D'] as $letter) {
                QuestionOption::factory()->create([
                    'question_id' => $question->id,
                    'option_letter' => $letter,
                    'option_text' => 'Option ' . $letter . ' for ' . $topic->name,
                    'is_correct' => $letter === 'A',
                ]);
            }
        }

        foreach ($users as $user) {
            Notification::factory()->count(2)->create(['user_id' => $user->id]);
            PaymentTransaction::factory()->count(1)->create(['user_id' => $user->id]);
            Purchase::factory()->count(1)->create(['user_id' => $user->id]);
            Inventory::factory()->count(1)->create(['user_id' => $user->id]);

            $attempt = ExamAttempt::factory()->create([
                'user_id' => $user->id,
                'exam_config_id' => ExamConfig::factory()->create(['user_id' => $user->id])->id,
                'mode' => 'practice',
                'started_at' => now()->subDay(),
                'finished_at' => now(),
                'status' => 'completed',
            ]);

            AttemptAnswerFactory::new()->count(3)->create(['exam_attempt_id' => $attempt->id]);

            UserAchievement::factory()->create([
                'user_id' => $user->id,
                'achievement_id' => $achievements->first()->id,
                'unlocked_at' => now()->subDay(),
            ]);

            UserTopicPerformance::factory()->create([
                'user_id' => $user->id,
                'topic_id' => $topics->first()->id,
                'correct_count' => 8,
                'incorrect_count' => 1,
                'omitted_count' => 0,
                'mastery_score' => 0.92,
            ]);
        }

        User::factory()->count(3)->create();
    }
}
