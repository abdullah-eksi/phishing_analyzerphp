# URL Phishing Analizi Uygulaması

Bu proje, URL'lerin phishing (kimlik avı) saldırısı içerip içermediğini analiz eden bir web uygulamasıdır. Makine öğrenmesi algoritmaları ve çeşitli güvenlik kontrolleri kullanarak URL'leri gerçek zamanlı olarak tarar ve güvenilirlik skorları verir.

## 🚀 Özellikler

### Temel Analiz Özellikleri
- **URL Yapısı Analizi**: URL uzunluğu, özel karakter sayısı, entropi hesaplaması
- **Domain Analizi**: Alan adı yaşı, WHOIS bilgileri, DNS kayıtları
- **SSL/TLS Sertifika Kontrolü**: Sertifika geçerliliği, veren kurum, süre kontrolü
- **HTTP Başlık Analizi**: Sunucu yanıtları ve güvenlik başlıkları
- **Yönlendirme Takibi**: Çoklu yönlendirmelerin analizi

### Güvenlik Göstergeleri
- **Marka Benzerliği**: Bilinen markalarla benzerlik tespiti
- **Yazım Hataları**: Yaygın phishing tekniklerindeki yazım hataları
- **Şüpheli Karakterler**: 0=o, 1=l/i gibi karakter değişimleri
- **Homograf Saldırıları**: Unicode karakterlerle yapılan saldırılar
- **IP Adresi Kullanımı**: Doğrudan IP adresi kullanımı

### Tehdit Zekası
- **VirusTotal Entegrasyonu**: Çoklu antivirüs motoru taraması
- **Güven Skoru**: 0-100 arası güvenilirlik puanı
- **Karar Verme**: Temiz, Şüpheli, Tehlikeli sınıflandırması

## 📋 Gereksinimler

- PHP 8.0 veya üzeri
- cURL uzantısı
- OpenSSL uzantısı
- İnternet bağlantısı (harici API'ler için)

## 🛠️ Kurulum

### 1. Projeyi İndirin


### 2. Web Sunucusu Kurulumu
Proje herhangi bir PHP destekli web sunucusunda çalışabilir:

### 3. VirusTotal API Anahtarı (İsteğe Bağlı)
VirusTotal entegrasyonu için API anahtarı gereklidir:

1. [VirusTotal](https://www.virustotal.com/) hesabınıza giriş yapın
2. API anahtarı alın
3. `.env` dosyası oluşturun:
```env
VIRUS_TOTAL_API_KEY=your_api_key_here
```

## 📖 Kullanım

### Web Arayüzü
1. Ana sayfaya gidin
2. Analiz edilecek URL'yi girin
3. "Analiz Et" butonuna tıklayın
4. Sonuçları görüntüleyin

### Güven Skoru Açıklaması
- **0-44**: Tehlikeli - Yüksek risk
- **45-59**: Şüpheli - Orta risk
- **60-79**: Dikkat - Düşük risk, dikkat edilmesi önerilir
- **80-100**: Güvenli - Düşük risk

### Analiz Sonuçları
- **Güven Oranı**: 0-100 arası puan
- **Karar**: Temiz, Şüpheli, Dikkat, Phishing
- **Nedenler**: Şüpheli özelliklerin listesi
- **Teknik Detaylar**: Domain yaşı, SSL durumu, DNS kayıtları

## 🔧 Yapılandırma

### Temel Ayarlar
`models/PhishingModel.php` dosyasındaki `$secenekler` dizisinde ayarlar bulunur:

```php
'secenekler' => [
    'maks_yonlendirme' => 5,           // Maksimum yönlendirme sayısı
    'zaman_asimi' => 15,               // Timeout süresi (saniye)
    'supheli_esik' => 30,              // Şüpheli eşik puanı
    'phishing_esik' => 70,             // Phishing eşik puanı
    'onbellek_ttl' => 3600,            // Önbellek süresi (saniye)
]
```

### Ağırıklar
Farklı özelliklerin puan hesaplamasındaki ağırlıkları:

```php
'agirliklar' => [
    'alan_yasi' => -0.1,               // Alan yaşı etkisi
    'ip_adresi' => 25,                 // IP adresi kullanımı
    'marka_benzerligi' => 18,          // Marka benzerliği
    'yazim_hatasi' => 18,              // Yazım hatası puanı
    // ... diğer ağırlıklar
]
```



### Temel Kullanım
```php
require 'models/PhishingModel.php';

$model = new PhishingModel();
$result = $model->analizEt('https://example.com');

echo "Güven: " . $result['guven'] . "%\n";
echo "Karar: " . $result['karar'] . "\n";
```

### Sonuç Dizisi
```php
[
    'puan' => 45.2,                    // Hesaplanan puan
    'karar' => 'supheli',              // Karar: temiz/supheli/dikkat/phishing
    'guven' => 35,                     // Güven yüzdesi
    'nedenler' => [...],               // Şüpheli nedenler listesi
    'ozellikler' => [...],             // Detaylı özellikler
    'tehdit_zekasi' => [...],          // VirusTotal sonuçları
    'yonlendirme_zinciri' => [...],    // Yönlendirme geçmişi
    'url' => 'https://example.com',    // Analiz edilen URL
    'analiz_zamani' => 0.234           // Analiz süresi (saniye)
]
```

## 🔒 Güvenlik

### Veri Gizliliği
- URL'ler sadece analiz için kullanılır
- Kişisel veriler saklanmaz
- Önbellekleme yerel olarak yapılır

### Performans Optimizasyonu
- DNS sonuçları önbelleklenir
- Timeout koruması

## 🐛 Sorun Giderme

### Yaygın Hatalar

#### "DNS sorgusu başarısız"
- Domain mevcut olmayabilir
- DNS sunucusu yanıt vermiyor
- Güvenlik duvarı engelliyor

#### "HTTP bağlantısı kurulamadı"
- Site erişilemez durumda
- Güvenlik duvarı engelliyor
- SSL/TLS sorunları



## 📄 Lisans

Bu proje MIT lisansı altında lisanslanmıştır. Detaylar için `LICENSE` dosyasına bakın.

## 🙏 Teşekkürler

- [VirusTotal](https://www.virustotal.com/) - Tehdit zekası
- [Tailwind CSS](https://tailwindcss.com/) - UI framework
- [Font Awesome](https://fontawesome.com/) - İkonlar

