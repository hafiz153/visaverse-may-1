<?php

namespace App\Repositories;

use App\Models\Cart;
use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;

class CartRepository
{
    /**
     * Get all cart items for a user or session.
     */
    public function getCartItems($userId = null, $sessionId = null): Collection
    {
        return Cart::with(['service', 'service.serviceType'])
            ->forUserOrSession($userId, $sessionId)
            ->get();
    }

    /**
     * Add item to cart.
     */
    public function addToCart(array $data): Cart
    {
        $service = Service::findOrFail($data['service_id']);
        
        // Check if item already exists in cart
        $existingItem = Cart::forUserOrSession($data['user_id'] ?? null, $data['session_id'] ?? null)
            ->where('service_id', $data['service_id'])
            ->first();

        if ($existingItem) {
            $existingItem->quantity += $data['quantity'] ?? 1;
            $existingItem->save();
            return $existingItem;
        }

        return Cart::create([
            'user_id' => $data['user_id'] ?? null,
            'session_id' => $data['session_id'] ?? null,
            'service_id' => $data['service_id'],
            'quantity' => $data['quantity'] ?? 1,
            'price' => $service->price,
            'service_data' => [
                'name' => $service->name,
                'title' => $service->title,
                'description' => $service->description,
                'processing_time' => $service->processing_time,
            ],
        ]);
    }

    /**
     * Update cart item quantity.
     */
    public function updateQuantity(int $cartId, int $quantity): bool
    {
        $cartItem = Cart::findOrFail($cartId);
        
        if ($quantity <= 0) {
            return $this->removeFromCart($cartId);
        }

        $cartItem->quantity = $quantity;
        return $cartItem->save();
    }

    /**
     * Remove item from cart.
     */
    public function removeFromCart(int $cartId): bool
    {
        $cartItem = Cart::findOrFail($cartId);
        return $cartItem->delete();
    }

    /**
     * Clear all cart items for user or session.
     */
    public function clearCart($userId = null, $sessionId = null): bool
    {
        return Cart::forUserOrSession($userId, $sessionId)->delete();
    }

    /**
     * Get cart total.
     */
    public function getCartTotal($userId = null, $sessionId = null): float
    {
        return Cart::forUserOrSession($userId, $sessionId)
            ->get()
            ->sum('total_price');
    }

    /**
     * Get cart items count.
     */
    public function getCartItemsCount($userId = null, $sessionId = null): int
    {
        return Cart::forUserOrSession($userId, $sessionId)
            ->sum('quantity');
    }

    /**
     * Transfer cart from session to user.
     */
    public function transferCartToUser(string $sessionId, int $userId): bool
    {
        $sessionCartItems = Cart::forSession($sessionId)->get();
        
        foreach ($sessionCartItems as $sessionItem) {
            $existingUserItem = Cart::forUser($userId)
                ->where('service_id', $sessionItem->service_id)
                ->first();

            if ($existingUserItem) {
                $existingUserItem->quantity += $sessionItem->quantity;
                $existingUserItem->save();
                $sessionItem->delete();
            } else {
                $sessionItem->update([
                    'user_id' => $userId,
                    'session_id' => null,
                ]);
            }
        }

        return true;
    }

    /**
     * Find cart item by ID.
     */
    public function find(int $id): Cart
    {
        return Cart::with(['service', 'service.serviceType'])->findOrFail($id);
    }
}
