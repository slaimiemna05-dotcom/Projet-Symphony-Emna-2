<?php

namespace App\Controller\Admin;

use App\Entity\Commentaire;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;

class CommentaireCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Commentaire::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('nomc', 'Nom du commentaire'),
            TextEditorField::new('contenu', 'Contenu'),
            DateField::new('date', 'Date de publication'),
            AssociationField::new('fk_pers', 'Auteur (Personne)')
                ->setRequired(true)
                ->setHelp('Veuillez sélectionner la personne qui a écrit ce commentaire.'),
            AssociationField::new('fk_peinture', 'Peinture associée')
                ->setRequired(true)
                ->setHelp('Sélectionnez la peinture sur laquelle porte ce commentaire.'),
        ];
    }
}
