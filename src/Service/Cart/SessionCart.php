<?php

namespace App\Service\Cart;

use App\Service\CartItem;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class SessionCart implements CartInterface
{
    private const SESSION_KEY = 'cart';

    public function __construct(private readonly RequestStack $requestStack)
    {
    }

    public function getItems(): array
    {
        return $this->getSession()->get(self::SESSION_KEY, []);
    }

    public function addItem(CartItem $item): void
    {
        $items = $this->getItems();

        if (isset($items[$item->getProductId()])) {
            $items[$item->getProductId()]->setQuantity(
                $items[$item->getProductId()]->getQuantity() + $item->getQuantity()
            );
        } else {
            $items[$item->getProductId()] = $item;
        }

        $this->save($items);
    }

    public function add(int $productId, int $quantity = 1): void
    {
        $items = $this->getItems();
        if (isset($items[$productId])) {
            $items[$productId]->setQuantity($items[$productId]->getQuantity() + $quantity);
            $this->save($items);
        }
    }

    public function remove(int $productId): void
    {
        $items = $this->getItems();
        unset($items[$productId]);
        $this->save($items);
    }

    public function updateQuantity(int $productId, int $quantity): void
    {
        $items = $this->getItems();
        if (isset($items[$productId])) {
            if ($quantity <= 0) {
                $this->remove($productId);
                return;
            }
            $items[$productId]->setQuantity($quantity);
            $this->save($items);
        }
    }

    public function clear(): void
    {
        $this->save([]);
    }

    public function has(int $productId): bool
    {
        return isset($this->getItems()[$productId]);
    }

    public function getTotalItems(): int
    {
        return array_sum(
            array_map(fn(CartItem $item) => $item->getQuantity(), $this->getItems())
        );
    }

    private function save(array $items): void
    {
        $this->getSession()->set(self::SESSION_KEY, $items);
    }

    private function getSession(): SessionInterface
    {
        return $this->requestStack->getSession();
    }
}