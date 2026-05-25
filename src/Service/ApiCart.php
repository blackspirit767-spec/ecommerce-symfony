<?php

namespace App\Service;

use App\Interface\CartInterface;

class ApiCart implements CartInterface
{
    public function add(int $productId, int $quantity): void
    {
        // Simulation appel API - à implémenter
        dd('ApiCart::add', $productId, $quantity);
    }

    public function remove(int $productId): void
    {
        dd('ApiCart::remove', $productId);
    }

    public function getItems(): array
    {
        dd('ApiCart::getItems');
    }

    public function clear(): void
    {
        dd('ApiCart::clear');
    }

    public function getTotal(): float
    {
        dd('ApiCart::getTotal');
    }
}
