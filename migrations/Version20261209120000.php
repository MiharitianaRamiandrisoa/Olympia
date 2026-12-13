<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261209120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Nettoie les références d’œuvres vers des artistes supprimés';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            UPDATE oeuvre o
            LEFT JOIN artiste a ON a.id = o.artiste_id
            SET o.artiste_id = NULL
            WHERE o.artiste_id IS NOT NULL AND a.id IS NULL
        SQL);
    }

    public function down(Schema $schema): void
    {
        // Les références supprimées ne peuvent pas être restaurées automatiquement.
    }
}
