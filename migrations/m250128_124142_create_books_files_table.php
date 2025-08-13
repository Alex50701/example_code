<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%books_files}}`.
 */
class m250128_124142_create_books_files_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%books_files}}', [
            'id' => $this->primaryKey(),
            'book_id' => $this->integer(10)->unsigned()->notNull(),
            'file_path' => $this->string()->notNull(),
            'file_name' => $this->string()->notNull(),
            'file_extension' => $this->string()->notNull(),
            'file_size' => $this->integer(10)->unsigned()->notNull(),
            'deleted_at' => $this->timestamp()->null(),
        ]);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%books_files}}');
    }
}
