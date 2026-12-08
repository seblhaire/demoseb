<?php

namespace Database\Factories;

use App\Models\Log;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Log>
 */
class LogFactory extends Factory
{
    protected $model = Log::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'username' => $this->faker->firstName() . '.' . $this->faker->lastName(),
            'date' => $this->faker->dateTimeBetween('-1years', '-1day'),
            'ip' => $this->faker->ipv4()
        ];
    }
}
/*
chema::create('logs', function (Blueprint $table) {
            $table->increments('id');
            $table->string('username');
            $table->dateTime('date');
            $table->ipAddress('ip');
        });*/