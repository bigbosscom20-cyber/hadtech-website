<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Promo Spesial - Hadtech</title>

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
    overflow-x: hidden;
}

/* NAVBAR (sesuai dengan halaman produk) */
nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 60px;
    background: rgba(0,0,0,0.7);
    backdrop-filter: blur(8px);
    position: sticky;
    top: 0;
    z-index: 100;
    transition: all 0.3s ease;
}

nav h1 {
    color: gold;
    font-weight: 700;
    font-size: 1.8rem;
    letter-spacing: -0.5px;
}

nav ul {
    display: flex;
    gap: 30px;
    list-style: none;
}

nav ul li a {
    color: gold;
    text-decoration: none;
    font-weight: 500;
    transition: 0.2s;
    position: relative;
}

nav ul li a::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 0%;
    height: 2px;
    background: gold;
    transition: width 0.25s ease;
}

nav ul li a:hover::after {
    width: 100%;
}

nav ul li a:hover {
    color: #ffd966;
}

/* HERO PROMO dengan animasi */
.hero {
    text-align: center;
    padding: 100px 20px;
    background: linear-gradient(135deg, #d4af37, #ff8c00, #d4af37);
    background-size: 200% 200%;
    animation: gradientShift 4s ease infinite;
    color: black;
    position: relative;
    overflow: hidden;
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.hero h2 {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 15px;
    animation: fadeInUp 0.8s ease;
}

.hero p {
    font-size: 1.2rem;
    font-weight: 500;
    animation: fadeInUp 0.8s ease 0.1s backwards;
}

#countdown {
    margin-top: 30px;
    font-size: 2rem;
    font-weight: 700;
    background: rgba(0,0,0,0.7);
    display: inline-block;
    padding: 12px 28px;
    border-radius: 60px;
    color: gold;
    letter-spacing: 2px;
    backdrop-filter: blur(4px);
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(0,0,0,0.4);}
    70% { transform: scale(1.02); box-shadow: 0 0 0 10px rgba(0,0,0,0);}
    100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(0,0,0,0);}
}

/* GRID */
.container {
    max-width: 1200px;
    margin: auto;
    padding: 60px 20px;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}

/* CARD dengan animasi modern */
.card {
    background: #1a1a1a;
    padding: 20px;
    border-radius: 24px;
    position: relative;
    transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
    border: 1px solid rgba(255,215,0,0.1);
    opacity: 0;
    transform: translateY(40px);
    animation: cardRise 0.7s forwards;
}

.card:nth-child(1) { animation-delay: 0.1s; }
.card:nth-child(2) { animation-delay: 0.2s; }
.card:nth-child(3) { animation-delay: 0.3s; }

@keyframes cardRise {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.card:hover {
    transform: translateY(-12px);
    box-shadow: 0 25px 35px -12px rgba(0,0,0,0.7), 0 0 0 1px rgba(255,215,0,0.3);
}

.card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 18px;
    transition: transform 0.4s ease;
}

.card:hover img {
    transform: scale(1.02);
}

.card h3 {
    margin: 18px 0 8px;
    font-size: 1.5rem;
    font-weight: 600;
}

/* BADGE DISKON dengan animasi */
.badge {
    position: absolute;
    top: 15px;
    left: 15px;
    background: linear-gradient(135deg, #ff4444, #cc0000);
    padding: 6px 14px;
    border-radius: 40px;
    font-size: 0.8rem;
    font-weight: 700;
    color: white;
    z-index: 2;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    animation: badgePop 0.5s cubic-bezier(0.34, 1.2, 0.64, 1);
}

@keyframes badgePop {
    0% { transform: scale(0); opacity: 0; }
    70% { transform: scale(1.1); }
    100% { transform: scale(1); opacity: 1; }
}

/* HARGA */
.old {
    text-decoration: line-through;
    color: #888;
    font-size: 0.9rem;
    margin: 5px 0;
}

.new {
    color: gold;
    font-weight: 700;
    font-size: 1.5rem;
    margin: 8px 0;
}

/* SPEC PREVIEW (opsional) */
.spec-preview {
    color: #aaa;
    font-size: 0.8rem;
    margin: 8px 0;
}

/* BUTTON */
button {
    width: 100%;
    margin-top: 15px;
    padding: 12px;
    background: linear-gradient(95deg, #d4af37, #f5cb5c);
    border: none;
    border-radius: 40px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.25s;
    color: black;
}

button:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(212,175,55,0.4);
    background: linear-gradient(95deg, #e6c84d, #ffdb7e);
}

/* ANIMASI FADE IN UP */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive */
@media (max-width: 768px) {
    nav {
        flex-direction: column;
        gap: 12px;
        padding: 15px 30px;
    }
    .hero h2 {
        font-size: 2rem;
    }
    #countdown {
        font-size: 1.4rem;
        padding: 8px 20px;
    }
    .grid {
        gap: 20px;
    }
}
</style>
</head>
<body>

<!-- NAVBAR (sama seperti halaman produk, dengan 5 menu) -->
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

<!-- HERO PROMO -->
<section class="hero">
    <h2>🔥 Promo Spesial <span>Hadtech</span></h2>
    <p>Diskon terbatas untuk produk premium pilihan!</p>
    <div id="countdown"></div>
</section>

<!-- PRODUK PROMO (disesuaikan dengan koleksi Hadtech: PC & Laptop) -->
<div class="container">
    <div class="grid">

        <!-- ROG Strix G16 (Gaming Laptop) -->
        <div class="card">
            <div class="badge">-30%</div>
            <img src="https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=500&auto=format" alt="ROG Strix G16">
            <h3>ROG Strix G16</h3>
            <div class="spec-preview">Intel i9-13980HX · RTX 4070 · 32GB</div>
            <p class="old">Rp 27.999.000</p>
            <p class="new">Rp 19.599.000</p>
            <button onclick="alert('Promo berlaku! Hubungi kami untuk pembelian.')">Beli Sekarang</button>
        </div>

        <!-- MacBook Pro M3 -->
        <div class="card">
            <div class="badge">-25%</div>
            <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=500&auto=format" alt="MacBook Pro M3">
            <h3>MacBook Pro M3</h3>
            <div class="spec-preview">Apple M3 Pro · 18GB · 512GB SSD</div>
            <p class="old">Rp 32.999.000</p>
            <p class="new">Rp 24.749.000</p>
            <button onclick="alert('Promo berlaku! Hubungi kami untuk pembelian.')">Beli Sekarang</button>
        </div>

        <!-- Chronos X9 (PC Gaming Desktop) -->
        <div class="card">
            <div class="badge">-35%</div>
            <img src="https://images.unsplash.com/photo-1587202372775-e229f172b9d7?w=500&auto=format" alt="Chronos X9 PC Gaming">
            <h3>Chronos X9</h3>
            <div class="spec-preview">Ryzen 7 7800X3D · RTX 4080 · 32GB RGB</div>
            <p class="old">Rp 34.500.000</p>
            <p class="new">Rp 22.425.000</p>
            <button onclick="alert('Promo berlaku! Hubungi kami untuk pembelian.')">Beli Sekarang</button>
        </div>

    </div>
</div>

<!-- COUNTDOWN TIMER (1 hari = 86400 detik) -->
<script>
    let time = 86400; // 24 jam dalam detik
    const countdownEl = document.getElementById('countdown');

    function updateCountdown() {
        if (time < 0) {
            countdownEl.innerText = "Promo telah berakhir!";
            return;
        }
        const hours = Math.floor(time / 3600);
        const minutes = Math.floor((time % 3600) / 60);
        const seconds = time % 60;
        countdownEl.innerText = `${hours.toString().padStart(2,'0')} jam ${minutes.toString().padStart(2,'0')} menit ${seconds.toString().padStart(2,'0')} detik`;
        time--;
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
</script>

</body>
</html>