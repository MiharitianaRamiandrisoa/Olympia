<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261215120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Supprime l’année des œuvres de la galerie';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE oeuvre DROP annee');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE oeuvre ADD annee INT DEFAULT NULL');
    }
}
