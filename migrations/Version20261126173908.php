<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261126173908 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('DELETE FROM parents_day_teacher_room');
        $this->addSql('ALTER TABLE parents_day_teacher_room DROP FOREIGN KEY `FK_EF21033054177093`');
        $this->addSql('DROP INDEX IDX_EF21033054177093 ON parents_day_teacher_room');
        $this->addSql('ALTER TABLE parents_day_teacher_room ADD room_name VARCHAR(255) NOT NULL, DROP room_id');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DELETE FROM parents_day_teacher_room');
        $this->addSql('ALTER TABLE parents_day_teacher_room ADD room_id INT UNSIGNED NOT NULL, DROP room_name');
        $this->addSql('ALTER TABLE parents_day_teacher_room ADD CONSTRAINT `FK_EF21033054177093` FOREIGN KEY (room_id) REFERENCES room (id) ON DELETE CASCADE');
        $this->addSql('CREATE INDEX IDX_EF21033054177093 ON parents_day_teacher_room (room_id)');
    }

    public function isTransactional(): bool
    {
        return false;
    }
}
