<?php
//localhost bilgileri burada
class Veritabani {
    // Veritabanı bilgilerini buraya giriyoruz
    private $sunucu = "localhost";
    private $kullanici = "root";
    private $sifre = "";
    private $dbIsmi = "deneme_db";
    public $baglanti;

    public function __construct() {
        try {
            // Hata yakalama (Try-Catch yapısı)
            $this->baglanti = new mysqli($this->sunucu, $this->kullanici, $this->sifre, $this->dbIsmi);

            // Bağlantı hatası var mı kontrol ediyoruz
            if ($this->baglanti->connect_error) {
                throw new Exception("Bağlantı Hatası: " . $this->baglanti->connect_error);
            }
            
            // Türkçe karakter sorunu olmasın diye ayar
            $this->baglanti->set_charset("utf8");
            
        } catch (Exception $e) {
            // Hata olursa ekrana basıyoruz ve sistemi durduruyoruz
            die("Sistem hatası: " . $e->getMessage());
        }
    }
}

// Nesne oluşturma 
$dbNesnesi = new Veritabani();
// Diğer sayfaların (index.php, kaydet.php) tanıması için değişkeni dışarı aktarıyoruz
$baglanti = $dbNesnesi->baglanti;
?>