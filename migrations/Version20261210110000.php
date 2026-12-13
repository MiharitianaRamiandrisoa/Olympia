<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261210110000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajoute un slug aux artistes pour les URLs de la galerie';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE artiste ADD slug VARCHAR(180) DEFAULT NULL');

        $artists = $this->connection->fetchAllAssociative('SELECT id, nom FROM artiste ORDER BY id');
        $usedSlugs = [];

        foreach ($artists as $artist) {
            $slug = strtolower((string) iconv('UTF-8', 'ASCII//TRANSLIT', (string) $artist['nom']));
            $slug = trim((string) preg_replace('/[^a-z0-9]+/', '-', $slug), '-');
            $slug = $slug !== '' ? $slug : 'artiste';
            $baseSlug = $slug;
            $suffix = 2;

            while (isset($usedSlugs[$slug])) {
                $slug = $baseSlug . '-' . $suffix++;
            }

            $usedSlugs[$slug] = true;
            $this->addSql('UPDATE artiste SET slug = ? WHERE id = ?', [$slug, (int) $artist['id']]);
        }

        $this->addSql('ALTER TABLE artiste MODIFY slug VARCHAR(180) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_ARTISTE_SLUG ON artiste (slug)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX UNIQ_ARTISTE_SLUG ON artiste');
        $this->addSql('ALTER TABLE artiste DROP slug');
    }
}
