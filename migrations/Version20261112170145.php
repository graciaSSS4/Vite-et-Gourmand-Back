<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261112170145 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE commande_menu DROP FOREIGN KEY `FK_16693B7082EA2E54`');
        $this->addSql('ALTER TABLE commande_menu DROP FOREIGN KEY `FK_16693B70CCD7E912`');
        $this->addSql('ALTER TABLE menu_regime DROP FOREIGN KEY `FK_79C112A435E7D534`');
        $this->addSql('ALTER TABLE menu_regime DROP FOREIGN KEY `FK_79C112A4CCD7E912`');
        $this->addSql('ALTER TABLE menu_theme DROP FOREIGN KEY `FK_6D9C46F59027487`');
        $this->addSql('ALTER TABLE menu_theme DROP FOREIGN KEY `FK_6D9C46FCCD7E912`');
        $this->addSql('DROP TABLE commande_menu');
        $this->addSql('DROP TABLE menu_regime');
        $this->addSql('DROP TABLE menu_theme');
        $this->addSql('ALTER TABLE commande ADD menu_id INT NOT NULL');
        $this->addSql('ALTER TABLE commande ADD CONSTRAINT FK_6EEAA67DCCD7E912 FOREIGN KEY (menu_id) REFERENCES menu (id)');
        $this->addSql('CREATE INDEX IDX_6EEAA67DCCD7E912 ON commande (menu_id)');
        $this->addSql('ALTER TABLE menu ADD theme_id INT NOT NULL, ADD regime_entity_id INT NOT NULL');
        $this->addSql('ALTER TABLE menu ADD CONSTRAINT FK_7D053A9359027487 FOREIGN KEY (theme_id) REFERENCES theme (id)');
        $this->addSql('ALTER TABLE menu ADD CONSTRAINT FK_7D053A931DFF30B2 FOREIGN KEY (regime_entity_id) REFERENCES regime (id)');
        $this->addSql('CREATE INDEX IDX_7D053A9359027487 ON menu (theme_id)');
        $this->addSql('CREATE INDEX IDX_7D053A931DFF30B2 ON menu (regime_entity_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE commande_menu (commande_id INT NOT NULL, menu_id INT NOT NULL, INDEX IDX_16693B7082EA2E54 (commande_id), INDEX IDX_16693B70CCD7E912 (menu_id), PRIMARY KEY (commande_id, menu_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE menu_regime (menu_id INT NOT NULL, regime_id INT NOT NULL, INDEX IDX_79C112A435E7D534 (regime_id), INDEX IDX_79C112A4CCD7E912 (menu_id), PRIMARY KEY (menu_id, regime_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE menu_theme (menu_id INT NOT NULL, theme_id INT NOT NULL, INDEX IDX_6D9C46F59027487 (theme_id), INDEX IDX_6D9C46FCCD7E912 (menu_id), PRIMARY KEY (menu_id, theme_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE commande_menu ADD CONSTRAINT `FK_16693B7082EA2E54` FOREIGN KEY (commande_id) REFERENCES commande (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE commande_menu ADD CONSTRAINT `FK_16693B70CCD7E912` FOREIGN KEY (menu_id) REFERENCES menu (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE menu_regime ADD CONSTRAINT `FK_79C112A435E7D534` FOREIGN KEY (regime_id) REFERENCES regime (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE menu_regime ADD CONSTRAINT `FK_79C112A4CCD7E912` FOREIGN KEY (menu_id) REFERENCES menu (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE menu_theme ADD CONSTRAINT `FK_6D9C46F59027487` FOREIGN KEY (theme_id) REFERENCES theme (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE menu_theme ADD CONSTRAINT `FK_6D9C46FCCD7E912` FOREIGN KEY (menu_id) REFERENCES menu (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE commande DROP FOREIGN KEY FK_6EEAA67DCCD7E912');
        $this->addSql('DROP INDEX IDX_6EEAA67DCCD7E912 ON commande');
        $this->addSql('ALTER TABLE commande DROP menu_id');
        $this->addSql('ALTER TABLE menu DROP FOREIGN KEY FK_7D053A9359027487');
        $this->addSql('ALTER TABLE menu DROP FOREIGN KEY FK_7D053A931DFF30B2');
        $this->addSql('DROP INDEX IDX_7D053A9359027487 ON menu');
        $this->addSql('DROP INDEX IDX_7D053A931DFF30B2 ON menu');
        $this->addSql('ALTER TABLE menu DROP theme_id, DROP regime_entity_id');
    }
}
