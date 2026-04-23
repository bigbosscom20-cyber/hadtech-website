<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Produk - Hadtech</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #0f0f0f;
    color: white;
}

/* NAVBAR (sesuai permintaan, tidak diubah) */
nav {
    display: flex;
    justify-content: space-between;
    padding: 20px 60px;
    background: rgba(0,0,0,0.7);
    backdrop-filter: blur(8px);
    position: sticky;
    top: 0;
    z-index: 100;
}

nav h1 {
    color: gold;
    font-weight: 700;
}

nav ul {
    display: flex;
    gap: 30px;
    list-style: none;
}

nav ul li a {
    color: gold;
    text-decoration: none;
    transition: 0.2s;
}

nav ul li a:hover {
    color: #ffd966;
}

/* HEADER */
.header {
    text-align: center;
    padding: 80px 20px 40px;
    animation: fadeInDown 0.8s ease;
}

.header span {
    color: gold;
}

.container {
    max-width: 1200px;
    margin: auto;
    padding: 20px;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}

/* CARD */
.card {
    background: #1a1a1a;
    padding: 20px;
    border-radius: 20px;
    transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
    opacity: 0;
    transform: translateY(30px);
    animation: cardFadeUp 0.6s forwards;
    border: 1px solid rgba(255,215,0,0.1);
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,215,0,0.2);
}

.card:nth-child(1) { animation-delay: 0.1s; }
.card:nth-child(2) { animation-delay: 0.2s; }
.card:nth-child(3) { animation-delay: 0.3s; }
.card:nth-child(4) { animation-delay: 0.4s; }
.card:nth-child(5) { animation-delay: 0.5s; }
.card:nth-child(6) { animation-delay: 0.6s; }

.card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 16px;
    transition: transform 0.3s ease;
    background: #2a2a2a;
}

.card:hover img {
    transform: scale(1.02);
}

.card h3 {
    margin: 15px 0 5px;
    font-size: 1.4rem;
    font-weight: 600;
}

.card .category {
    color: gold;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 8px;
}

.card .spec-preview {
    color: #aaa;
    font-size: 0.85rem;
    margin: 8px 0;
    line-height: 1.4;
}

.card .price {
    color: gold;
    font-size: 1.3rem;
    font-weight: 700;
    margin: 12px 0;
}

.btn-group {
    display: flex;
    gap: 12px;
}

button {
    flex: 1;
    padding: 10px;
    border: none;
    cursor: pointer;
    border-radius: 40px;
    font-weight: 600;
    transition: all 0.2s;
}

.detail-btn {
    background: #2a2a2a;
    color: white;
}

.detail-btn:hover {
    background: #3a3a3a;
    transform: translateY(-2px);
}

.buy-btn {
    background: gold;
    color: black;
}

.buy-btn:hover {
    background: #ffd966;
    transform: translateY(-2px);
}

/* MODAL */
.modal {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.8);
    backdrop-filter: blur(5px);
    z-index: 200;
    justify-content: center;
    align-items: center;
}

.modal-content {
    background: #1e1e1e;
    margin: auto;
    padding: 30px;
    width: 90%;
    max-width: 400px;
    border-radius: 24px;
    border: 1px solid rgba(255,215,0,0.3);
    animation: modalPop 0.3s ease;
}

.close {
    float: right;
    cursor: pointer;
    font-size: 28px;
    font-weight: bold;
    color: gold;
    transition: 0.2s;
}

.close:hover {
    color: white;
}

.modal-content h2 {
    color: gold;
    margin-bottom: 20px;
}

.modal-content ul {
    margin-left: 20px;
    margin-bottom: 20px;
}

.modal-content li {
    margin: 8px 0;
    color: #ddd;
}

input, textarea {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border: none;
    border-radius: 12px;
    background: #2a2a2a;
    color: white;
}

input:focus, textarea:focus {
    outline: 1px solid gold;
}

.modal-content .buy-btn {
    margin-top: 10px;
    width: 100%;
}

/* Animations */
@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes cardFadeUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes modalPop {
    from { opacity: 0; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1); }
}

@media (max-width: 768px) {
    nav {
        flex-direction: column;
        gap: 10px;
        padding: 15px 30px;
    }
    .header {
        padding: 60px 20px 30px;
    }
    .grid {
        gap: 20px;
    }
}
</style>
</head>
<body>

<!-- NAVBAR (5 menu link) - TIDAK DIUBAH -->
<nav>
    <h1>Hadtech</h1>
    <ul>
        <li><a href="{{ url('/beranda') }}">Home</a></li>
        <li><a href="{{ url('/produk') }}">Produk</a></li>
        <li><a href="{{ url('/tentang') }}">Tentang</a></li>
        <li><a href="{{ url('/promo') }}">Promo</a></li>
        <li><a href="{{ url('/kontak') }}">Kontak</a></li>
    </ul>
</nav>

<section class="header">
    <h2>Produk <span>Hadtech</span></h2>
    <p style="color:#aaa; margin-top:10px;">Pilihan PC & Laptop premium untuk performa maksimal</p>
</section>

<div class="container">
    <div class="grid">

        <!-- 1. ROG Strix G16 -->
        <div class="card">
            <img src="https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=500&auto=format" alt="ROG Strix Laptop">
            <div class="category">🎮 Gaming Laptop</div>
            <h3>ROG Strix G16</h3>
            <div class="spec-preview">Intel Core i9-13980HX · RTX 4070 · 32GB DDR5</div>
            <div class="price">Rp 27.999.000</div>
            <div class="btn-group">
                <button class="detail-btn" onclick="showDetail('ROG Strix G16', ['Prosesor: Intel Core i9-13980HX (24 core)', 'GPU: NVIDIA RTX 4070 8GB', 'RAM: 32GB DDR5 4800MHz', 'Storage: 1TB NVMe SSD', 'Layar: 16″ 2.5K 240Hz', 'Cooling: Liquid Metal + Arc Flow Fans'])">Detail</button>
                <button class="buy-btn" onclick="openCheckout()">Beli</button>
            </div>
        </div>

        <!-- 2. MacBook Pro M3 -->
        <div class="card">
            <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=500&auto=format" alt="MacBook Pro">
            <div class="category">🍎 Creator Laptop</div>
            <h3>MacBook Pro M3</h3>
            <div class="spec-preview">Apple M3 Pro · 18GB RAM · Layar Liquid Retina XDR</div>
            <div class="price">Rp 32.999.000</div>
            <div class="btn-group">
                <button class="detail-btn" onclick="showDetail('MacBook Pro M3', ['Chip: Apple M3 Pro (12 core CPU, 18 core GPU)', 'RAM: 18GB Unified', 'Storage: 512GB SSD', 'Layar: 14.2″ Liquid Retina XDR', 'Baterai: 18 jam', 'OS: macOS Sonoma'])">Detail</button>
                <button class="buy-btn" onclick="openCheckout()">Beli</button>
            </div>
        </div>

        <!-- 3. Chronos X9 - Gambar baru yang pasti muncul (PC Gaming RGB) -->
        <div class="card">
            <img src="https://images.unsplash.com/photo-1587202372775-e229f172b9d7?w=500&auto=format" alt="Chronos X9 PC Gaming">
            <div class="category">🖥️ Gaming Desktop</div>
            <h3>Chronos X9</h3>
            <div class="spec-preview">AMD Ryzen 7 7800X3D · RTX 4080 · 32GB RGB RAM</div>
            <div class="price">Rp 34.500.000</div>
            <div class="btn-group">
                <button class="detail-btn" onclick="showDetail('Chronos X9', ['CPU: AMD Ryzen 7 7800X3D (8 core, 4.2GHz)', 'GPU: RTX 4080 16GB', 'RAM: 32GB DDR5 6000MHz RGB', 'Storage: 2TB NVMe Gen4', 'Casing: Lian Li RGB + AIO 360mm', 'PSU: 850W Gold'])">Detail</button>
                <button class="buy-btn" onclick="openCheckout()">Beli</button>
            </div>
        </div>

        <!-- 4. Workstation Aetherion W5 -->
        <div class="card">
            <img src="https://images.unsplash.com/photo-1587831990711-23ca6441447b?w=500&auto=format" alt="Workstation PC">
            <div class="category">⚙️ Workstation Pro</div>
            <h3>Aetherion W5</h3>
            <div class="spec-preview">Intel Xeon W7 · RTX A6000 · 64GB ECC RAM</div>
            <div class="price">Rp 49.999.000</div>
            <div class="btn-group">
                <button class="detail-btn" onclick="showDetail('Aetherion W5', ['CPU: Intel Xeon W7-2495X (24 core)', 'GPU: NVIDIA RTX A6000 48GB', 'RAM: 64GB DDR5 ECC', 'Storage: 4TB NVMe + 8TB HDD', 'Casing: Fractal Design Silent', 'Garansi 3 tahun on-site'])">Detail</button>
                <button class="buy-btn" onclick="openCheckout()">Beli</button>
            </div>
        </div>

        <!-- 5. ZenBook S 13 OLED -->
        <div class="card">
            <img src="https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=500&auto=format" alt="Ultrabook">
            <div class="category">✈️ Ultrabook</div>
            <h3>ZenBook S 13 OLED</h3>
            <div class="spec-preview">Intel Evo i7-1360P · 16GB · 1TB · OLED 2.8K</div>
            <div class="price">Rp 18.999.000</div>
            <div class="btn-group">
                <button class="detail-btn" onclick="showDetail('ZenBook S 13 OLED', ['CPU: Intel Core i7-1360P (12 core)', 'RAM: 16GB LPDDR5', 'Storage: 1TB NVMe SSD', 'Layar: 13.3″ 2.8K OLED HDR', 'Berat: 1kg', 'Baterai: 14 jam'])">Detail</button>
                <button class="buy-btn" onclick="openCheckout()">Beli</button>
            </div>
        </div>

        <!-- 6. Intel NUC 13 Extreme -->
        <div class="card">
            <img src="https://images.unsplash.com/photo-1591799264318-7e6ef8ddb7ea?w=500&auto=format" alt="Intel NUC Mini PC">
            <div class="category">📦 Mini PC NUC</div>
            <h3>Intel NUC 13 Extreme</h3>
            <div class="spec-preview">Core i9-13900K · RTX 4070 · 32GB · Compact</div>
            <div class="price">Rp 21.500.000</div>
            <div class="btn-group">
                <button class="detail-btn" onclick="showDetail('Intel NUC 13 Extreme', ['CPU: Intel Core i9-13900K', 'GPU: RTX 4070 12GB', 'RAM: 32GB DDR5', 'Storage: 1TB NVMe', 'Dimensi: 2.5L', 'WiFi 6E + Thunderbolt 4'])">Detail</button>
                <button class="buy-btn" onclick="openCheckout()">Beli</button>
            </div>
        </div>

    </div>
</div>

<!-- MODAL DETAIL -->
<div id="modalDetail" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2 id="detailTitle"></h2>
        <ul id="detailSpec"></ul>
    </div>
</div>

<!-- MODAL CHECKOUT -->
<div id="modalCheckout" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeCheckout()">&times;</span>
        <h2>Form Pembelian</h2>
        <input type="text" placeholder="Nama Lengkap" id="namaPembeli">
        <textarea placeholder="Alamat Lengkap" id="alamat" rows="3"></textarea>
        <input type="text" placeholder="No Handphone" id="noHp">
        <button class="buy-btn" onclick="submitCheckout()">Submit Pesanan</button>
    </div>
</div>

<script>
function showDetail(title, specs) {
    document.getElementById('modalDetail').style.display = 'flex';
    document.getElementById('detailTitle').innerText = title;
    let list = '';
    specs.forEach(s => {
        list += `<li>${s}</li>`;
    });
    document.getElementById('detailSpec').innerHTML = list;
}

function closeModal() {
    document.getElementById('modalDetail').style.display = 'none';
}

function openCheckout() {
    document.getElementById('modalCheckout').style.display = 'flex';
}

function closeCheckout() {
    document.getElementById('modalCheckout').style.display = 'none';
}

function submitCheckout() {
    const nama = document.getElementById('namaPembeli').value;
    const alamat = document.getElementById('alamat').value;
    const noHp = document.getElementById('noHp').value;
    if (!nama || !alamat || !noHp) {
        alert('Harap lengkapi data pembelian!');
        return;
    }
    alert(`Terima kasih ${nama}, pesanan Anda akan diproses. Kami akan menghubungi via ${noHp}.`);
    closeCheckout();
    document.getElementById('namaPembeli').value = '';
    document.getElementById('alamat').value = '';
    document.getElementById('noHp').value = '';
}

window.onclick = function(event) {
    const modalDetail = document.getElementById('modalDetail');
    const modalCheckout = document.getElementById('modalCheckout');
    if (event.target === modalDetail) closeModal();
    if (event.target === modalCheckout) closeCheckout();
}
</script>

</body>
</html>