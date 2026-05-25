<?php

declare(strict_types=1);

namespace App\Controller;

use App\Cart\CartHandler;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class ShopController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(ProductRepository $products): Response
    {
        return $this->render('shop/index.html.twig', [
            'products' => $products->findAll(),
        ]);
    }

    #[Route('/categories', name: 'browse_categories')]
    public function browseCategories(CategoryRepository $categories): Response
    {
        return $this->render('shop/browse_categories.html.twig', [
            'categories' => $categories->findAll(),
        ]);
    }

    #[Route('/category/{id}', name: 'products_by_category')]
    public function productsByCategory(int $id, CategoryRepository $categories): Response
    {
        $category = $categories->find($id);

        if (null === $category) {
            throw $this->createNotFoundException('Catégorie non trouvée');
        }

        return $this->render('shop/products_by_category.html.twig', [
            'category' => $category,
            'products' => $category->getProducts(),
        ]);
    }

    #[Route('/product/{id}', name: 'product_details')]
    public function productDetails(int $id, ProductRepository $products): Response
    {
        $product = $products->find($id);

        if (null === $product) {
            throw $this->createNotFoundException('Produit non trouvé');
        }

        return $this->render('shop/product_details.html.twig', [
            'product' => $product,
        ]);
    }

    #[Route('/cart', name: 'cart')]
    public function cart(CartHandler $cart): Response
    {
        return $this->render('shop/cart.html.twig', [
            'cart' => $cart->getItems(),
            'total' => $cart->getTotal(),
        ]);
    }

    #[Route('/cart/add/{id}', name: 'cart_add')]
    public function cartAdd(int $id, ProductRepository $products, CartHandler $cart): Response
    {
        $product = $products->find($id);

        if (null === $product) {
            throw $this->createNotFoundException('Produit non trouvé');
        }

        $cart->add($product);

        return $this->redirectToRoute('cart');
    }

    #[Route('/cart/remove/{id}', name: 'cart_remove')]
    public function cartRemove(int $id, CartHandler $cart): Response
    {
        $cart->remove($id);

        return $this->redirectToRoute('cart');
    }

    #[Route('/login', name: 'login')]
    public function login(AuthenticationUtils $auth): Response
    {
        return $this->render('shop/login.html.twig', [
            'last_username' => $auth->getLastUsername(),
            'error' => $auth->getLastAuthenticationError(),
        ]);
    }

    #[Route('/profile', name: 'profile')]
    public function profile(): Response
    {
        return $this->render('shop/profile.html.twig');
    }
}
