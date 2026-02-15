# SMS Gönderme Sistemi - Teknik Case Study

Bu uygulama, yüksek veri hacmi altında (1.000.000+ satır) zaman dilimi (timezone) duyarlı SMS gönderim mantığını simüle eden bir Yii2 Console uygulamasıdır. Uygulamanın temel amacı, doğru mesajın doğru yerel saat diliminde (09:00 - 23:00) ve en yüksek performansla gönderilmesini sağlamaktır.

## 🚀 Özellikler

- **Yüksek Performanslı Veri Üretimi:** 1.050.000 satır veri, sistem kaynaklarını korumak adına `batchInsert` yöntemiyle 10.000'lik paketler halinde saniyeler içinde oluşturulur.
- **Timezone (Zaman Dilimi) Yönetimi:** Her kaydın `time_zone` alanına göre yerel saati dinamik olarak hesaplanır ve sadece yerel saatle **09:00 - 23:00** arasına denk gelen kayıtlar işleme alınır.
- **Veritabanı Optimizasyonu:** Milyonluk veride "Full Table Scan"i önlemek için optimize edilmiş kompozit indeksleme yapısı kullanılmıştır.

## 🛠 Kurulum ve Gereksinimler

- **PHP:** 8.1+
- **MySQL:** 8.0+
- **Framework:** Yii2 (Console Application)
- **Zaman Dilimi Yapılandırması:** `Australia/Melbourne` (PHP ve MySQL tarafında set edilmiştir).

### Veritabanı Kurulumu

1. Veritabanı bağlantı ayarlarınızı `config/db.php` (veya `config/console.php`) dosyasından güncelleyin.
2. Migration dosyasını çalıştırarak tabloyu ve indeksleri oluşturun:
   ```bash
   php yii migrate