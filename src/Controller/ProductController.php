<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Product;
use App\Form\OrderType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    #[Route('/product', name: 'app_product')]
    public function index(Request $request): Response
    {
        $product = new Product();
        $product->setName('Premium Wireless Headphones');
        $product->setPrice('129.99');
        $product->setDescription('Experience superior sound quality with our premium wireless headphones. Features active noise cancellation, 30-hour battery life, and premium comfort padding.');
        $product->setBrand('AudioTech');
        $product->setColor('Matte Black');
        $product->setConnectivity('Bluetooth 5.0');
        $product->setBatteryLife('30 hours');
        $product->setImageUrl('https://images.pexels.com/photos/90946/pexels-photo-90946.jpeg?auto=compress&cs=tinysrgb&w=800');

        $orderForm = $this->createForm(OrderType::class);
        $orderForm->handleRequest($request);

        if ($orderForm->isSubmitted() && $orderForm->isValid()) {
            $this->addFlash('success', 'Product added to cart successfully!');

            return $this->redirectToRoute('app_product');
        }

        return $this->render('product/index.html.twig', [
            'product' => $product,
            'form' => $orderForm->createView(),
        ]);
    }
}
