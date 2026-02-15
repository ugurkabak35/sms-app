<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use yii\db\Expression;

class MobileController extends Controller
{
    /**
     * Populate logs_sms tablosuna rastgele test verisi ekler.
     */
    public function actionPopulateRandomData($count = 1000)
    {
        $db = Yii::$app->db;

        echo "Tablo boşaltılıyor...\n";
        $db->createCommand()->truncateTable('logs_sms')->execute();

        echo "$count satır ekleniyor...\n";

        $batchSize = 500; // memory limit için batch insert
        $rows = [];

        for ($i = 0; $i < $count; $i++) {
            $rows[] = [
                'parent_table' => 'cart_order',
                'parent_id' => rand(1, 1000),
                'phone' => '555' . str_pad(rand(1000000, 9999999), 7, '0', STR_PAD_LEFT),
                'message' => 'Test message ' . $i,
                'priority' => rand(0, 2),
                'device_id' => 'device_' . rand(1, 100),
                'cost' => rand(1, 10) / 10,
                'sent' => 0,
                'delivered' => 0,
                'provider' => 'inhousesms',
                'status' => 0,
                'send_after' => gmdate('Y-m-d H:i:s', time() - rand(0, 3600)), // geçmiş zaman
                'time_zone' => 'Europe/Istanbul',
                'created_at' => new Expression('UTC_TIMESTAMP()'),
                'updated_at' => new Expression('UTC_TIMESTAMP()'),
            ];

            if (count($rows) >= $batchSize) {
                Yii::$app->db->createCommand()->batchInsert(
                    'logs_sms',
                    array_keys($rows[0]),
                    $rows
                )->execute();
                $rows = [];
            }
        }

        // Kalan batch
        if (!empty($rows)) {
            Yii::$app->db->createCommand()->batchInsert(
                'logs_sms',
                array_keys($rows[0]),
                $rows
            )->execute();
        }

        echo "$count satır eklendi.\n";
    }

    /**
     * Gönderilmeye hazır mesajları alır ve statülerini günceller.
     */

    public function actionGetMessagesToSend()
    {
        $now = new \DateTime('now', new \DateTimeZone('Australia/Melbourne'));

        // 5 mesajı çekiyoruz
        $messages = (new \yii\db\Query())
            ->from('logs_sms')
            ->where(['status' => 0, 'provider' => 'inhousesms'])
            ->andWhere(['<=', 'send_after', $now->format('Y-m-d H:i:s')])
            ->limit(5)
            ->orderBy(['id' => SORT_ASC])
            ->all();

        foreach ($messages as $message) {
            // Local time check
            $tz = new \DateTimeZone($message['time_zone'] ?: 'Australia/Melbourne');
            $localTime = new \DateTime('now', $tz);
            $hour = (int) $localTime->format('H');

            if ($hour >= 9 && $hour <= 23) {
                // Mesaj gönderiliyor gibi işaretle
                \Yii::$app->db->createCommand()
                    ->update('logs_sms', [
                        'status' => 1,
                        'sent' => 1,
                        'sent_at' => $now->format('Y-m-d H:i:s'),
                    ], ['id' => $message['id']])
                    ->execute();

                // Mesajı ekrana bas
                echo "Sending message to {$message['phone']}: {$message['message']}\n";
            }
        }
    }
}
