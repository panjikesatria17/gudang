<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait TenantScoped
{
    protected static function bootTenantScoped(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            $tenant = app()->bound('currentTenant') ? app('currentTenant') : null;
            if ($tenant && $tenant->id) {
                $builder->where($builder->getModel()->getTable() . '.tenant_id', $tenant->id);
            }
        });

        static::creating(function ($model) {
            $tenant = app()->bound('currentTenant') ? app('currentTenant') : null;
            if ($tenant && $tenant->id && empty($model->tenant_id)) {
                $model->tenant_id = $tenant->id;
            }
        });
    }
}
