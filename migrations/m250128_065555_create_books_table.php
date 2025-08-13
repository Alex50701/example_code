<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%books}}`.
 */
class m250128_065555_create_books_table extends Migration
{

    public function safeUp(): void
    {
        $this->createTable('{{%books}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'create_year' => $this->integer(10)->unsigned()->notNull(),
            'description' => $this->text()->notNull(),
            'isbn' => $this->string()->notNull(),
            'main_photo' => $this->string()->notNull(),

            'created_at' => $this->timestamp()->null(),
            'updated_at' => $this->timestamp()->null(),
            'deleted_at' => $this->timestamp()->null(),
            'created_ip' => $this->string(15)->notNull(),
            'updated_ip' => $this->string(15)->notNull(),
            'deleted_ip' => $this->string(15)->notNull(),
            'created_user_id' => $this->integer(10)->null(),
            'updated_user_id' => $this->integer(10)->null(),
            'deleted_user_id' => $this->integer(10)->null(),
        ]);
    }


    public function safeDown(): void
    {
        $this->dropTable('{{%books}}');
    }
}
