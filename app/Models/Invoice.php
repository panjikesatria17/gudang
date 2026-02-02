<?php

namespace App\Models;

use App\Models\Concerns\TenantScoped;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, SoftDeletes, TenantScoped;

    protected $fillable = [
        'tenant_id',
        'order_id',
        'invoice_number',
        'total',
        'status',
        'issued_by',
        'due_date',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
        'due_date' => 'date',
    ];

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function payments()
    {
        return $this->hasMany(InvoicePayment::class);
    }

    public function issuer()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public static array $allowedTransitions = [
        'DRAFT' => ['ISSUED','CANCELLED'],
        'ISSUED' => ['SENT','CANCELLED'],
        'SENT' => ['PAID','PARTIAL','OVERDUE','CANCELLED'],
        'PARTIAL' => ['PAID','OVERDUE','CANCELLED'],
        'PAID' => [],
        'OVERDUE' => ['PAID','CANCELLED'],
        'CANCELLED' => [],
    ];

    public function canTransition(string $to, \App\Models\User $user): bool
    {
        $from = $this->status;
        $to = strtoupper($to);

        if (!isset(self::$allowedTransitions[$from])) {
            return false;
        }

        if (!in_array($to, self::$allowedTransitions[$from])) {
            return false;
        }

        // Only finance or super admin can set PAID, ISSUED, SENT
        if (in_array($to, ['ISSUED','SENT','PAID','PARTIAL','OVERDUE'])) {
            $rolesToCheck = [config('roles.tenant.finance'), config('roles.platform.saas_owner'), config('roles.platform.platform_admin')];
            foreach ($rolesToCheck as $r) {
                if ($user->hasRole($r, $user->tenant_id)) {
                    return true;
                }
            }
            return false;
        }

        // Cancel allowed by super admin
        if ($to === 'CANCELLED') {
            return $user->hasRole('Super Admin') || $user->hasRole('Platform Admin');
        }

        return false;
    }

    public function transition(string $to, \App\Models\User $user): bool
    {
        if (!$this->canTransition($to, $user)) {
            return false;
        }

        $this->status = strtoupper($to);
        $this->save();

        // log activity
        if (function_exists('\App\Support\log_activity')) {
            \App\Support\log_activity($user, 'invoice.transition', $this, ['to' => $this->status]);
        } else {
            // minimal fallback
            \App\Models\ActivityLog::create([
                'tenant_id' => $this->tenant_id,
                'user_id' => $user->id,
                'action' => 'invoice.transition',
                'subject_type' => self::class,
                'subject_id' => $this->id,
                'meta' => ['to' => $this->status],
            ]);
        }

        return true;
    }
}
