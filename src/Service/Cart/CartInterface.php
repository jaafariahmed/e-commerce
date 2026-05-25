<?php

namespace App\Service\Cart;

use App\Service\CartItem;

interface CartInterface
{
    /** @return CartItem[] */
    public function getItems(): array;

    public function addItem(CartItem $item): void;

    public function add(int $productId, int $quantity = 1): void;

    public function remove(int $productId): void;

    public function updateQuantity(int $productId, int $quantity): void;

    public function clear(): void;

    public function has(int $productId): bool;

    public function getTotalItems(): int;
}