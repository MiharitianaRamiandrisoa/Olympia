<?php

namespace App\Controller\Admin;

use App\Entity\Media;
use App\Entity\Oeuvre;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\Image;

final class OeuvreCrudController extends AbstractEntityCrudController
{
    protected static string $entityClass = Oeuvre::class;

    public function configureFields(string $pageName): iterable
    {
        if ($pageName === Crud::PAGE_INDEX) {
            return [
                ImageField::new('imageMedia', 'Image')->setBasePath('')->formatValue(static fn (?Media $media): ?string => $media?->getChemin()),
                TextField::new('titre', 'Titre'),
                AssociationField::new('artiste', 'Artiste'),
                NumberField::new('prix', 'Prix (Ar)')->setNumDecimals(0),
                TextField::new('dimensions', 'Dimensions'),
                TextField::new('categorie', 'Catégorie'),
                BooleanField::new('estMiseEnAvant', 'Mis en avant')->renderAsSwitch(),
                BooleanField::new('estActive', 'Publié')->renderAsSwitch(),
            ];
        }

        return [
            TextField::new('titre', 'Titre')->setRequired(true),
            NumberField::new('prix', 'Prix (Ar)')
                ->setNumDecimals(0)
                ->setHelp('Laissez vide si le prix n’est pas communiqué.'),
            TextField::new('dimensions', 'Dimensions')
                ->setHelp('Exemple : 80 × 60 cm'),
            AssociationField::new('artiste', 'Artiste')
                ->setRequired(true)
                ->setHelp('Sélectionnez l’artiste associé à cette œuvre.'),
            $this->richTextField('description', 'Description'),
            Field::new('imageUpload', 'Photo de l’œuvre')
                ->setFormType(FileType::class)
                ->setFormTypeOption('mapped', true)
                ->setFormTypeOption('required', $pageName === Crud::PAGE_NEW)
                ->setFormTypeOption('constraints', [new Image(maxSize: '8M', maxWidth: 8000, maxHeight: 8000)])
                ->setFormTypeOption('attr', ['accept' => 'image/jpeg,image/png,image/webp,image/avif'])
                ->setHelp('Vous pouvez envoyer une image de qualité (8 Mo maximum). Le site génère automatiquement les versions WebP adaptées à chaque écran.')
                ->onlyOnForms(),
            BooleanField::new('estActive', 'Afficher sur le site')->renderAsSwitch(),
        ];
    }
}
 

