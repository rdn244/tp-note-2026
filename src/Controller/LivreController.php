<?php

namespace App\Controller;

use App\Repository\LivreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LivreController extends AbstractController
{
    #[Route('/livre', name: 'app_livre')]
    public function index(LivreRepository $livreRepository): Response
    {
        // On définit des critères vides par défaut pour l'affichage initial
        $criteria = [
            'q' => '',
            'minPrix' => '',
            'disponible' => false,
        ];

        return $this->render('livre/index.html.twig', [
            'livres' => $livreRepository->findAll(),
            'criteria' => $criteria,
        ]);
    }

    #[Route('/livre/recherche', name: 'app_livre_recherche', methods: ['GET'])]
    public function recherche(Request $request, LivreRepository $livreRepository): Response
    {
        // On récupère les données saisies par l'utilisateur
        $criteria = [
            'q' => $request->query->get('q', ''),
            'minPrix' => $request->query->get('minPrix', ''),
            'disponible' => $request->query->get('disponible'),
        ];

        // On utilise la méthode de recherche personnalisée du Repository
        $livres = $livreRepository->searchLivres($criteria);

        return $this->render('livre/recherche.html.twig', [
            'livres' => $livres,
            'criteria' => $criteria,
        ]);
    }
}