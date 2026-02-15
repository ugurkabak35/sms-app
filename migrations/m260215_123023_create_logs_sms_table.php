<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%logs_sms}}`.
 */
class m240522_000000_create_logs_sms_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%logs_sms}}', [
            'id' => $this->primaryKey()->unsigned(),
            'parent_table' => "ENUM('cart_order','reservation','marketing_campaign') DEFAULT NULL",
            'parent_id' => $this->integer()->unsigned()->defaultValue(null),
            'phone' => $this->string(100)->notNull(),
            'message' => $this->getDb()->getSchema()->createColumnSchemaBuilder('mediumtext')->notNull(),
            'priority' => $this->tinyInteger()->defaultValue(0),
            'device_id' => $this->string(255)->defaultValue(null),
            'cost' => $this->float()->notNull()->defaultValue(0),
            'sent' => $this->tinyInteger()->unsigned()->defaultValue(0),
            'delivered' => $this->tinyInteger()->unsigned()->defaultValue(0),
            'error' => $this->text(),
            'provider' => "ENUM('inhousesms','wholesalesms','prowebsms','onverify','inhousesms-nz','inhousesms-my','inhousesms-au','inhousesms-au-marketing','inhousesms-nz-marketing') NOT NULL",
            'status' => $this->tinyInteger()->notNull()->defaultValue(0),
            'fetched_at' => $this->timestamp()->null()->defaultValue(null),
            'sent_at' => $this->timestamp()->null()->defaultValue(null),
            'delivered_at' => $this->timestamp()->null()->defaultValue(null),
            'created_at' => $this->timestamp()->null()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->null()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            'send_after' => $this->timestamp()->null()->defaultValue(null),
            'time_zone' => $this->string(55)->defaultValue(null),
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci');

        // Adım 6'da konuştuğumuz performans indeksi
        $this->createIndex(
            'IDX_status_provider_sendafter',
            '{{%logs_sms}}',
            ['status', 'provider', 'send_after']
        );
        
        // AUTO_INCREMENT başlangıç değerini set etmek isterseniz (Opsiyonel)
        $this->execute("ALTER TABLE {{%logs_sms}} AUTO_INCREMENT = 4448314;");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%logs_sms}}');
    }
}