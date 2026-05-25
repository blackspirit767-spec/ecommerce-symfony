<?php

namespace App\Controller;

use App\Entity\Product;
use App\Form\AddToCartType;
use App\Service\CartHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    #[Route('/product/{id}', name: 'app_product_details')]
    public function details(Product $product, Request $request, CartHandler $cartHandler): Response
    {
        $form = $this->createForm(AddToCartType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $quantity = $form->get('quantity')->getData();
            $cartHandler->add($product->getId(), $quantity);
            $this->addFlash('success', 'Produit ajouté au panier !');
            return $this->redirectToRoute('app_product_details', ['id' => $product->getId()]);
        }

        return $this->render('product/details.html.twig', [
            'product' => $product,
            'form'    => $form->createView(),
        ]);
    }
}
