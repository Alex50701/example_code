<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%authors}}`.
 */
class m250128_070201_create_authors_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%authors}}', [
            'id' => $this->primaryKey(),
            'family' => $this->string()->notNull(),
            'first_name' => $this->string()->notNull(),
            'second_name' => $this->string()->notNull(),

            'created_at' => $this->timestamp()->null(),
            'updated_at' => $this->timestamp()->null(),
            'deleted_at' => $this->timestamp()->null(),
            'created_ip' => $this->string(15)->null(),
            'updated_ip' => $this->string(15)->null(),
            'deleted_ip' => $this->string(15)->null(),
            'created_user_id' => $this->integer(10)->null(),
            'updated_user_id' => $this->integer(10)->null(),
            'deleted_user_id' => $this->integer(10)->null(),
        ]);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%authors}}');
    }
}
