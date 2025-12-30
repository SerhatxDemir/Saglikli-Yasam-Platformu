/* =========================================
   1. GENEL SAYFA VE MENÜ AYARLARI
   ========================================= */

document.addEventListener('DOMContentLoaded', () => {
    // Sayfa ilk açıldığında aktif sekmeyi gösterir
    const activeLink = document.querySelector('.sidebar-left a.active');
    if (activeLink) {
        // Tıklanan linkin içindeki onclick içeriğinden ID'yi çeker
        const onclickAttr = activeLink.getAttribute('onclick');
        const sectionId = onclickAttr.match(/'([^']+)'/)[1];
        showSection(sectionId, activeLink);
    }
    console.log("Sayfa ve tüm bileşenler hazır.");
});

function showSection(sectionId, linkElement) {
    // Tüm bölümleri gizle
    document.querySelectorAll('.page-section').forEach(sec => {
        sec.classList.remove('active');
    });
    
    // Seçilen bölümü göster
    const target = document.getElementById(sectionId);
    if (target) {
        target.classList.add('active');
    }

    // Menüdeki aktiflik durumunu güncelle
    document.querySelectorAll('.sidebar-left a').forEach(a => {
        a.classList.remove('active');
    });
    if (linkElement) {
        linkElement.classList.add('active');
    }
}

/* =========================================
   2. NEFES EGZERSİZİ MANTIĞI
   ========================================= */

let isRunning = false;
let intervalId;
const BREATH_DURATION = 4000;
const CYCLE_DURATION = BREATH_DURATION * 2;

const circle = document.getElementById('circle');
const instructionText = document.getElementById('instruction-text');
const startButton = document.querySelector('#breathing .game-controls button:nth-child(1)');

function breatheCycle() {
    if (!circle || !instructionText) return;

    instructionText.innerText = "4 SN NEFES AL";
    circle.className = "circle grow";
    circle.innerText = "AL";

    setTimeout(() => {
        if (!isRunning) return;
        instructionText.innerText = "4 SN NEFES VER";
        circle.className = "circle shrink";
        circle.innerText = "VER";
    }, BREATH_DURATION);
}

function startBreathing() {
    if (isRunning) return;
    isRunning = true;
    if (startButton) startButton.innerText = "Yeniden Başlat";
    breatheCycle();
    intervalId = setInterval(breatheCycle, CYCLE_DURATION);
}

function stopBreathing() {
    isRunning = false;
    clearInterval(intervalId);
    if (circle) {
        circle.className = "circle";
        circle.innerText = "Başla";
    }
    if (instructionText) instructionText.innerText = "Hazır mısın?";
    if (startButton) startButton.innerText = "Egzersizi Başlat";
}

/* =========================================
   3. KONUM VE WEB WORKER ÖZELLİKLERİ
   ========================================= */

function getLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(showPosition);
    } else { 
        alert("Tarayıcı konum özelliğini desteklemiyor.");
    }
}

function showPosition(position) {
    var lat = position.coords.latitude;
    var lon = position.coords.longitude;
    
    // Verileri tarayıcıya kaydet
    localStorage.setItem("son_enlem", lat);
    localStorage.setItem("son_boylam", lon);
    alert("Konumunuz LocalStorage'a başarıyla kaydedildi!");
}

if (typeof(Worker) !== "undefined") {
    console.log("Web Workers desteği doğrulandı.");
}

/* =========================================
   4. VKE HESAPLAMA (GÖRÜNÜM DÜZELTİLDİ)
   ========================================= */



// Bu kısmı script.js içindeki eski VKE hesaplama ile değiştir
const hesaplaBtn = document.getElementById('vke-hesapla-butonu');

if (hesaplaBtn) {
    hesaplaBtn.addEventListener('click', function() {
        const boy = parseFloat(document.getElementById('vke-boy-input').value);
        const kilo = parseFloat(document.getElementById('vke-kilo-input').value);

        const detayAlani = document.getElementById('vke-detay-alani');
        const skorKart = document.getElementById('vke-skor-kart');
        const skorRakamElementi = document.getElementById('vke-skor-rakam'); // İsmini değiştirdik
        const durumMetni = document.getElementById('vke-durum-metni');
        const tavsiyeKutusu = document.getElementById('vke-tavsiye-metni');

        if (boy > 0 && kilo > 0) {
            // 1. Önce sayıyı hesapla
            const hamVke = kilo / ((boy / 100) * (boy / 100));
            
            // 2. Sayıyı yuvarla ve yeni bir değişkene (String/Sayı) ata
            const sonucVke = hamVke.toFixed(1); 

            // 3. Ekranda göster
            detayAlani.style.display = "block";
            skorRakamElementi.innerText = sonucVke; // Buraya dikkat

            let renk, durum, tavsiye;

            if (sonucVke < 18.5) {
                renk = "#f1c40f"; durum = "ZAYIF";
                tavsiye = "<h3>🥗 Kilo Alma Tavsiyeleri</h3><p>Sağlıklı yağlar tüketin.</p>";
            } else if (sonucVke <= 24.9) {
                renk = "#2ecc71"; durum = "İDEAL KİLO";
                tavsiye = "<h3>✅ Formunuzu Koruyun</h3><p>Harika gidiyorsunuz.</p>";
            } else if (sonucVke <= 29.9) {
                renk = "#e67e22"; durum = "FAZLA KİLOLU";
                tavsiye = "<h3>🍎 Kilo Kontrolü</h3><p>Porsiyon kontrolü yapın.</p>";
            } else {
                renk = "#e74c3c"; durum = "OBEZİTE";
                tavsiye = "<h3>⚕️ Uzman Desteği</h3><p>Doktora danışın.</p>";
            }

            // Görünüm ayarları
            if (skorKart) {
                skorKart.style.backgroundColor = renk;
                skorKart.style.color = "white"; 
            }
            if (durumMetni) durumMetni.innerText = durum;
            if (tavsiyeKutusu) {
                tavsiyeKutusu.style.borderLeftColor = renk;
                tavsiyeKutusu.innerHTML = tavsiye;
            }
        } else {
            alert("Lütfen geçerli bilgiler giriniz.");
        }
    });
}

    // Uyku Analiz Butonunu Bağla
    const analizBtn = document.getElementById('btn-analiz-baslat');
    if (analizBtn) {
        analizBtn.addEventListener('click', analizEt);
    }



/* =========================================
   5. UYKU ANALİZİ FONKSİYONU
   ========================================= */

function analizEt() {
    console.log("Analiz süreci başlatıldı...");

    const uyku = parseFloat(document.getElementById('inp-uyku')?.value);
    const stres = parseInt(document.getElementById('inp-stres')?.value);
    const hareket = parseInt(document.getElementById('inp-hareket')?.value);
    const btn = document.getElementById('btn-analiz-baslat');

    if (isNaN(uyku) || uyku <= 0) {
        alert("Lütfen geçerli uyku süresi giriniz.");
        return;
    }

    if (btn) {
        btn.innerText = "Analiz Yapılıyor...";
        btn.disabled = true;
    }

    const formData = new FormData();
    formData.append("uyku_suresi", uyku);
    formData.append("stres_seviyesi", stres);
    formData.append("hareket", hareket);

    fetch("uyku_analiz.php", { 
        method: "POST", 
        body: formData 
    })
    .then(response => response.json())
    .then(data => {
        const sonucAlani = document.getElementById("analiz-sonuc-alani");
        if (sonucAlani) {
            sonucAlani.style.display = "block";
            document.getElementById("sonuc-puan").innerText = data.puan + "/10";
            document.getElementById("sonuc-durum").innerText = data.durum;
            document.getElementById("sonuc-tavsiye").innerHTML = data.tavsiye;
            document.getElementById("analiz-detay").innerHTML = data.analiz_metni;
            document.getElementById("analiz-kart").style.backgroundColor = data.renk;
        }
    })
    .catch(error => {
        console.error("Hata:", error);
        alert("Sunucuyla bağlantı kurulamadı.");
    })
    .finally(() => {
        if (btn) {
            btn.innerText = "🔍 ANALİZ ET";
            btn.disabled = false;
        }
    });
}