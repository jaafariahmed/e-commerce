<?php

namespace App\Service;

final class CartItem
{
    public function __construct(
        private readonly int $productId,
        private readonly string $productName,
        private readonly float $unitPrice,
        private int $quantity,
        private readonly ?string $imageUrl = null,
    ) {
    }

    public function getProductId(): int { return $this->productId; }
    public function getProductName(): string { return $this->productName; }
    public function getUnitPrice(): float { return $this->unitPrice; }
    public function getQuantity(): int { return $this->quantity; }
    public function setQuantity(int $quantity): void { $this->quantity = $quantity; }
    public function getImageUrl(): ?string { return $this->imageUrl; }
    public function getSubtotal(): float { return $this->unitPrice * $this->quantity; }
}