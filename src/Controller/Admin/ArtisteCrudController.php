<?php

namespace App\Controller\Admin;

use App\Entity\Artiste;
use App\Entity\Oeuvre;
use Doctrine\ORM\EntityManagerInterface;

final class ArtisteCrudController extends AbstractEntityCrudController
{
    protected static string $entityClass = Artiste::class;

    public function deleteEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if ($entityInstance instanceof Artiste) {
            foreach ($entityManager->getRepository(Oeuvre::class)->findBy(['artiste' => $entityInstance]) as $oeuvre) {
                $oeuvre->setArtiste(null);
            }
        }

        parent::deleteEntity($entityManager, $entityInstance);
    }
}
