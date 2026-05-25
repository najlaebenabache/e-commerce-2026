<?php

declare(strict_types=1);

namespace App\Controller;

use App\Form\Type\CreditCardType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PaymentController extends AbstractController
{
    #[Route(name: 'app_payment', path: '/pay', methods: ['GET', 'POST'])]
    public function index(Request $request): Response
    {
        $checkout = $this->createForm(CreditCardType::class);
        $checkout->handleRequest($request);

        if ($checkout->isSubmitted() && $checkout->isValid()) {
            // On ne persiste jamais les données de carte côté application : en
            // production elles partiraient chez un prestataire (Stripe, PayPal…)
            // qui renvoie un jeton. Ici on confirme simplement la soumission.
            $this->addFlash('success', 'Paiement accepté. Merci pour votre commande !');

            // Post/Redirect/Get : empêche de rejouer le POST lors d'un rechargement.
            return $this->redirectToRoute('app_payment');
        }

        return $this->render('payment/index.html.twig', [
            'form' => $checkout,
        ]);
    }
}
