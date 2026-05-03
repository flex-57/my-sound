<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260503094757 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE comment (id INT AUTO_INCREMENT NOT NULL, content LONGTEXT NOT NULL, created_at DATETIME NOT NULL, author_id INT NOT NULL, sound_id INT NOT NULL, INDEX IDX_9474526CF675F31B (author_id), INDEX IDX_9474526C6AAA5C3E (sound_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE contact (id INT AUTO_INCREMENT NOT NULL, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, subject VARCHAR(255) NOT NULL, content LONGTEXT NOT NULL, created_at DATETIME NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE favoris (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, sound_id INT NOT NULL, INDEX IDX_8933C432A76ED395 (user_id), INDEX IDX_8933C4326AAA5C3E (sound_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE performed (id INT AUTO_INCREMENT NOT NULL, ip VARCHAR(45) NOT NULL, created_at DATETIME NOT NULL, sound_id INT NOT NULL, INDEX IDX_E3F5BEBA6AAA5C3E (sound_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE sound (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, slug VARCHAR(255) NOT NULL, extension VARCHAR(10) NOT NULL, filename VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, played INT DEFAULT 0 NOT NULL, author_id INT NOT NULL, UNIQUE INDEX UNIQ_F88EC3842B36786B (title), UNIQUE INDEX UNIQ_F88EC384989D9B62 (slug), INDEX IDX_F88EC384F675F31B (author_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE sound_dislike (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, sound_id INT NOT NULL, INDEX IDX_FC096DD5A76ED395 (user_id), INDEX IDX_FC096DD56AAA5C3E (sound_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE sound_like (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, sound_id INT NOT NULL, INDEX IDX_E6163A2DA76ED395 (user_id), INDEX IDX_E6163A2D6AAA5C3E (sound_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, pseudo VARCHAR(50) NOT NULL, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, slug VARCHAR(100) NOT NULL, avatar VARCHAR(255) DEFAULT NULL, introduction LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_8D93D64986CC499D (pseudo), UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), UNIQUE INDEX UNIQ_8D93D649989D9B62 (slug), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE comment ADD CONSTRAINT FK_9474526CF675F31B FOREIGN KEY (author_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE comment ADD CONSTRAINT FK_9474526C6AAA5C3E FOREIGN KEY (sound_id) REFERENCES sound (id)');
        $this->addSql('ALTER TABLE favoris ADD CONSTRAINT FK_8933C432A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE favoris ADD CONSTRAINT FK_8933C4326AAA5C3E FOREIGN KEY (sound_id) REFERENCES sound (id)');
        $this->addSql('ALTER TABLE performed ADD CONSTRAINT FK_E3F5BEBA6AAA5C3E FOREIGN KEY (sound_id) REFERENCES sound (id)');
        $this->addSql('ALTER TABLE sound ADD CONSTRAINT FK_F88EC384F675F31B FOREIGN KEY (author_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE sound_dislike ADD CONSTRAINT FK_FC096DD5A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE sound_dislike ADD CONSTRAINT FK_FC096DD56AAA5C3E FOREIGN KEY (sound_id) REFERENCES sound (id)');
        $this->addSql('ALTER TABLE sound_like ADD CONSTRAINT FK_E6163A2DA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE sound_like ADD CONSTRAINT FK_E6163A2D6AAA5C3E FOREIGN KEY (sound_id) REFERENCES sound (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE comment DROP FOREIGN KEY FK_9474526CF675F31B');
        $this->addSql('ALTER TABLE comment DROP FOREIGN KEY FK_9474526C6AAA5C3E');
        $this->addSql('ALTER TABLE favoris DROP FOREIGN KEY FK_8933C432A76ED395');
        $this->addSql('ALTER TABLE favoris DROP FOREIGN KEY FK_8933C4326AAA5C3E');
        $this->addSql('ALTER TABLE performed DROP FOREIGN KEY FK_E3F5BEBA6AAA5C3E');
        $this->addSql('ALTER TABLE sound DROP FOREIGN KEY FK_F88EC384F675F31B');
        $this->addSql('ALTER TABLE sound_dislike DROP FOREIGN KEY FK_FC096DD5A76ED395');
        $this->addSql('ALTER TABLE sound_dislike DROP FOREIGN KEY FK_FC096DD56AAA5C3E');
        $this->addSql('ALTER TABLE sound_like DROP FOREIGN KEY FK_E6163A2DA76ED395');
        $this->addSql('ALTER TABLE sound_like DROP FOREIGN KEY FK_E6163A2D6AAA5C3E');
        $this->addSql('DROP TABLE comment');
        $this->addSql('DROP TABLE contact');
        $this->addSql('DROP TABLE favoris');
        $this->addSql('DROP TABLE performed');
        $this->addSql('DROP TABLE sound');
        $this->addSql('DROP TABLE sound_dislike');
        $this->addSql('DROP TABLE sound_like');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
