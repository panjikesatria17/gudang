<?php

namespace Database\Factories;

use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        $qty = $this->faker->numberBetween(1,5);
        $price = $this->faker->randomFloat(2, 10, 1000);
        return [
            'description' => $this->faker->words(3, true),
            'qty' => $qty,
            'price' => $price,
            'total' => $qty * $price,
        ];
    }
}
