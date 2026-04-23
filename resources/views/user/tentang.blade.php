<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tentang Kami - Hadtech</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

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

/* NAVBAR */
nav {
    display: flex;
    justify-content: space-between;
    padding: 20px 60px;
    background: rgba(0,0,0,0.7);
}

nav h1 {
    color: gold;
}

nav ul {
    display: flex;
    gap: 30px;
    list-style: none;
}

nav ul li a {
    color: gold;
    text-decoration: none;
}

/* HERO */
.hero {
    text-align: center;
    padding: 100px 20px 60px;
}

.hero h2 {
    font-size: 42px;
    margin-bottom: 15px;
}

.hero span {
    color: gold;
}

.hero p {
    color: #aaa;
    max-width: 600px;
    margin: auto;
}

/* CONTAINER */
.container {
    max-width: 1100px;
    margin: auto;
    padding: 60px 20px;
}

/* ABOUT */
.about {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    align-items: center;
}

.about img {
    width: 100%;
    border-radius: 15px;
}

.about-text h3 {
    color: gold;
    margin-bottom: 15px;
}

.about-text p {
    color: #ccc;
    line-height: 1.8;
}

/* VISI MISI */
.visi-misi {
    margin-top: 80px;
    text-align: center;
}

.visi-misi h2 {
    margin-bottom: 40px;
}

.box {
    display: flex;
    gap: 30px;
    justify-content: center;
    flex-wrap: wrap;
}

.card {
    background: #1a1a1a;
    padding: 30px;
    border-radius: 10px;
    width: 300px;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 0 20px rgba(255,215,0,0.3);
}

.card h3 {
    color: gold;
    margin-bottom: 10px;
}

.card p {
    color: #ccc;
}

/* FOOTER */
footer {
    text-align: center;
    padding: 30px;
    background: black;
    color: #aaa;
    margin-top: 80px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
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

<!-- HERO -->
<section class="hero">
    <h2>Tentang <span>Hadtech</span></h2>
    <p>Platform e-commerce premium untuk kebutuhan PC dan laptop modern.</p>
</section>

<!-- ABOUT -->
<div class="container">
    <section class="about">
        <img src="https://images.unsplash.com/photo-1587202372775-e229f172b9d7">
        <div class="about-text">
            <h3>Siapa Kami?</h3>
            <p>
                Hadtech adalah e-commerce yang menyediakan PC dan laptop berkualitas tinggi 
                dengan performa terbaik dan desain elegan.
            </p>
            <br>
            <p>
                Kami berkomitmen memberikan pengalaman belanja modern, aman, dan terpercaya 
                untuk kebutuhan gaming, kerja profesional, dan kreator digital.
            </p>
        </div>
    </section>

    <!-- VISI MISI -->
    <section class="visi-misi">
        <h2>Visi & Misi</h2>
        <div class="box">
            <div class="card">
                <h3>Visi</h3>
                <p>Menjadi e-commerce teknologi terdepan di Indonesia.</p>
            </div>
            <div class="card">
                <h3>Misi</h3>
                <p>Menyediakan produk premium dengan pelayanan terbaik dan inovatif.</p>
            </div>
        </div>
    </section>
</div>

<!-- FOOTER -->
<footer>
    <p>© 2026 Hadtech. All rights reserved.</p>
</footer>

</body>
</html>