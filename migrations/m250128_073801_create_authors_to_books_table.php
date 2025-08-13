<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%authors_to_books}}`.
 */
class m250128_073801_create_authors_to_books_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%authors_to_books}}', [
            'book_id' => $this->integer(10)->unsigned()->notNull(),
            'author_id' => $this->integer(10)->unsigned()->notNull(),
        ]);
        
        $this->createIndex('idx_authors_to_books_book_id', '{{%authors_to_books}}', ['book_id', 'author_id'], true);
    }


    public function safeDown(): void
    {
        $this->dropTable('{{%authors_to_books}}');
    }
}
