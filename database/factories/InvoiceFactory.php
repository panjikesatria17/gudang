<?php

namespace Database\Factories;

use App\Models\Invoice;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        return [
            'tenant_id' => null,
            'order_id' => null,
            'invoice_number' => strtoupper($this->faker->unique()->bothify('INV-####')),
            'total' => 0,
            'status' => 'DRAFT',
            'issued_by' => null,
            'due_date' => null,
            'meta' => null,
        ];
    }
}
