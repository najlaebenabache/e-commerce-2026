<?php

declare(strict_types=1);

namespace App\Cart;

use App\Entity\Product;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Façade applicative : délègue toutes les opérations à l'implémentation de panier injectée.
 */
class CartHandler
{
    public function __construct(
        #[Autowire(service: SessionCart::class)]
        private readonly CartInterface $backend,
    ) {
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $this->backend->add($product, $quantity);
    }

    public function remove(int $productId): void
    {
        $this->backend->remove($productId);
    }

    public function clear(): void
    {
        $this->backend->clear();
    }

    public function getItems(): array
    {
        return $this->backend->getItems();
    }

    public function getTotal(): float
    {
        return $this->backend->getTotal();
    }
}
