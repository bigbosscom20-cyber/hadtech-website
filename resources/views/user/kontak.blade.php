<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kontak - Hadtech</title>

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
    background: rgba(0,0,0,0.8);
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

/* HEADER */
.header {
    text-align: center;
    padding: 80px 20px 40px;
}

.header span {
    color: gold;
}

/* CONTAINER */
.container {
    max-width: 1100px;
    margin: auto;
    padding: 20px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
}

/* CARD STYLE */
.card {
    background: #1a1a1a;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(255,215,0,0.1);
}

/* INFO */
.info h3 {
    margin-bottom: 20px;
    color: gold;
}

.info p {
    margin-bottom: 15px;
    color: #ccc;
    font-size: 15px;
}

/* FORM */
.form h3 {
    margin-bottom: 20px;
    color: gold;
}

input, textarea {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: none;
    border-radius: 6px;
    background: #2a2a2a;
    color: white;
}

input::placeholder,
textarea::placeholder {
    color: #aaa;
}

button {
    width: 100%;
    padding: 12px;
    background: gold;
    border: none;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: orange;
}

/* RESPONSIVE */
@media(max-width:768px){
    .container {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav>
    <h1>Hadtech</h1>
    <ul>
        <li><a href="/beranda">Home</a></li>
        <li><a href="/produk">Produk</a></li>
        <li><a href="/tentang">Tentang</a></li>
        <li><a href="/promo">Promo</a></li>
        <li><a href="/kontak">Kontak</a></li>
    </ul>
</nav>

<!-- HEADER -->
<section class="header">
    <h2>Hubungi <span>Kami</span></h2>
    <p>Kami siap membantu kebutuhan teknologi Anda</p>
</section>

<!-- KONTEN -->
<div class="container">

    <!-- INFO -->
    <div class="card info">
        <h3>Kontak Kami</h3>
        <p>📧 Email: hadtech@email.com</p>
        <p>📱 WhatsApp: 0812-3456-7890</p>
        <p>📍 Alamat: Jombang, Jawa Timur, Indonesia</p>
    </div>

    <!-- FORM -->
    <div class="card form">
        <h3>Kirim Pesan</h3>

        <form onsubmit="kirimPesan(event)">
            <input type="text" placeholder="Nama" required>
            <input type="email" placeholder="Email" required>
            <textarea rows="5" placeholder="Pesan" required></textarea>
            <button type="submit">Kirim Pesan</button>
        </form>
    </div>

</div>

<script>
function kirimPesan(e){
    e.preventDefault();
    alert("Pesan berhasil dikirim! Kami akan segera menghubungi Anda.");
}
</script>

</body>
</html>