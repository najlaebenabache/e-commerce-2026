<?php

declare(strict_types=1);

namespace App\Cart;

use App\Entity\Product;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class SessionCart implements CartInterface
{
    private const STORAGE_KEY = 'cart';

    public function __construct(
        private readonly RequestStack $requests,
    ) {
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $lines = $this->read();
        $key = $product->getId();

        if (!isset($lines[$key])) {
            $lines[$key] = ['product' => $product, 'quantity' => 0];
        }

        $lines[$key]['quantity'] += $quantity;

        $this->write($lines);
    }

    public function remove(int $productId): void
    {
        $lines = $this->read();
        unset($lines[$productId]);
        $this->write($lines);
    }

    public function clear(): void
    {
        $this->session()->remove(self::STORAGE_KEY);
    }

    public function getItems(): array
    {
        return $this->read();
    }

    public function getTotal(): float
    {
        return array_reduce(
            $this->read(),
            static fn (float $carry, array $line): float => $carry + (float) $line['product']->getPrice() * $line['quantity'],
            0.0,
        );
    }

    /** @return array<int, array{product: Product, quantity: int}> */
    private function read(): array
    {
        return $this->session()->get(self::STORAGE_KEY, []);
    }

    /** @param array<int, array{product: Product, quantity: int}> $lines */
    private function write(array $lines): void
    {
        $this->session()->set(self::STORAGE_KEY, $lines);
    }

    private function session(): SessionInterface
    {
        return $this->requests->getSession();
    }
}
