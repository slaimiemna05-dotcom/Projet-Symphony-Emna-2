<?php

namespace App\Controller\Admin;

use App\Entity\Peinture;
use App\Entity\Commentaire;
use App\Entity\Categorie;
use App\Entity\Personne;
use App\Entity\User;
use App\Repository\PeintureRepository;
use App\Repository\CommentaireRepository;
use App\Repository\CategorieRepository;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(
        private PeintureRepository $peintureRepository,
        private CommentaireRepository $commentaireRepository,
        private CategorieRepository $categorieRepository
    ) {
    }

    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig', [
            'countPeintures' => $this->peintureRepository->count([]),
            'countCommentaires' => $this->commentaireRepository->count([]),
            'countCategories' => $this->categorieRepository->count([]),
            'latestPeintures' => $this->peintureRepository->findBy([], ['id' => 'DESC'], 5),
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Projet Peinture');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Tableau de bord', 'fa fa-home');
        yield MenuItem::linkTo(PeintureCrudController::class, 'Peintures', 'fas fa-palette');
        yield MenuItem::subMenu('Gestion des commentaires', 'fas fa-comments')->setSubItems([
            MenuItem::linkTo(CommentaireCrudController::class, 'Commentaires', 'fas fa-comment'),
            MenuItem::linkTo(PersonneCrudController::class, 'Auteurs des commentaires', 'fas fa-user'),
        ]); //section naaamlouha !!! 
        yield MenuItem::linkTo(CategorieCrudController::class, 'Catégories', 'fas fa-list');

        if ($this->isGranted('ROLE_ADMIN')) {
            yield MenuItem::linkTo(UserCrudController::class, 'Utilisateurs', 'fas fa-users');
        }

        yield MenuItem::section();
        yield MenuItem::linkToLogout('Déconnexion', 'fas fa-sign-out-alt');
    }
}
