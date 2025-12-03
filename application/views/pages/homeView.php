
  <!-- Custom CSS -->
   <!-- Tambahkan Font Awesome dan CSS khusus halaman ini -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/styleIndexxx.css'); ?>">

<div class="container mt-5">

<!-- Konten Halaman Utama -->
<div class="container mt-5">
    <!-- Hero Section -->
    <div class="jumbotron text-center text-white py-5" style="background: linear-gradient(135deg, #d9a7c7 0%, #fffcdc 100%); border-radius: 20px;">
        <h1 class="display-4 fw-bold" style="color: #6a0572;">Selamat Datang di Situs Pribadi Saya!</h1>
        <p class="lead" style="color: #4a4a4a;">
            Saya Syarah, seorang mahasiswa yang memiliki minat dalam pengembangan diri serta aktif dalam berbagai proyek yang menantang dan menarik.
        </p>
        <a href="#about" class="btn btn-outline-dark btn-lg mt-3">Pelajari Lebih Lanjut</a>
    </div>
</div>


<!-- Bagian Tentang Saya -->
<section id="about" class="my-5 py-5">
    <div class="container">
        <div class="row align-items-center">
            <!-- Foto -->
            <div class="col-md-5 text-center mb-4 mb-md-0">
                <img src="<?= base_url('assets/img/poto 1.png') ?>" class= "img-fluid runded-circle" alt="foto saya">
            </div>
            <!-- Teks -->
            <div class="col-md-7">
                <h2 class="mb-3" style="color:rgb(11, 11, 11);">Tentang Saya</h2>
                <p style="font-size: 1.1rem; line-height: 1.6;">
                    Hai 👋, saya <strong>Syarah</strong> — mahasiswa Sistem Informasi di Institut Teknologi Mojosari. Saya sangat tertarik dengan dunia teknologi dan terus mengembangkan kemampuan dalam manajemen serta pengembangan bisnis. Selain itu, saya aktif dalam berbagai komunitas, yang memberikan peluang untuk berbagi wawasan dan belajar bersama orang lain melalui kolaborasi.
                </p>
            </div>
        </div>
    </div>
</section>
<!-- Bagian Portfolio/Proyek Saya -->
<section id="portfolio" class="my-5">
    <div class="text-center">
        <h2>Proyek Saya</h2>
        <p>Berikut adalah beberapa proyek yang saya kerjakan dalam perjalanan saya.</p>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                 <img src="<?= base_url('assets/img/html.png') ?>" class="card-img-top" alt="Proyek 1">
                <div class="card-body">
                    <h5 class="card-title">Modul I HTML</h5>
                    <p class="card-text">Mengembangkan situs web interaktif dengan HTML5 untuk memahami struktur dasar halaman web serta tag-tag HTML yang penting.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <img src="<?= base_url('assets/img/css.png') ?>" class="card-img-top" alt="Proyek 2">
                <div class="card-body">
                    <h5 class="card-title">Modul II CSS</h5>
                    <p class="card-text">Menerapkan CSS untuk mempercantik dan merancang tampilan situs web, sekaligus mempelajari dasar-dasar styling serta tata letak responsif menggunakan Flexbox dan Grid.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
               <img src="<?= base_url('assets/img/php.png') ?>" class="card-img-top" alt="Proyek 3">
                <div class="card-body">
                    <h5 class="card-title">Modul III Struktur Dasar PHP</h5>
                    <p class="card-text">Mendalami konsep dasar PHP untuk mengembangkan aplikasi web yang dinamis, termasuk pemahaman tentang variabel, struktur kontrol, serta fungsi-fungsi dasar.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="text-center mt-4">
        <!-- Tombol untuk menuju ke halaman portfolio lengkap -->
        <a href="<?= base_url('pages/porto') ?>" class="btn btn-primary btn-lg">Lihat Semua Portfolio</a>s
    </div>
</section>

</div>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
        crossorigin="anonymous"></script>
