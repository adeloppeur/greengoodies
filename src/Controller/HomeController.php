<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    // "/" = l'adresse de base du site : la page d'accueil s'ouvre directement
    #[Route('/', name: 'app_home')]
    public function index(ProductRepository $productRepository): Response   // Symfony nous donne le repository tout seul
    {
        return $this->render('home/index.html.twig', [
            'products' => $productRepository->findAll(),   // tous les produits (SELECT * FROM product), pas de tri ni de pagination (specs)
        ]);
    }
}
