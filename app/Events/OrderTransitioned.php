<?php

namespace App\Events;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderTransitioned
{
    use Dispatchable, SerializesModels;

    public Order $order;
    public ?string $from;
    public string $to;
    public ?User $user;

    public function __construct(Order $order, ?string $from, string $to, ?User $user = null)
    {
        $this->order = $order;
        $this->from = $from;
        $this->to = $to;
        $this->user = $user;
    }
}
