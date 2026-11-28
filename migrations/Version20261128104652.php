<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261128104652 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE student_absence_type ADD badge LONGTEXT DEFAULT NULL, CHANGE uuid uuid CHAR(36) NOT NULL, CHANGE additional_recipients additional_recipients JSON NOT NULL, CHANGE details details LONGTEXT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('UPDATE student_absence_type SET details = SUBSTRING(details, 0, 254)');
        $this->addSql('ALTER TABLE student_absence_type DROP badge, CHANGE details details VARCHAR(255) DEFAULT NULL, CHANGE additional_recipients additional_recipients JSON NOT NULL COMMENT \'(DC2Type:json)\', CHANGE uuid uuid CHAR(36) NOT NULL COMMENT \'(DC2Type:uuid)\'');
    }

    public function isTransactional(): bool
    {
        return false;
    }
}
