<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama = htmlspecialchars($_POST["nama"]);
  $telp = htmlspecialchars($_POST["telp"]);
  $tanggal = htmlspecialchars($_POST["tanggal"]);
  $catatan = htmlspecialchars($_POST["catatan"]);

  echo "<div style='padding:30px; background:#e0f8e9; font-family:sans-serif;'>
          <h2>Terima kasih, $nama!</h2>
          <p>Reservasi kamu untuk tanggal: <b>$tanggal</b> telah kami terima.</p>
          <p>Kami akan menghubungi di nomor: <b>$telp</b></p>
          <p><b>Catatan:</b> $catatan</p>
          <a href='index.html' style='display:inline-block; margin-top:20px; color:#1f7d59;'>← Kembali ke Beranda</a>
        </div>";
  exit;
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Kontak & Reservasi - Nusantara Resto</title>
  <link href="output.css" rel="stylesheet" />
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="font-primary text-slate-800 antialiased">

  <!-- 🔹 Navbar Global -->
  <header class="sticky top-0 z-50 bg-white/80 backdrop-blur border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
      <a href="index.html" class="font-bold text-xl"><span class="text-brand-600">Nusantara</span> Resto</a>
      <nav id="navMenu" class="hidden md:flex gap-6 text-sm font-medium">
        <a href="index.html" class="hover:text-brand-600">Beranda</a>
        <a href="about.html" class="hover:text-brand-600">Tentang</a>
        <a href="contact.php" class="text-brand-600 font-semibold">Kontak</a>
      </nav>
      <button id="menuBtn" class="md:hidden text-brand-700 text-2xl">☰</button>
      <a href="contact.php" class="hidden md:inline-block rounded-full bg-brand-600 px-4 py-2 text-white text-sm font-semibold hover:bg-brand-700">
        Reservasi
      </a>
    </div>
  </header>

  <!-- 🔹 Form Reservasi -->
  <section class="py-20 px-8">
    <h1 class="font-serif text-4xl text-center mb-8 text-slate-900">Formulir Reservasi</h1>
    <form method="POST" class="max-w-lg mx-auto bg-white shadow p-8 rounded-2xl ring-1 ring-slate-200">
      <input type="text" name="nama" placeholder="Nama Lengkap" required class="w-full mb-3 p-3 border rounded-lg">
      <input type="tel" name="telp" placeholder="Nomor Telepon" required class="w-full mb-3 p-3 border rounded-lg">
      <input type="datetime-local" name="tanggal" required class="w-full mb-3 p-3 border rounded-lg">
      <textarea name="catatan" placeholder="Catatan tambahan" rows="3" class="w-full mb-3 p-3 border rounded-lg"></textarea>
      <button type="submit" class="w-full bg-brand-600 text-white py-2 rounded-lg hover:bg-brand-700">Kirim Reservasi</button>
    </form>
  </section>

  <footer class="py-10 border-t border-slate-200 text-center text-slate-600">
    © 2025 Nusantara Resto. All rights reserved.
  </footer>

  <script src="script.js"></script>
</body>
</html>
