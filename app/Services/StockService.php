<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockService
{
    /**
     * Save a stock transaction and update the product quantity together.
     *
     * in         : adds the quantity
     * out        : removes the quantity
     * adjustment : adds a signed number (-3 removes 3, 3 adds 3)
     */
    public function record(array $data, int $userId): StockTransaction
    {
        return DB::transaction(function () use ($data, $userId) {
            // Lock the row so two users cannot sell the same stock at once.
            $product = Product::whereKey($data['product_id'])->lockForUpdate()->firstOrFail();

            $quantity = (int) $data['quantity'];
            $change = $data['type'] === 'out' ? -$quantity : $quantity;
            $newQuantity = $product->quantity + $change;

            if ($newQuantity < 0) {
                throw ValidationException::withMessages([
                    'quantity' => "Not enough stock. Only {$product->quantity} available.",
                ]);
            }

            $product->quantity = $newQuantity;
            $product->save();

            return StockTransaction::create([
                'product_id' => $product->id,
                'supplier_id' => $data['type'] === 'in' ? ($data['supplier_id'] ?? null) : null,
                'user_id' => $userId,
                'type' => $data['type'],
                'quantity' => $quantity,
                'reference_no' => $data['reference_no'] ?? null,
                'note' => $data['note'] ?? null,
            ]);
        });
    }
}
