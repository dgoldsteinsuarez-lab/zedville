<?php

namespace App\Http\Controllers;
use App\Services\ParticipationService;
use App\Models\Transaction1;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * [category, description] of the single bank line an order becomes. A
     * Spending Activity's line says which one, so the student sees what the
     * purchase was for - "Compra: fiesta de cumpleaños" (Daniel, 2026-11-02;
     * App\Support\OrderLine).
     */
    public static function statementLine(string $catalogTable, bool $forSpendingActivity, ?string $activityTitle = null): array
    {
        if ($forSpendingActivity) {
            return ['Wants', $activityTitle ? 'Spending Activity: ' . $activityTitle : 'Spending Activity'];
        }

        return $catalogTable === 'supermarkets' ? ['Needs', 'Supermarket'] : ['Wants', 'City Mall'];
    }

    /**
     * GET /orders/{order}/receipt - a paid order's receipt (Daniel, 2026-11-15:
     * "tique después de comprar", for PISA's receipts): the shop, the date, each
     * item with its quantity × price - at the Supermarket with the price per
     * kilo, litre or unit (App\Support\UnitPrice) -, the total and the card it
     * was paid with. Only its buyer sees it; the bank statement links it too.
     */
    public function receipt(int $order)
    {
        $order = DB::table('orders')->where('id', $order)->where('user_id', Auth::id())->first();
        abort_unless($order, 404);

        $items = DB::table('order_items')->where('order_id', $order->id)->orderBy('id')->get();
        $units = DB::table('supermarkets')->whereIn('id', $items->where('catalog', 'supermarkets')->pluck('product_id')->filter()->all())
            ->get(['id', 'unit', 'pack_size'])->keyBy('id');

        $lines = $items->map(function ($item) use ($units) {
            $product = $item->catalog === 'supermarkets' ? $units->get($item->product_id) : null;
            $label = $product ? \App\Support\UnitPrice::label($product->unit, $product->pack_size, (float) $item->price) : null;

            return [
                'name' => \App\Support\ContentTranslations::get('products', $item->name),
                // "2 kg × 7,72 Ƶ/kg", or "2 × 3,00 Ƶ" and the pack's "250 g · 12,00 Ƶ/kg"
                'qty' => ($label['qty'] ?? null) ? $item->qty . ' ' . $label['qty'] : (string) $item->qty,
                'price' => $label['price'] ?? zeds($item->price),
                'pack' => $label && !$label['qty'] && (float) $product->pack_size > 0 ? $label['note'] : null,
                'amount' => zeds($item->subtotal),
            ];
        });

        $byCard = DB::table('card_movements')->where('order_id', $order->id)->exists();
        $cardNumber = (string) DB::table('bank_accounts')->where('student_id', $order->user_id)->value('card_number');

        // the prices include the VAT: the part of the total it is, and the rest
        $rate = (float) config('zedville.vat');
        $vat = round((float) $order->total * $rate / (1 + $rate), 2);

        return view('orders.receipt', [
            'order' => $order,
            'shop' => ($items->first()->catalog ?? null) === 'supermarkets' ? __('shop.supermarket') : __('city.buildings.city-mall'),
            'lines' => $lines,
            'paid' => $byCard ? __('shop.receipt.paid_credit') : __('shop.receipt.paid_debit', ['last4' => substr($cardNumber, -4)]),
            'vat' => ['rate' => \App\Support\Money::percent($rate), 'amount' => zeds($vat), 'base' => zeds((float) $order->total - $vat)],
        ]);
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'pin' => 'required|digits:4',
            'cart' => 'required|array|min:1',
            'cart.*.id' => 'required|integer',
            'cart.*.quantity' => 'required|integer|min:1',
            // City Mall/spending-activity shops and the Supermarket are two
            // entirely separate catalogs (`products` vs `supermarkets`
            // tables), with their own, independently auto-incrementing
            // `id` columns - a cart item's id alone doesn't say which one
            // it came from. Every page that checks out here must say so
            // explicitly; defaulting to 'products' previously let a
            // Supermarket cart item's id collide with an unrelated
            // products.id, silently charging for the wrong item entirely
            // (e.g. "Chicken" id=47 resolving to products.id=47,
            // "Competition Basketball" - see bugs.md, 2026-10-19).
            'catalog' => 'nullable|in:products,supermarkets',
            // Sent by the Spending Activity shops (spendingActivities/*):
            // the activity this shopping trip is for.
            'activity_id' => 'nullable|integer',
            // from the Intermediate, the City Mall and the spending activities take the
            // credit card too (App\Services\CreditCardService, partials/pay-with)
            'pay_with' => 'nullable|in:account,card',
            // who it is for (zvShipping, partials/receipt-link)
            'ship_to' => 'nullable|in:self,discretionary,classmate,npo',
            'recipient_id' => 'nullable|integer',
        ]);
        $byCard = $request->input('pay_with') === 'card';

        $catalogTable = $request->input('catalog') === 'supermarkets' ? 'supermarkets' : 'products';

        $user = Auth::user();

        // a present: for which classmate, of the ones the shop lists
        $present = $request->input('ship_to') === 'classmate';
        $mate = $present ? \App\Models\User::where('role', 4)->where('sid', $user->sid)->where('grade', $user->grade)->whereKeyNot($user->id)->find($request->input('recipient_id')) : null;
        if ($present && !$mate) {
            return response()->json(['status' => false, 'message' => __('shop.select_classmate')], 422);
        }

        // 1. Get bank account
        $bankAccount = DB::table('bank_accounts')
            ->where('student_id', $user->id)
            ->first();

        if (!$bankAccount) {
            return response()->json([
                'status' => false,
                'message' => __('shop.server.no_bank_account')
            ], 404);
        }

        // 2. Strict PIN check
        if ((string) $request->pin !== (string) $bankAccount->card_pin) {
            return response()->json([
                'status' => false,
                'message' => __('shop.server.invalid_pin')
            ], 422);
        }

        // 3. Server-side price and total calculation from products catalogue
        $serverTotal = 0;
        $validatedCart = [];

        foreach ($request->cart as $item) {
            $product = DB::table($catalogTable)
                ->where('id', $item['id'])
                ->first();

            if (!$product) {
                return response()->json([
                    'status' => false,
                    'message' => __('shop.server.product_unavailable')
                ], 422);
            }

            $quantity = (int) $item['quantity'];
            // in the Intermediate, the new prices the shop shows (App\Services\PriceRise)
            $price = \App\Services\PriceRise::productPrice($user, $product, $catalogTable);
            $itemSubtotal = $price * $quantity;
            $serverTotal += $itemSubtotal;

            $validatedCart[] = [
                'product' => $product,
                'quantity' => $quantity,
                'price' => $price,
                'subtotal' => $itemSubtotal,
            ];
        }

        // A Spending Activity with a shopping list (Daniel, 2026-10-31): only
        // what is on the list, one of each, within the budget - the same
        // check the shop page shows while the student shops.
        $activity = $request->filled('activity_id') ? \App\Models\Activity::find($request->activity_id) : null;
        $listMode = $activity && !empty($activity->shopping_list);
        if ($listMode) {
            $error = \App\Services\ShoppingList::checkoutError($activity, $user,
                array_map(fn ($c) => [$c['product'], $catalogTable, $c['quantity']], $validatedCart), (float) $serverTotal);
            if ($error !== null) {
                return response()->json(['status' => false, 'message' => $error], 422);
            }
        }

        DB::beginTransaction();

        try {
            // 4. Balance check — under row lock, and inside the transaction,
            // so two concurrent orders can't both read the same stale
            // balance and both pass this check (see bugs.md #5).
            $lastBalance = \App\Services\LedgerService::lockedBalance($user->id);
            $card = $byCard ? \App\Services\CreditCardService::card($user->id) : null;
            if ($byCard && (!$card || \App\Services\CreditCardService::available($card) + 0.001 < $serverTotal)) {
                DB::rollBack();
                return response()->json(['status' => false, 'message' => __('flash.' . ($card ? 'card_limit' : 'card_none'))], 422);
            }

            if (!$byCard && $lastBalance < $serverTotal) {
                DB::rollBack();
                return response()->json([
                    'status' => false,
                    'message' => __('shop.server.insufficient_balance', [
                        'balance' => \App\Support\Money::said($lastBalance),
                        'required' => \App\Support\Money::said($serverTotal),
                    ])
                ], 422);
            }

            // 5. Create order using server-calculated total
            $orderId = DB::table('orders')->insertGetId([
                'user_id' => $user->id,
                'total' => $serverTotal,
                'status' => 'paid',
                'activity_id' => $activity->id ?? null,
                'ship_to' => $request->input('ship_to'),
                'recipient_id' => $mate?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $runningBalance = $lastBalance;

            foreach ($validatedCart as $cartItem) {
                $product = $cartItem['product'];
                $quantity = $cartItem['quantity'];
                $itemSubtotal = $cartItem['subtotal'];

                if (!$byCard) {
                    $runningBalance -= $itemSubtotal;
                }

                if ($runningBalance < 0) {
                    throw new \Exception('Insufficient balance.');
                }

                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $product->id,
                    'catalog' => $catalogTable,
                    'sid' => $user->sid,
                    'name' => $product->product_name,
                    'price' => $cartItem['price'],
                    'qty' => $quantity,
                    'subtotal' => $itemSubtotal,
                    'type' => $product->type,
                    'category' => $product->category ?? 'Wants',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // One bank statement line per order, not one per item (Daniel,
            // 2026-10-22: "I don't want the bank statement to be full of
            // items"). The items stay in order_items. A Spending Activity is
            // always a Want - whatever is in the cart, even a donation or
            // groceries bought for it; a normal Supermarket trip is a Need.
            [$category, $label] = self::statementLine($catalogTable, $request->filled('activity_id'), $activity->title ?? null);
            if ($byCard) {
                // on the card: owed to the bank, paid with next month's statement - the current account is untouched
                \App\Services\CreditCardService::purchase($user, (float) $serverTotal, "{$label} (Order #{$orderId})", $orderId);
            } else {
                \App\Services\LedgerService::post(
                    $user->id,
                    'debit',
                    $category,
                    (float) $serverTotal,
                    "{$label} (Order #{$orderId})",
                    [
                        'sid' => $user->sid,
                        'bank_account_id' => $bankAccount->id,
                        'transaction_date' => now(),
                    ]
                );
            }

            session()->forget('cart');

            DB::commit();

            app(ParticipationService::class)->award($user->id, 'shopping', $catalogTable);

            // what lasts is in a closet now: the student's own, or the classmate's (App\Services\Wardrobe)
            $lasts = $request->input('ship_to') !== 'npo' && collect($validatedCart)->contains(fn ($line) => ($line['product']->lasts_years ?? 0) >= \App\Services\Wardrobe::DURABLE);
            if ($lasts && $mate) {
                // stored without the name, that App\Support\NotificationText adds in the reader's language
                app(\App\Services\NotificationService::class)->log((int) $mate->id, 'Mailbox', 'present_received', 'You have a present', 'A classmate has given you a present. It is already in your closet.', 'gift', 'green', $user);
            }

            // Checking out the Spending Activity assigned to the student's
            // class finishes it (blackboard + Engagement badge) - with a
            // shopping list, once the whole list is bought (it can take two
            // shops).
            $listState = $listMode ? \App\Services\ShoppingList::state($activity, $user) : null;
            if ($activity && (!$listMode || $listState['complete'])) {
                [$slotKey, $slotTitle, $slotType] = $activity->slot();
                $assigned = DB::table('mba_position')
                    ->where('activity_key', $slotKey)
                    ->where('sid', $user->sid)
                    ->where('cid', $user->grade)
                    ->where('activity_id', $request->activity_id)
                    ->exists();

                if ($assigned) {
                    app(\App\Services\ActivityCompletionService::class)
                        ->complete($user->id, $slotType, $slotTitle);
                }
            }

            return response()->json([
                'status' => true,
                'message' => __('shop.server.order_placed'),
                'order_id' => $orderId,
                // the receipt, linked under the payment message (partials/receipt-link)
                'receipt_url' => route('order.receipt', $orderId),
                'closet' => !$lasts ? null : ($mate ? ['text' => __('closet.gift_sent', ['name' => $mate->display_name])]
                    : ['text' => __('closet.in_closet'), 'url' => route('closet.index'), 'see' => __('closet.see')]),
                'balance' => $runningBalance,
                'total' => $serverTotal,
                // written like the bank writes money, in the student's language
                'balance_text' => zeds($runningBalance),
                'total_text' => zeds($serverTotal),
                // paid with the credit card: what is left on it
                'paid_with' => $byCard ? 'card' : 'account',
                'card_available_text' => $byCard ? zeds(\App\Services\CreditCardService::available($card)) : null,
                // the list after this order: done, or the next shop to go to
                'list_complete' => $listState['complete'] ?? null,
                'list_message' => $listState === null ? null : ($listState['complete']
                    ? __('spending.list.already_complete')
                    : __('spending.list.next_shop', ['shop' => collect($listState['lines'])->first(fn ($l) => $l['done'] < $l['qty'])['shop']])),
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => __('shop.server.order_failed'),
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
