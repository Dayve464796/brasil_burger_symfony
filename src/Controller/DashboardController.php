<?php

namespace App\Controller;

use App\Repository\CommandeRepository;
use App\Repository\BurgerRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
        #[Route('/dashboard', name: 'app_dashboard')]
        public function index(
        CommandeRepository $commandeRepository,
        BurgerRepository $burgerRepository
    ): Response {
        return $this->render('dashboard/index.html.twig', [
            'commandesJour' => $commandeRepository->countCommandesDuJour(),
            'commandesAnnulees' => $commandeRepository->countCommandesAnnuleesDuJour(),
            'recettesJour' => $commandeRepository->recettesDuJour(),
            'burgersTop' => $burgerRepository->burgersLesPlusVendusDuJour(),
        ]);
    }
}