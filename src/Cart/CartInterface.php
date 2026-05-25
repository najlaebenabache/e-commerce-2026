<?php

declare(strict_types=1);

namespace App\Cart;

use App\Entity\Product;

/**
 * Contrat commun à toutes les implémentations de panier.
 */
interface CartInterface
{
    /** Ajoute un produit (ou incrémente sa quantité s'il est déjà présent). */
    public function add(Product $product, int $quantity = 1): void;

    /** Retire complètement une ligne du panier à partir de l'identifiant produit. */
    public function remove(int $productId): void;

    /** Vide entièrement le panier. */
    public function clear(): void;

    /** Retourne les lignes du panier (tableau indexé par identifiant produit). */
    public function getItems(): array;

    /** Calcule le montant total du panier. */
    public function getTotal(): float;
}
