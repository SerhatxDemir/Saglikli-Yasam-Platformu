<?php
include 'baglan.php';
//bu sayfa projenin "Yönetici Paneli" (Admin Panel). Veritabanındaki tüm mesajları bir arada gördüğün, hatalı olanları düzelttiğin veya gereksizleri sildiğin yer burası.
// Silme İşlemi
if (isset($_GET['sil'])) {
    $id = $_GET['sil'];
    $sil = "DELETE FROM iletisim WHERE id=$id"; 
    $baglanti->query($sil);
    header("Location: yonetim.php");
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yönetim Paneli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"> 
    
</head>
<body class="p-5">

    <h1>Yönetim Paneli (CRUD İşlemleri)</h1>
    <a href="index.php" class="btn btn-secondary mb-3">Ana Sayfaya Dön</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Ad Soyad</th>
                <th>Mesaj</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
            <?php
            
            $sec = "SELECT * FROM iletisim";
            $sonuc = $baglanti->query($sec);

            if ($sonuc->num_rows > 0) {
                while($cek = $sonuc->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $cek['ad_soyad'] . "</td>";
                    echo "<td>" . $cek['mesaj'] . "</td>";
                    
                    echo "<td>
                            <a href='yonetim.php?sil=".$cek['id']."' class='btn btn-danger btn-sm'>Sil</a>
                            <a href='guncelle.php?id=".$cek['id']."' class='btn btn-warning btn-sm'>Güncelle</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>Hiç mesaj yok.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>