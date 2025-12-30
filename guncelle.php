<?php
include 'baglan.php';
//veritabanındaki mevcut bir bilgiyi değiştirmene (güncellemene) yarayan sayfadır. Yani "İletişim" formundan gelen bir mesajda hata varsa veya ismini düzeltmek istiyorsan bu kod devreye girer.
if ($_POST) {
    $id = $_POST['id'];
    $ad = $_POST['ad_soyad'];
    $mesaj = $_POST['mesaj'];
    
    //  Güncelleme İşlemi
    $guncelle = "UPDATE iletisim SET ad_soyad='$ad', mesaj='$mesaj' WHERE id=$id";
    if ($baglanti->query($guncelle) === TRUE) {
        echo "<script>alert('Güncellendi!'); window.location.href='yonetim.php';</script>";//sayfa üstündeki mesaj
    }
}

$id = $_GET['id'];
$veri = $baglanti->query("SELECT * FROM iletisim WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<body style="padding:50px;">
    <h2>Kayıt Güncelle</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $veri['id']; ?>">
        Ad Soyad: <input type="text" name="ad_soyad" value="<?php echo $veri['ad_soyad']; ?>"><br><br>
        Mesaj: <textarea name="mesaj"><?php echo $veri['mesaj']; ?></textarea><br><br>
        <button type="submit">Güncelle</button>
    </form>
</body>
</html>