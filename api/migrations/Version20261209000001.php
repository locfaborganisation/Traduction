<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Schema initial : categories, mots et clips audio.
 *
 * La collation est explicite : sensible aux accents (et aux voyelles arabes), insensible a la casse.
 */
final class Version20261209000001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Tables category, word et audio_clip.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE audio_clip (id VARCHAR(36) NOT NULL, word_id VARCHAR(36) NOT NULL, location VARCHAR(255) NOT NULL, voice VARCHAR(40) NOT NULL, source VARCHAR(20) NOT NULL, created_at DATETIME NOT NULL, INDEX idx_audio_clip_word (word_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_as_ci');
        $this->addSql('CREATE TABLE category (code VARCHAR(40) NOT NULL, label VARCHAR(100) NOT NULL, PRIMARY KEY (code)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_as_ci');
        $this->addSql('CREATE TABLE word (id VARCHAR(36) NOT NULL, category_code VARCHAR(40) NOT NULL, french VARCHAR(255) NOT NULL, phonetic VARCHAR(255) NOT NULL, arabic VARCHAR(255) NOT NULL, INDEX idx_word_category (category_code), UNIQUE INDEX uniq_word_category_french_arabic (category_code, french, arabic), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_as_ci');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE audio_clip');
        $this->addSql('DROP TABLE category');
        $this->addSql('DROP TABLE word');
    }
}
