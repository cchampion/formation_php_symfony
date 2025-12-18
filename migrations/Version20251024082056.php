<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251024082056 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('INSERT INTO admin (username, roles, password , first_name , last_name) VALUES (\'admin\', \'["ROLE_ADMIN"]\', \'$2y$13$VH4o/e83uIXBgvw1IFTfheqzZsBjOYBrRYGN9ShLPbOLtePaRdxXO\', \'Christophe\', \'CHAMPION\')');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs

    }
}
