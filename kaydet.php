<?php
include 'baglan.php';
//bu paylaştığın kod aslında senin iletişim formunun arkasındaki "Karar Merkezi". Formdan gelen veriyi alıyor ve senin seçimine göre ya veritabanına yeni bir kayıt ekliyor ya da en son eklenen kaydı siliyor.
// Form gönderildi mi kontrol et
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Hangi butona basıldığını alıyoruz (kaydet mi? sil mi?)
    $islem_turu = isset($_POST['islem']) ? $_POST['islem'] : '';

    // ---  KAYDETME İŞLEMİ ---
    if ($islem_turu == 'kaydet') {
        $gelen_ad = $_POST['ad_soyad'];
        $gelen_mesaj = $_POST['mesaj_icerik'];

        $ekle = "INSERT INTO iletisim (ad_soyad, mesaj) VALUES ('$gelen_ad', '$gelen_mesaj')";

        if ($baglanti->query($ekle) === TRUE) {
            echo "<script>
                alert('Mesajınız başarıyla kaydedildi!');
                window.location.href = 'index.php';
            </script>";
        } else {
            echo "Hata: " . $baglanti->error;
        }
    }

    // ---  SİLME İŞLEMİ (Son Kaydı Sil) ---
    elseif ($islem_turu == 'sil') {
        
        $sil = "DELETE FROM iletisim ORDER BY id DESC LIMIT 1";

        if ($baglanti->query($sil) === TRUE) {
           
            if ($baglanti->affected_rows > 0) {
                echo "<script>
                    alert('En son gönderilen mesaj veritabanından silindi!');
                    window.location.href = 'index.php';
                </script>";
            } else {
                echo "<script>
                    alert('Silinecek kayıt bulunamadı! Tablo zaten boş.');
                    window.location.href = 'index.php';
                </script>";
            }
        } else {
            echo "Silme hatası: " . $baglanti->error;
        }
    }
}
?>