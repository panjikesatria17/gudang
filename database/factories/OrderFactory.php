<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'tenant_id' => null,
            'branch_id' => null,
            'order_number' => strtoupper($this->faker->unique()->bothify('ORD-####')),
            'total' => 0,
            'status' => 'DRAFT',
            'created_by' => null,
            'meta' => null,
        ];
    }
}
