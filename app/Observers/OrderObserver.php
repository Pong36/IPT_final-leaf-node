<?php

namespace App\Observers;

use App\Models\Order;
use App\Mail\OrderShipped;
use App\Mail\NewOrderNotification;
use Illuminate\Support\Facades\Mail;

class OrderObserver
{
    public function created(Order $order): void
    {
        // Send notification to admin
        $admins = \App\Models\User::role('admin')->get();

        foreach ($admins as $admin) {
            Mail::to($admin->email)->queue(new NewOrderNotification($order));
        }
    }

    public function updated(Order $order): void
    {
        // Check if status was changed to 'shipped'
        if ($order->wasChanged('status') && $order->status === Order::STATUS_SHIPPED) {
            $order->shipped_at = now();
            $order->saveQuietly();

            // Send email to customer
            Mail::to($order->user->email)->queue(new OrderShipped($order));
        }

        // Check if status was changed to 'delivered'
        if ($order->wasChanged('status') && $order->status === Order::STATUS_DELIVERED) {
            $order->delivered_at = now();
            $order->saveQuietly();
        }
    }
}
