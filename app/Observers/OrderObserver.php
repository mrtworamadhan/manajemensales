<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\Product;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        // Cek apakah kolom 'order_status' yang berubah DAN
        // apakah nilai barunya adalah 'selesai'
        if ($order->isDirty('order_status') && $order->order_status === 'selesai') {
            
            // Loop melalui setiap detail produk dalam order ini
            foreach ($order->orderDetails as $detail) {
                // Cari produk yang sesuai
                $product = Product::find($detail->product_id);
                
                // Kurangi stoknya
                if ($product) {
                    $product->stock -= $detail->quantity;
                    $product->save();
                }
            }
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        //
    }
}
