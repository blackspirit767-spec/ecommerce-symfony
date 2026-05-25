<?php

namespace App\Controller;

use App\Service\CartHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CartController extends AbstractController
{
    #[Route('/cart', name: 'app_cart')]
    public function index(CartHandler $cartHandler): Response
    {
        return $this->render('cart/index.html.twig', [
            'items' => $cartHandler->getItems(),
            'total' => $cartHandler->getTotal(),
        ]);
    }

    #[Route('/cart/remove/{productId}', name: 'app_cart_remove')]
    public function remove(int $productId, CartHandler $cartHandler): Response
    {
        $cartHandler->remove($productId);
        $this->addFlash('success', 'Produit retiré du panier.');
        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/clear', name: 'app_cart_clear')]
    public function clear(CartHandler $cartHandler): Response
    {
        $cartHandler->clear();
        $this->addFlash('success', 'Panier vidé.');
        return $this->redirectToRoute('app_cart');
    }
}
