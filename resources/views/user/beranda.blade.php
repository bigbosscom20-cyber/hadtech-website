<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title>Hadtech — Premium PC & Laptop</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    background: #0a0a0a;
    color: #ededed;
    font-family: 'Inter', sans-serif;
    scroll-behavior: smooth;
    overflow-x: hidden;
  }

  ::-webkit-scrollbar {
    width: 6px;
  }
  ::-webkit-scrollbar-track {
    background: #111;
  }
  ::-webkit-scrollbar-thumb {
    background: #d4af37;
    border-radius: 8px;
  }

  /* NAVBAR */
  nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 64px;
    background: rgba(10, 10, 10, 0.75);
    backdrop-filter: blur(14px);
    position: sticky;
    top: 0;
    z-index: 100;
    border-bottom: 1px solid rgba(212, 175, 55, 0.2);
    transition: all 0.3s ease;
  }

  nav h1 {
    font-size: 1.9rem;
    font-weight: 700;
    background: linear-gradient(135deg, #e6c300, #ffd966);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    letter-spacing: -0.3px;
  }

  nav ul {
    display: flex;
    gap: 2rem;
    list-style: none;
  }

  nav ul li a {
    text-decoration: none;
    color: #f0f0f0;
    font-weight: 500;
    font-size: 1rem;
    transition: 0.2s ease;
    position: relative;
    padding-bottom: 4px;
  }

  nav ul li a::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0%;
    height: 2px;
    background: #d4af37;
    transition: width 0.25s cubic-bezier(0.2, 0.9, 0.4, 1.1);
    border-radius: 2px;
  }

  nav ul li a:hover {
    color: #ffdf7e;
  }

  nav ul li a:hover::after {
    width: 100%;
  }

  /* HERO */
  .hero {
    min-height: 90vh;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 40px 80px;
    gap: 3rem;
    background: radial-gradient(circle at 10% 30%, #0e0e10, #030303);
    position: relative;
    overflow: hidden;
  }

  .hero::before {
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(212,175,55,0.08), transparent 70%);
    top: -100px;
    right: -50px;
    pointer-events: none;
  }

  .hero-text {
    max-width: 55%;
    animation: fadeSlideUp 0.8s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards;
    opacity: 0;
    transform: translateY(28px);
  }

  .hero-text h2 {
    font-size: 3.5rem;
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 1.2rem;
    background: linear-gradient(to right, #ffffff, #e0e0e0);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
  }

  .hero-text span {
    background: linear-gradient(135deg, #e6c300, #ffb347);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    font-weight: 800;
  }

  .hero-text p {
    font-size: 1.1rem;
    color: #bcbcbc;
    margin-bottom: 2rem;
    line-height: 1.5;
    max-width: 90%;
  }

  .btn-gold {
    background: linear-gradient(95deg, #d4af37, #f5cb5c);
    border: none;
    padding: 14px 34px;
    font-weight: 600;
    font-size: 1rem;
    color: #0a0a0a;
    border-radius: 40px;
    cursor: pointer;
    transition: all 0.25s ease;
    box-shadow: 0 4px 12px rgba(212, 175, 55, 0.2);
    letter-spacing: 0.3px;
    text-decoration: none;
    display: inline-block;
  }

  .btn-gold:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 24px rgba(212, 175, 55, 0.3);
    background: linear-gradient(95deg, #e6c84d, #ffdb7e);
  }

  .hero-img {
    animation: fadeSlideRight 0.9s cubic-bezier(0.2, 0.9, 0.3, 1.1) forwards;
    opacity: 0;
    transform: translateX(30px);
    max-width: 45%;
  }

  .hero-img img {
    width: 100%;
    max-width: 500px;
    border-radius: 28px;
    filter: drop-shadow(0 20px 30px rgba(0,0,0,0.6));
    object-fit: cover;
    transition: transform 0.4s ease;
  }

  .hero-img img:hover {
    transform: scale(1.01);
  }

  /* PRODUCT SECTION - FOKUS DUA PRODUK: PC & LAPTOP (3 gambar masing-masing) */
  .products {
    padding: 90px 80px;
    text-align: center;
    background: #0b0b0b;
  }

  .section-title {
    font-size: 2.5rem;
    font-weight: 600;
    margin-bottom: 3rem;
    letter-spacing: -0.5px;
    background: linear-gradient(135deg, #fff, #c0c0c0);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    display: inline-block;
    position: relative;
  }

  .section-title:after {
    content: '';
    width: 60px;
    height: 3px;
    background: #d4af37;
    position: absolute;
    bottom: -12px;
    left: 50%;
    transform: translateX(-50%);
    border-radius: 4px;
  }

  .product-duo {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 2.5rem;
    margin-top: 2rem;
  }

  .product-card {
    background: #121212;
    border-radius: 32px;
    padding: 2rem 1.8rem;
    transition: all 0.35s cubic-bezier(0.2, 0.9, 0.4, 1.1);
    border: 1px solid rgba(255, 215, 0, 0.08);
    box-shadow: 0 15px 25px -10px rgba(0,0,0,0.6);
    animation: cardFadeUp 0.7s ease forwards;
    opacity: 0;
    transform: translateY(30px);
  }

  .product-card:nth-child(1) { animation-delay: 0.1s; }
  .product-card:nth-child(2) { animation-delay: 0.2s; }

  .product-card:hover {
    transform: translateY(-8px);
    border-color: rgba(212, 175, 55, 0.4);
    box-shadow: 0 25px 35px -12px rgba(0,0,0,0.8), 0 0 0 1px rgba(212,175,55,0.1);
  }

  .category-title {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 1rem;
    background: linear-gradient(135deg, #e6c300, #ffd966);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
  }

  .category-desc {
    color: #aaa;
    font-size: 0.9rem;
    margin-bottom: 1.8rem;
    letter-spacing: 0.3px;
  }

  /* galeri 3 gambar */
  .image-gallery {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
    margin-bottom: 1.5rem;
  }

  .gallery-item {
    flex: 1;
    min-width: 90px;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.25s;
    box-shadow: 0 5px 12px rgba(0,0,0,0.3);
  }

  .gallery-item img {
    width: 100%;
    height: 120px;
    object-fit: cover;
    display: block;
    transition: transform 0.4s ease;
  }

  .gallery-item:hover img {
    transform: scale(1.05);
  }

  .product-price {
    font-size: 1.7rem;
    font-weight: 700;
    color: #e6c300;
    margin: 1rem 0 1rem;
  }

  .btn-outline-gold {
    background: transparent;
    border: 1.5px solid #e6c300;
    color: #e6c300;
    padding: 10px 28px;
    border-radius: 40px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 0.9rem;
    text-decoration: none;
    display: inline-block;
  }

  .btn-outline-gold:hover {
    background: #e6c300;
    color: #0a0a0a;
    transform: translateY(-2px);
  }

  /* CTA */
  .cta {
    padding: 80px 40px;
    background: linear-gradient(115deg, #121212 0%, #1a1a1a 100%);
    text-align: center;
    border-top: 1px solid rgba(212,175,55,0.2);
    border-bottom: 1px solid rgba(212,175,55,0.2);
    position: relative;
  }

  .cta::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 50% 30%, rgba(212,175,55,0.08), transparent 70%);
    pointer-events: none;
  }

  .cta h2 {
    font-size: 2.4rem;
    font-weight: 600;
    margin-bottom: 1.8rem;
    background: linear-gradient(145deg, #f5e7b2, #e6c300);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
  }

  .cta .btn-black {
    background: #000000;
    color: #e6c300;
    border: 1.5px solid #e6c300;
    padding: 14px 42px;
    font-weight: 600;
    border-radius: 44px;
    cursor: pointer;
    transition: all 0.25s;
    font-size: 1rem;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    text-decoration: none;
    display: inline-block;
  }

  .cta .btn-black:hover {
    background: #e6c300;
    color: #0a0a0a;
    border-color: #e6c300;
    transform: scale(1.02);
    box-shadow: 0 12px 24px rgba(212,175,55,0.25);
  }

  footer {
    padding: 2rem;
    text-align: center;
    background: #050505;
    color: #7a7a7a;
    font-size: 0.9rem;
    border-top: 1px solid rgba(212,175,55,0.1);
  }

  /* Animations */
  @keyframes fadeSlideUp {
    0% { opacity: 0; transform: translateY(30px); }
    100% { opacity: 1; transform: translateY(0); }
  }

  @keyframes fadeSlideRight {
    0% { opacity: 0; transform: translateX(40px); }
    100% { opacity: 1; transform: translateX(0); }
  }

  @keyframes cardFadeUp {
    0% { opacity: 0; transform: translateY(40px); }
    100% { opacity: 1; transform: translateY(0); }
  }

  /* Responsive */
  @media (max-width: 1024px) {
    nav { padding: 18px 36px; }
    .hero, .products { padding: 60px 40px; }
    .hero-text h2 { font-size: 2.6rem; }
    .product-duo { gap: 1.5rem; }
  }

  @media (max-width: 850px) {
    .hero { flex-direction: column; text-align: center; padding: 50px 30px; }
    .hero-text, .hero-img { max-width: 100%; }
    .hero-text p { max-width: 100%; }
    .product-duo { grid-template-columns: 1fr; }
    nav ul { gap: 1rem; }
    nav { flex-direction: column; gap: 12px; }
    .hero-img img { max-width: 380px; }
    .gallery-item img { height: 100px; }
  }

  @media (max-width: 550px) {
    .hero-text h2 { font-size: 2rem; }
    .products { padding: 60px 24px; }
    .section-title { font-size: 2rem; }
    .cta h2 { font-size: 1.8rem; }
    .category-title { font-size: 1.6rem; }
  }

  button, a { cursor: pointer; font-family: inherit; }
  img { display: block; max-width: 100%; }
</style>
</head>
<body>

<!-- NAVBAR (5 menu link) -->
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

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-text">
        <h2>Upgrade ke <span>Performa Premium</span></h2>
        <p>Rasakan kecepatan tanpa batas dengan koleksi PC & Laptop Hadtech. Desain ikonik, performa gahar untuk kreator, gamer, dan profesional.</p>
        <a href="{{ url('/produk') }}" class="btn-gold">Beli Sekarang →</a>
    </div>
    <div class="hero-img">
        <img src="https://images.unsplash.com/photo-1587202372775-e229f172b9d7?w=800&auto=format" alt="Premium laptop modern" loading="eager">
    </div>
</section>

<!-- PRODUK UNGGULAN: PC & LAPTOP dengan 3 GAMBAR MASING-MASING (gambar PC RGB sudah diganti dengan yang valid) -->
<section class="products">
    <h2 class="section-title">Produk Unggulan</h2>
    <div class="product-duo">
        <!-- KOLEKSI PC - 3 gambar (PC gaming RGB menggunakan gambar yang lebih reliable) -->
        <div class="product-card">
            <div class="category-title">⚡ PC Gaming & Workstation</div>
            <div class="category-desc">Rakitan premium dengan pencahayaan RGB & performa tinggi</div>
            <div class="image-gallery">
                <div class="gallery-item"><img src="https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=400&auto=format" alt="PC Gaming RGB dengan lampu menyala"></div>
                <div class="gallery-item"><img src="https://images.unsplash.com/photo-1593642634367-d91a135587b5?w=400&auto=format" alt="PC Minimalis modern"></div>
                <div class="gallery-item"><img src="https://images.unsplash.com/photo-1587831990711-23ca6441447b?w=400&auto=format" alt="PC Workstation profesional"></div>
            </div>
            <div class="product-price">Mulai Rp 15.000.000</div>
            <a href="{{ url('/produk') }}" class="btn-outline-gold">Lihat Koleksi PC</a>
        </div>

        <!-- KOLEKSI LAPTOP - 3 gambar berbagai model -->
        <div class="product-card">
            <div class="category-title">💻 Laptop Premium Series</div>
            <div class="category-desc">Ultrabook tipis, laptop gaming, dan workstation mobile</div>
            <div class="image-gallery">
                <div class="gallery-item"><img src="https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=400&auto=format" alt="Laptop ultrabook"></div>
                <div class="gallery-item"><img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400&auto=format" alt="Laptop kerja"></div>
                <div class="gallery-item"><img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=400&auto=format" alt="Laptop premium"></div>
            </div>
            <div class="product-price">Mulai Rp 12.000.000</div>
            <a href="{{ url('/produk') }}" class="btn-outline-gold">Lihat Koleksi Laptop</a>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="cta">
    <h2>Dapatkan Diskon Eksklusif Hari Ini</h2>
    <a href="{{ url('/produk') }}" class="btn-black">Belanja Sekarang →</a>
</section>

<!-- FOOTER -->
<footer>
    <p>© 2026 Hadtech — Premium Technology. All rights reserved.</p>
</footer>

<script>
  (function() {
      // efek tilt halus pada hero image
      const heroImg = document.querySelector('.hero-img img');
      if (heroImg) {
          const heroSection = document.querySelector('.hero');
          heroSection?.addEventListener('mousemove', (e) => {
              const rect = heroSection.getBoundingClientRect();
              const x = (e.clientX - rect.left) / rect.width - 0.5;
              const y = (e.clientY - rect.top) / rect.height - 0.5;
              heroImg.style.transform = `perspective(800px) rotateY(${x * 4}deg) rotateX(${y * -3}deg) translateY(-2px)`;
          });
          heroSection?.addEventListener('mouseleave', () => {
              heroImg.style.transform = 'perspective(800px) rotateY(0deg) rotateX(0deg) translateY(0px)';
          });
      }

      // animasi card ketika masuk viewport
      const cards = document.querySelectorAll('.product-card');
      const observer = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
              if (entry.isIntersecting) {
                  entry.target.style.opacity = '1';
                  entry.target.style.transform = 'translateY(0)';
                  observer.unobserve(entry.target);
              }
          });
      }, { threshold: 0.2 });
      cards.forEach(card => {
          if (getComputedStyle(card).opacity === '0') observer.observe(card);
      });
  })();
</script>

</body>
</html>