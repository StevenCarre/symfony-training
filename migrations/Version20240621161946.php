<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240621161946 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE seance ADD debut DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', DROP date, DROP heure_debut');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE seance ADD date DATE NOT NULL COMMENT \'(DC2Type:date_immutable)\', ADD heure_debut TIME NOT NULL COMMENT \'(DC2Type:time_immutable)\', DROP debut');
    }
}
