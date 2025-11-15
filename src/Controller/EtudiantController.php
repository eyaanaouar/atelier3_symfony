<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EtudiantController extends AbstractController
{
    #[Route('/etudiant', name: 'app_etudiant')]
    public function index(): Response
    {
        return $this->render('etudiant/index.html.twig', [
            'controller_name' => 'EtudiantController',
        ]);
    }
    #[Route('/list', name: 'liste_etudiants')]
    public function listEtudiant(): Response
    {
        // liste etudiants
        $etudiants = ["Ali", "Med"];
        $modules = [
            [

                "id" => 1,
                "nom" => "Symfony",
                "enseignant" => "Ali",
                "nbreHeures" => 42,
                "date" => "2021-12-12"
            ],
            [

                "id" => 2,
                "nom" => "JEE",
                "enseignant" => "Med",
                "nbreHeures" => 31,
                "date" => "2021-10-12"
            ],
            [

                "id" => 3,
                "nom" => "BD",
                "enseignant" => "Islem",
                "nbreHeures" => 21,
                "date" => "2021-09-12"
            ]
        ];

        return $this->render('etudiant/index.html.twig', [
            'etudiants' => $etudiants ,
             'listeModules' => $modules

        ]);
    }
    #[Route('/Affectation', name: 'affectation')]
    public function affecter(): Response
    {
        return $this->render('etudiant/affecter.html.twig', [

        ]);
    }

    #[Route('/indexfils', name: 'index_fils')]
    public function indexfils(): Response
    {
        $etudiants = ["Ali", "Med"];
        $modules = [
            [
                "id" => 1,
                "nom" => "Symfony",
                "enseignant" => "Ali",
                "nbreHeures" => 42,
                "date" => "2021-12-12"
            ],
            [
                "id" => 2,
                "nom" => "JEE",
                "enseignant" => "Med",
                "nbreHeures" => 31,
                "date" => "2021-10-12"
            ],
            [
                "id" => 3,
                "nom" => "BD",
                "enseignant" => "Islem",
                "nbreHeures" => 21,
                "date" => "2021-09-12"
            ]
        ];

        return $this->render('base.html.twig', [
            'etudiants' => $etudiants,
            'listeModules' => $modules

        ]);
    }
}
