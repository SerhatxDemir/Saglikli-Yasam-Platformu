<?php

include 'baglan.php';

$sorgu = "SELECT COUNT(*) as toplam FROM iletisim";
$sonuc = $baglanti->query($sorgu);


$veri = $sonuc->fetch_assoc();
$toplamMesaj = $veri['toplam'];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sağlıklı Yaşam Platformu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Sağlıklı Yaşam</h1>
    </header>

    <div class="container">
        <aside class="sidebar-left" id="sidebar-left">
            <h3>Menü</h3>
            <ul>
                <li><a href="#" onclick="showSection('home', this)" class="active">Ana Sayfa</a></li>
                <li><a href="#" onclick="showSection('platform-hakkinda', this)">Hakkımızda</a></li>
                <li><a href="#" onclick="showSection('breathing', this)">Nefes Egzersizi</a></li>
                <li><a href="#" onclick="showSection('about', this)">Sağlık Pusulası Tablosu</a></li>
                <li><a href="#" onclick="showSection('sleep-analysis', this)">💤 Uyku Analizi</a></li>
                <li><a href="#" onclick="showSection('vke-page', this)">VKE Hesaplama</a></li>
                 <li><a href="#" onclick="showSection('contact', this)">İletişim</a></li>
            </ul>
        </aside>

        <main class="main-content">



        <div id="sleep-analysis" class="page-section">
    <h2>Uyku Analizi</h2>
    <p>Kaggle Sleep Health veri setimizdeki 400+ kayıt ile profilinizi karşılaştırıp size özel analiz yapalım.</p>

    <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-top: 20px;">
        <div style="flex: 1; min-width: 300px; background: #fff; padding: 25px; border-radius: 15px; border: 1px solid #ddd; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
            <form id="uykuFormu" onsubmit="return false;">


                
                <div style="margin-bottom: 15px;">
                    <label style="font-weight: bold;">Günde kaç saat uyuyorsun?</label>
                    <input type="number" id="inp-uyku" step="0.5" placeholder="Örn: 7.5" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; margin-top: 5px;" required>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="font-weight: bold;">Günlük Stres Seviyen (1-10):</label>
                    <input type="range" id="inp-stres" min="1" max="10" value="5" oninput="document.getElementById('stres-val').innerText = this.value" style="width: 100%;">
                    <div style="text-align: right; font-weight: bold; color: #555;">Seviye: <span id="stres-val">5</span></div>
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="font-weight: bold;">Günlük Hareket (Dakika):</label>
                    <input type="number" id="inp-hareket" placeholder="Örn: 45" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; margin-top: 5px;" required>
                </div>

                <button type="button" id="btn-analiz-baslat" class="game-btn" style="width: 100%; padding: 15px; font-size: 16px;"onclick ="analizEt()">🔍 ANALİZ ET</button>
            </form>
        </div>

        <div id="analiz-sonuc-alani" style="flex: 1; min-width: 300px; display: none;">
            <div id="analiz-kart" style="padding: 25px; border-radius: 15px; color: white; text-align: center; transition: all 0.5s;">
                <h3 style="margin:0;">Tahmini Uyku Kaliten</h3>
                <div id="sonuc-puan" style="font-size: 4em; font-weight: 800; margin: 10px 0;">0/10</div>
                <h4 id="sonuc-durum" style="letter-spacing: 2px; text-transform: uppercase;">--</h4>
                <p id="analiz-detay" style="font-size: 0.9em; opacity: 0.9; margin-top: 10px;"></p>
            </div>
            
            <div style="background: #f8f9fa; border-left: 5px solid #333; padding: 15px; margin-top: 15px; border-radius: 5px;">
                <h4 style="color: #2c3e50;">💡 Size Özel Tavsiye:</h4>
                <p id="sonuc-tavsiye" style="color: #555; font-style: italic;">Analiz bekleniyor...</p>
            </div>
        </div>
    </div>
</div>




<div id="vke-page" class="page-section">
    <h2>Vücut Kitle İndeksi (VKE) Hesaplama</h2>
    <p>Sağlıklı bir yaşam için kilonuzun boyunuza oranını hemen öğrenin.</p>
    
    <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-top: 20px;">
        <div style="flex: 1; min-width: 300px; background: #fdfdfd; padding: 25px; border-radius: 15px; border: 1px solid #eee; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
            <div style="margin-bottom: 15px;">
                <label style="display:block; font-weight: bold; margin-bottom: 8px;">Boyunuz (cm):</label>
                <input type="number" id="vke-boy-input" placeholder="Örn: 175" style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 16px;">
            </div>
            
            <div style="margin-bottom: 25px;">
                <label style="display:block; font-weight: bold; margin-bottom: 8px;">Kilonuz (kg):</label>
                <input type="number" id="vke-kilo-input" placeholder="Örn: 70" style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 16px;">
            </div>
            
            <button type="button" id="vke-hesapla-butonu" class="game-btn" style="width: 100%; padding: 15px; font-size: 18px; font-weight: bold;">HESAPLA</button>
        </div>



        <div id="vke-detay-alani" style="flex: 1.5; min-width: 300px; display: none;">
            <div id="vke-skor-kart" style="padding: 20px; border-radius: 12px; text-align: center; color: white; margin-bottom: 20px;">
                <h3 style="margin: 0; opacity: 0.9;">VKE Skorunuz</h3>
                <div id="vke-skor-rakam" style="font-size: 3em; font-weight: 800; margin: 10px 0;">0</div>
                <h4 id="vke-durum-metni" style="margin: 0; letter-spacing: 1px;">NORMAL</h4>
            </div>

            <div id="vke-tavsiye-metni" class="card" style="border-left: 10px solid #ccc; background: white;">
                </div>
        </div>
    </div>
</div>



            <div id="home" class="page-section active">
                <h2>Hoş Geldiniz</h2>
                <p>Sağlıklı bir yaşam için temel bilgiler ve ipuçları.</p>

                <div class="slider-container">
                    <div class="slider-track">
                        <img src="DengeliBeslenme.jpeg" alt="Dengeli Beslenme">
                        <img src="YetersizSuTüketiimi.jpeg" alt="Yetersiz Su Tüketimi Belirtileri">
                        <img src="DüzenliUyku.jpeg" alt="Düzenli Uyku">
                        <img src="YetersizHareket.jpeg" alt="Yetersiz Postür ve Hareket">
                        <img src="DengeliBeslenme.jpeg" alt="Dengeli Beslenme">
                        <img src="YetersizSuTüketiimi.jpeg" alt="Yetersiz Su Tüketimi Belirtileri">
                        <img src="DüzenliUyku.jpeg" alt="Düzenli Uyku">
                        <img src="YetersizHareket.jpeg" alt="Yetersiz Postür ve Hareket">
                    </div>
                </div>

                <div class="info-cards-container">
                    <div class="card">
                        <div class="card-header">🛌Düzenli Uyku</div>
                        <div class="card-body">
                            Yetişkin bir birey için günde 7-8 saat kaliteli uyku, hem zihinsel hem de fiziksel yenilenme için kritik öneme sahiptir.
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">🥗Dengeli Beslenme</div>
                        <div class="card-body">
                            Protein, karbonhidrat ve sağlıklı yağların dengeli tüketimi, bağışıklık sisteminizi güçlendirir ve enerji seviyenizi korur.
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">🥛Su Tüketimi</div>
                        <div class="card-body">
                            Vücudun nem dengesini korumak için günde en az 2-2.5 litre su içmek, toksinlerin atılmasına yardımcı olur.
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">👟Hareket Edin</div>
                        <div class="card-body">
                            Günde sadece 30 dakika tempolu yürüyüş yapmak bile kalp sağlığını korur ve stresi azaltır.
                        </div>
                    </div>

                      <div class="card">
                        <div class="card-header">🧂❌🍬Tuz ve Şekeri Azaltın</div>
                        <div class="card-body">
                            DSÖ’ye göre Filipinliler önerilen sodyum miktarının iki katını tüketiyor ve bu da onları yüksek tansiyon riskine sokuyor. Tuz alımınızı günde 5 grama düşürün.
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">🛢️Zararlı Yağlardan Uzak Durun</div>
                        <div class="card-body">
                           Tükettiğiniz yağlar, toplam enerji alımınızın yüzde 30'undan az olmalıdır. Bu, sağlıksız kilo alımını ve hastalıkları önler.
                        </div>
                    </div>
                </div>
            </div>

            <div id="platform-hakkinda" class="page-section">
                <h2> ⚕️Sağlıklı Yaşam Platformu: İyi Oluş Yolculuğunuzun Pusulası</h2>

                <p style="font-size: 1.1em; line-height: 1.6; margin-bottom: 20px;">
                    Dijitalleşen dünyada, <strong>sağlıklı yaşam ve iyi oluş (well-being)</strong> artık bir lüks değil, bir zorunluluktur. Bu proje, bireyleri bu zorunluluktan çıkarıp, hayat kalitesini kalıcı olarak artıracak bilinçli bir yaşam tarzı benimsemeye teşvik etmek amacıyla tasarlanmıştır. Amacımız, dağınık haldeki sağlık bilgilerini, pratik uygulamalarla birleştirerek tek bir güvenilir platformda sunmaktır.
                </p>

                <h3 style="color: #1abc9c; border-bottom: 1px solid #eee; padding-bottom: 5px;">Vizyonumuz: Bilinçli ve Dengeli Bir Yaşam</h3>
                <p>
                    Platformumuzun temel felsefesi, sağlıklı yaşamın dört ana direğine dayanır: <strong>Uyku, Beslenme, Fiziksel Aktivite ve Zihinsel İyi Oluş.</strong> Bu dört kritik alanı kapsayan bütüncül bir yaklaşım sunarak, kullanıcılarımızın sadece fiziksel değil, aynı zamanda ruhsal ve zihinsel olarak da en iyi potansiyellerine ulaşmalarını destekliyoruz.
                </p>

                <h3 style="color: #1abc9c; border-bottom: 1px solid #eee; padding-bottom: 5px; margin-top: 20px;">Platformun Sunduğu Temel Özellikler</h3>
                
                <ul style="list-style-type: disc; margin-left: 20px;">
                    <li style="margin-bottom: 10px;"><strong>Sağlık Pusulası Tablosu:</strong> Dört temel direği karşılaştırmalı olarak sunan rehber tablo. <strong>(Veri Odaklı Bilinçlenme)</strong></li>
                    <li style="margin-bottom: 10px;"><strong>İnteraktif Nefes Egzersizi:</strong> Stres yönetimine anında katkı sağlayan rahatlama aracı. <strong>(Pratik Stres Yönetimi)</strong></li>
                    <li style="margin-bottom: 10px;"><strong>Görsel Bilgi Kartları:</strong> Hızlı ve akılda kalıcı temel bilgiler. <strong>(Hızlı Bilgi Erişimi)</strong></li>
                </ul>

                <p style="margin-top: 20px; font-style: italic; color: #555;">
                    Bu proje, bir web tasarım dersi projesi olmanın ötesinde, kullanıcı deneyimini (UX) ve temiz kod yazımını önceliklendirerek sağlık bilgisini erişilebilir kılma misyonunu taşımaktadır.
                </p>

                <div style="background-color: #f8f9fa; border-left: 5px solid #34495e; padding: 15px; margin-top: 25px; border-radius: 4px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
    <h4 style="margin-bottom: 10px; color: #2c3e50; display: flex; align-items: center;">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/63/Wikipedia-logo.png" alt="Wiki Logo" style="width: 24px; margin-right: 10px;">
        Wikipedia'dan Bilgi Köşesi: Sağlıklı Yaşam
    </h4>
    
    <p style="font-size: 0.95em; color: #555; line-height: 1.5; font-style: italic;">
        "Sağlıklı yaşam, bireylerin fiziksel, ruhsal ve sosyal açıdan dengeli bir yaşam sürdürmesini amaçlayan yaşam tarzı uygulamalarını tanımlar. 
        Bu kavram; dengeli beslenme, düzenli egzersiz, yeterli uyku, stres yönetimi ve zararlı alışkanlıklardan uzak durmayı içerir."
    </p>
    
    <div style="margin-top: 10px; text-align: right;">
        <a href="https://tr.wikipedia.org/wiki/Sağlıklı_yaşam" target="_blank" style="color: #3498db; text-decoration: none; font-weight: bold; font-size: 0.9em;">
            Devamını Wikipedia'da Oku &rarr;
        </a>
    </div>
</div>
            </div>
            
            <div id="breathing" class="page-section">
                <h2>Rahatlama ve Nefes Egzersizi</h2>
                <p>Stresi azaltmak için aşağıdaki daireyi takip edin.</p>
                <br>
                
                <div id="breathing-game-container">
                    <div class="circle" id="circle">Başla</div>
                    <div id="instruction-text">Hazır mısın?</div>
                    <div class="game-controls">
                        <button class="game-btn" onclick="startBreathing()">Egzersizi Başlat</button>
                        <button class="game-btn" onclick="stopBreathing()" style="background-color: #e74c3c;">Durdur</button>
                    </div>
                </div>
            </div>

            <div id="about" class="page-section">
                <h2>SAĞLIK PUSULASI TABLOSU</h2>
                
                <h2 style="margin-top: 40px; border-bottom: 2px solid #ccc; padding-bottom: 5px;"><u>Sağlıklı Yaşamın Dört Temel Direği Karşılaştırmalı Rehberi</u></h2>
                <table class="health-guide-table">
                    <thead>
                        <tr>
                            <th><u>Temel Direk</u></th>
                            <th><u>İyi Olma Durumunun Tanımı</u></th>
                            <th><u>Durum Tespiti/Ölçüm Metriği</u></th>
                            <th><u>Sağladığı Kritik Faydalar</u></th>
                            <th><u>Hemen Uygulanabilir Eylem Adımları</u></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>1. Uyku Düzeni</strong></td>
                            <td>Düzenli ve Kaliteli Uyku (Yetişkinler için 7-9 saat)</td>
                            <td>Ortalama uyku süresi (saat). / Sabahları dinlenmiş uyanma sıklığı (%).</td>
                            <td>Bilişsel işlevlerive hafızayı güçlendirir. Bağışıklık sistemini destekler.</td>
                            <td>Her gün aynı saatte yatıp kalkın. Yatma saatinden 1 saat önce tüm >ekranları kapatın.</td>
                        </tr>
                        <tr>
                            <td><strong>2. Beslenme Alışkanlıkları</strong></td>
                            <td>Dengeli ve Çeşitli Beslenme (TÜBER'e uygun)</td>
                            <td>Günlük tüketilen meyve-sebze porsiyon sayısı.</td>
                            <td>Kronik hastalık riskini azaltır.Enerji seviyesini yükseltir.</td>
                            <td>Yemeklerinizi yarım tabak sebze/salata ile doldurun. Günde en az 2 litre su tüketin.</td>
                        </tr>
                        <tr>
                            <td><strong>3. Fiziksel Aktivite</strong></td>
                            <td>Düzenli Egzersiz (Haftada 150 dk orta şiddette)</td>
                            <td>Haftalık toplam egzersiz süresi(dakika). / Günlük ortalama adım sayısı.</td>
                            <td>Endorfin salgısını artırarak stresi azaltır. Kalp-damar sağlığını güçlendirir.</td>
                            <td>Asansör yerine merdiven kullanın. Gün içine 10 dakikalık kısa yürüyüş molaları ekleyin.</td>
                        </tr>
                        <tr>
                            <td><strong>4. Zihinsel ve Duygusal İyi Oluş<strong></td>
                            <td>Stres Yönetimi ve pozitif duygusal denge</td>
                            <td>Stresli hissetme sıklığı. / Haftalık sosyal etkileşim süresi (saat).</td>
                            <td>Odaklanma yeteneğini ve üretkenliği artırır. İlişkileri güçlendirir.</td>
                            <td>Günde 10 dakika mindfulness (bilinçli farkındalık) egzersizi yapın. Hobilerinize zaman ayırın.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="contact" class="page-section">
    <h2>İletişim</h2>
    <p>Bize ulaşıp fikirlerinizi belirtmek için formu doldurabilirsiniz.</p>
    <br>
    <form action="kaydet.php" method="POST">
    <label style="display:block; margin-bottom:5px;">Adınız:</label>
    <input type="text" name="ad_soyad" style="width:100%; padding:8px; margin-bottom:10px; border:1px solid #ccc; border-radius:4px;" required>
    
    <label style="display:block; margin-bottom:5px;">Mesajınız:</label>
    <textarea name="mesaj_icerik" style="width:100%; height:100px; padding:8px; margin-bottom:10px; border:1px solid #ccc; border-radius:4px;" required></textarea>
    
    <div style="display:flex; gap:10px;">
        <button type="submit" name="islem" value="kaydet" class="game-btn" style="flex:1;">Gönder</button>
        
        <button type="submit" name="islem" value="sil" class="game-btn" style="background-color: #c0392b; flex:1;" formnovalidate>Son Kaydı Sil</button>


        <div class="istatistik-kutusu" style="background: #1abc9c; color: white; padding: 20px; border-radius: 10px; text-align: center; margin: 10px 0;">
    <h3 style="margin: 0;">Gelen Toplam Mesaj Sayısı</h3>
    <span style="font-size: 2.5em; font-weight: bold;"><?php echo $toplamMesaj; ?></span>
    <p style="margin: 0;">Kullanıcımız bizimle iletişime geçti!</p>
</div>


    </div>
</form>
</div>

        </main>

        <aside class="sidebar-right">
            <h3>Duyurular & Sponsorlar</h3>
            <br>
            <div class="ad-box">Reklam Alanı 1</div>
            <div class="ad-box">Reklam Alanı 2</div>
            <div class="ad-box">Etkinlik Duyurusu</div>
        </aside>
    </div>
    <div class="marquee-wrapper">
        <p class="marquee-text"> Hedef 2030 • Sağlık ve Kaliteli Yaşam İçin Çalışıyoruz • Hedef 2030 • Sağlık ve Kaliteli Yaşam İçin Çalışıyoruz </p>
    </div>
    <script src="script.js"></script>
    

</body>
</html>

