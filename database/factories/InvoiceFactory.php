<?php

namespace Database\Factories;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use App\Models\Registration;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        return [
            'registration_id' => Registration::factory(),
            'match_id' => fn (array $attributes) => Registration::find($attributes['registration_id'])->match_id,
            'player_id' => fn (array $attributes) => Registration::find($attributes['registration_id'])->player_id,
            'amount' => fake()->randomElement([10, 15, 20, 25, 30]),
            'status' => InvoiceStatus::Pending,
        ];
    }
}
