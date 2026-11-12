<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261111190436 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE horaire ADD heure_ouverture VARCHAR(50) NOT NULL, ADD heure_fermeture VARCHAR(50) NOT NULL, DROP am_opening_time, DROP pm_opening_hour');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE horaire ADD am_opening_time VARCHAR(50) NOT NULL, ADD pm_opening_hour VARCHAR(50) NOT NULL, DROP heure_ouverture, DROP heure_fermeture');
    }
}
