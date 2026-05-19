<?php

namespace Database\Factories;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SubscriptionPlan>
 */
class SubscriptionPlanFactory extends Factory
{
    protected $model = SubscriptionPlan::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Starter', 'Student', 'Pro', 'Elite']),
            'monthly_price' => fake()->randomFloat(2, 4.99, 14.99),
            'yearly_price' => fake()->randomFloat(2, 49.99, 149.99),
            'features' => [
                'extra_attempts' => fake()->numberBetween(0, 5),
                'priority_support' => fake()->boolean(50),
                'bonus_coins' => fake()->numberBetween(100, 1000),
                'access_premium_questions' => fake()->boolean(60),
            ],
            'is_active' => true,
        ];
    }
}
