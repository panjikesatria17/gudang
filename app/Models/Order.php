<?php

namespace App\Models;

use App\Models\Concerns\TenantScoped;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes, TenantScoped;

    protected $fillable = [
        'tenant_id',
        'branch_id',
        'order_number',
        'total',
        'status',
        'created_by',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public static array $allowedTransitions = [
        'DRAFT' => ['SUBMITTED'],
        'SUBMITTED' => ['APPROVED_PUSAT','REJECTED_PUSAT'],
        'APPROVED_PUSAT' => ['INVOICED','ON_PURCHASING'],
        'REJECTED_PUSAT' => [],
        'INVOICED' => ['PAID'],
        'PAID' => ['ON_PURCHASING'],
        'ON_PURCHASING' => ['READY_GUDANG'],
        'READY_GUDANG' => ['ON_DELIVERY'],
        'ON_DELIVERY' => ['COMPLETED'],
        'COMPLETED' => [],
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function canTransition(string $to, User $user): bool
    {
        $from = $this->status;
        $to = strtoupper($to);

        if (!isset(self::$allowedTransitions[$from])) {
            return false;
        }

        if (!in_array($to, self::$allowedTransitions[$from])) {
            return false;
        }

        // Role based rules
        switch ($to) {
            case 'SUBMITTED':
                return $user->hasRole(config('roles.tenant.admin_cabang'), $user->tenant_id);
            case 'APPROVED_PUSAT':
                return $user->hasRole(config('roles.tenant.super_admin'), $user->tenant_id) || $user->hasRole(config('roles.platform.platform_admin')) || $user->hasRole(config('roles.platform.saas_owner'));
            case 'INVOICED':
            case 'PAID':
                return $user->hasRole(config('roles.tenant.finance'), $user->tenant_id) || $user->hasRole(config('roles.platform.platform_admin'));
            case 'ON_PURCHASING':
                return $user->hasRole(config('roles.tenant.purchasing'), $user->tenant_id);
            case 'READY_GUDANG':
            case 'ON_DELIVERY':
            case 'COMPLETED':
                return $user->hasRole(config('roles.tenant.gudang'), $user->tenant_id);
            case 'REJECTED_PUSAT':
                return $user->hasRole(config('roles.tenant.super_admin'), $user->tenant_id) || $user->hasRole(config('roles.platform.platform_admin'));
            default:
                return false;
        }
    }

    public function transition(string $to, User $user): bool
    {
        if (!$this->canTransition($to, $user)) {
            return false;
        }

        $from = $this->status;
        $this->status = strtoupper($to);
        $this->save();

        // log activity
        if (function_exists('log_activity')) {
            log_activity($user, 'order.transition', $this, ['from' => $from, 'to' => $this->status]);
        }

        // fire event for listeners (e.g., invoice generation)
        event(new \App\Events\OrderTransitioned($this, $from, $this->status, $user));

        return true;
    }
}
