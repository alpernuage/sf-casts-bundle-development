<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251017124031 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add Translation entity';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE translation (
          id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
          object_type VARCHAR(255) NOT NULL,
          object_id VARCHAR(255) NOT NULL,
          locale VARCHAR(255) NOT NULL,
          field VARCHAR(255) NOT NULL,
          value CLOB NOT NULL
        )');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE translation');
    }
}
