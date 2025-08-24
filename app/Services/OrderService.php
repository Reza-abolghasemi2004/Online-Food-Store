<?php


// app/Services/OrderService.php
namespace App\Services;

use App\Models\{Order, OrderItem, Menu, Discount, PaymentHistory, User};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * @param User $user
     * @param array $items  // [['menu_id'=>1,'qty'=>2], ...]
     * @param string|null $discountCode
     * @param string $gateway
     */
    public function createOrder(User $user, array $items, ?string $discountCode, string $gateway='fake'): Order
    {
        return DB::transaction(function() use ($user, $items, $discountCode, $gateway) {

            // 1) اعتبارسنجی و جمع قیمت
            $subtotal = 0;
            $menusMap = Menu::whereIn('id', collect($items)->pluck('menu_id'))
                ->where('is_active', true)
                ->lockForUpdate() // مهم برای کم‌کردن موجودی امن
                ->get()
                ->keyBy('id');

            if ($menusMap->count() !== count($items)) {
                throw ValidationException::withMessages(['items'=>'برخی اقلام نامعتبر/غیرفعال هستند.']);
            }

            foreach ($items as $it) {
                $menu = $menusMap[$it['menu_id']];
                $qty  = (int)$it['qty'];
                if ($qty < 1) throw ValidationException::withMessages(['qty'=>'تعداد نامعتبر است.']);
                if ($menu->stock < $qty) throw ValidationException::withMessages(['stock'=>"$menu->name موجودی کافی ندارد."]);

                $subtotal += $menu->price * $qty;
            }

            // 2) تخفیف (در صورت وجود)
            $discount = null;
            $discountAmount = 0;

            if ($discountCode) {
                // قفل بدیم تا رِیس روی used_count نخوریم
                $discount = Discount::where('code', $discountCode)->valid()->lockForUpdate()->first();
                if (!$discount) throw ValidationException::withMessages(['discount'=>'کد تخفیف نامعتبر/منقضی است.']);
                if ($subtotal < $discount->min_order_total) {
                    throw ValidationException::withMessages(['discount'=>"حداقل مبلغ برای این کد: {$discount->min_order_total}"]);
                }

                // TODO: اگر per_user_limit داریم، اینجا چک مجموع استفاده‌های کاربر از این کد

                if ($discount->type === 'percent') {
                    $discountAmount = round($subtotal * ($discount->value/100), 2);
                } else {
                    $discountAmount = min($discount->value, $subtotal);
                }
            }

            $totalPayable = max($subtotal - $discountAmount, 0);

            // 3) ساخت سفارش
            $order = Order::create([
                'user_id' => $user->id,
                'status'  => 'pending',
                'total_before_discount' => $subtotal,
                'discount_id' => $discount?->id,
                'discount_amount' => $discountAmount,
                'total_payable' => $totalPayable,
                'notes' => null,
            ]);

            // 4) ساخت آیتم‌ها + کاهش موجودی
            foreach ($items as $it) {
                $menu = $menusMap[$it['menu_id']];
                $qty  = (int)$it['qty'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id'  => $menu->id,
                    'quantity' => $qty,
                    'unit_price' => $menu->price,
                    'line_total' => $menu->price * $qty,
                ]);

                $menu->decrement('stock', $qty);
            }

            // 5) آپدیت شمارنده تخفیف
            if ($discount) {
                $discount->increment('used_count');
            }

            // 6) ثبت رکورد پرداخت (وضعیت initiated)
            PaymentHistory::create([
                'order_id' => $order->id,
                'user_id'  => $user->id,
                'gateway'  => $gateway,
                'reference'=> null,
                'amount'   => $totalPayable,
                'status'   => 'initiated',
                'meta'     => null,
            ]);

            return $order->fresh(['items','paymentHistory','discount']);
        });
    }

    /** شبیه‌ساز تایید پرداخت (درگاه فیک) */
    public function confirmPayment(Order $order, string $reference): Order
    {
        return DB::transaction(function() use ($order, $reference) {
            $payment = $order->paymentHistory()->lockForUpdate()->first();
            if ($payment->status === 'paid') return $order; // idempotent

            $payment->update([
                'status'=>'paid',
                'reference'=>$reference,
                'paid_at'=>now(),
            ]);

            $order->update([
                'status'=>'paid',
                'paid_at'=>now(),
            ]);

            return $order->fresh();
        });
    }
}
