<?php

namespace App\Service\Cart;

use App\Entity\Product;
use App\Repository\ProductRepository;
use App\Service\CartItem;

class CartHandler
{
    public function __construct(
        private readonly CartInterface $cart,
        private readonly ProductRepository $productRepository,
    ) {
    }

    public function addProduct(int $productId, int $quantity = 1): void
    {
        $product = $this->productRepository->find($productId);

        if (!$product instanceof Product) {
            throw new \InvalidArgumentException(
                sprintf('Produit introuvable avec l\'identifiant %d.', $productId)
            );
        }

        if (!$product->isInStock()) {
            throw new \RuntimeException(
                sprintf('Le produit "%s" n\'est plus en stock.', $product->getName())
            );
        }

        $cartItem = new CartItem(
            productId: $product->getId(),
            productName: $product->getName(),
            unitPrice: (float) $product->getPrice(),
            quantity: $quantity,
            imageUrl: $product->getImageUrl(),
        );

        $this->cart->addItem($cartItem);
    }

    public function removeProduct(int $productId): void
    {
        $this->cart->remove($productId);
    }

    public function updateQuantity(int $productId, int $quantity): void
    {
        $this->cart->updateQuantity($productId, $quantity);
    }

    public function clearCart(): void
    {
        $this->cart->clear();
    }

    public function getCartItems(): array
    {
        return $this->cart->getItems();
    }

    public function getTotal(): float
    {
        return array_sum(
            array_map(fn(CartItem $item) => $item->getSubtotal(), $this->cart->getItems())
        );
    }

    public function getTotalItems(): int
    {
        return $this->cart->getTotalItems();
    }
}