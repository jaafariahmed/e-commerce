<?php

namespace App\Controller;

use App\Form\AddToCartType;
use App\Service\Cart\CartHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/cart', name: 'cart_')]
class CartController extends AbstractController
{
    public function __construct(private readonly CartHandler $cartHandler)
    {
    }

    #[Route('', name: 'index')]
    public function index(): Response
    {
        return $this->render('cart/index.html.twig', [
            'items' => $this->cartHandler->getCartItems(),
            'total' => $this->cartHandler->getTotal(),
        ]);
    }

    #[Route('/add/{id}', name: 'add', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function add(int $id, Request $request): Response
    {
        $form = $this->createForm(AddToCartType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $quantity = $form->get('quantity')->getData();
            try {
                $this->cartHandler->addProduct($id, $quantity);
                $this->addFlash('success', 'Produit ajouté au panier.');
            } catch (\InvalidArgumentException $e) {
                $this->addFlash('danger', $e->getMessage());
            } catch (\RuntimeException $e) {
                $this->addFlash('warning', $e->getMessage());
            }
        }

        return $this->redirectToRoute('cart_index');
    }

    #[Route('/remove/{id}', name: 'remove', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function remove(int $id): Response
    {
        $this->cartHandler->removeProduct($id);
        $this->addFlash('success', 'Produit retiré du panier.');
        return $this->redirectToRoute('cart_index');
    }

    #[Route('/clear', name: 'clear', methods: ['POST'])]
    public function clear(): Response
    {
        $this->cartHandler->clearCart();
        $this->addFlash('success', 'Votre panier a été vidé.');
        return $this->redirectToRoute('cart_index');
    }
}