<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%users_subscriptions}}`.
 */
class m250129_040920_create_users_subscriptions_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%users_subscriptions}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer(10)->unsigned()->notNull(),
            'author_id' => $this->integer(10)->unsigned()->notNull(),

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
        $this->dropTable('{{%users_subscriptions}}');
    }
}
