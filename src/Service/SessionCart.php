<?php

namespace App\Service;

use App\Interface\CartInterface;
use App\Repository\ProductRepository;
use Symfony\Component\HttpFoundation\RequestStack;

class SessionCart implements CartInterface
{
    private const CART_KEY = 'cart';

    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly ProductRepository $productRepository,
    ) {}

    public function add(int $productId, int $quantity): void
    {
        $cart = $this->getItems();
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $product = $this->productRepository->find($productId);
            if (!$product) {
                return;
            }
            $cart[$productId] = [
                'productId' => $productId,
                'name'      => $product->getName(),
                'price'     => $product->getPrice(),
                'quantity'  => $quantity,
            ];
        }
        $this->requestStack->getSession()->set(self::CART_KEY, $cart);
    }

    public function remove(int $productId): void
    {
        $cart = $this->getItems();
        unset($cart[$productId]);
        $this->requestStack->getSession()->set(self::CART_KEY, $cart);
    }

    public function getItems(): array
    {
        return $this->requestStack->getSession()->get(self::CART_KEY, []);
    }

    public function clear(): void
    {
        $this->requestStack->getSession()->remove(self::CART_KEY);
    }

    public function getTotal(): float
    {
        $total = 0.0;
        foreach ($this->getItems() as $item) {
            $total += (float) $item['price'] * $item['quantity'];
        }
        return $total;
    }
}
