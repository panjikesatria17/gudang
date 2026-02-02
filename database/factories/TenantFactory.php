<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

class TenantFactory extends Factory
{
    protected $model = Tenant::class;

    public function definition(): array
    {
        return [
            'company_name' => $this->faker->company,
            'domain' => $this->faker->unique()->domainName,
            'plan_id' => null,
            'status' => 'active',
            'expired_at' => null,
        ];
    }
}
