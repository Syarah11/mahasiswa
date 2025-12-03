<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/stylePortfolioArray.css'); ?>">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>

<!-- Bagian Header terpusat di tengah (100vh) -->
<div class="container d-flex flex-column justify-content-center align-items-center" style="height: 100vh;">
  <div class="text-center">
    <h1 class="display-3 mb-4">Pengenalan PBO</h1>
    <h3 class="mb-4">Pemrograman Berorientasi Objek</h3>
    <figure>
      <blockquote class="blockquote">
        <p>PBO adalah paradigma pemrograman yang menggunakan "objek" untuk merancang aplikasi dan program komputer dengan konsep class, object, inheritance, polymorphism, dan encapsulation.</p>
      </blockquote>
      <figcaption class="blockquote-footer">
        Modul Pemograman <cite title="Source Title">Web I</cite>
      </figcaption>
    </figure>
  </div>
</div>

<!-- Bagian Kegiatan Praktikum -->
<div class="container mb-3">
  <h2 class="text-left my-2">Kegiatan Praktikum</h2>
</div>

<div class="container mb-5">
  <div class="row text-center">

    <!-- Card Kolom Kegiatan Praktikum 1: Class dan Objek -->
    <div class="col-md-4 mb-4">
      <div class="card" style="width: 100%;">
        <div class="card-body">
          <i class="fas fa-cube fa-3x mb-3 text-primary"></i>
          <h5 class="card-title">Class dan Objek</h5>
          <p class="card-text">Membuat class Pelajar dan instansiasi objek</p>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPraktikum1">Lihat Detail</button>
        </div>
      </div>
    </div>

    <!-- Card Kolom Kegiatan Praktikum 2: Properti dan Metode -->
    <div class="col-md-4 mb-4">
      <div class="card" style="width: 100%;">
        <div class="card-body">
          <i class="fas fa-code fa-3x mb-3 text-success"></i>
          <h5 class="card-title">Properti dan Metode</h5>
          <p class="card-text">Menambahkan properti dan metode pada class</p>
          <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalPraktikum2">Lihat Detail</button>
        </div>
      </div>
    </div>

    <!-- Card Kolom Kegiatan Praktikum 3: Implementasi Lengkap -->
    <div class="col-md-4 mb-4">
      <div class="card" style="width: 100%;">
        <div class="card-body">
          <i class="fas fa-check-circle fa-3x mb-3 text-info"></i>
          <h5 class="card-title">Implementasi</h5>
          <p class="card-text">Contoh lengkap penggunaan OOP</p>
          <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modalPraktikum3">Lihat Detail</button>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Modal Kegiatan Praktikum 1: Class dan Objek -->
<div class="modal fade" id="modalPraktikum1" tabindex="-1" aria-labelledby="modalPraktikum1Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalPraktikum1Label">Class dan Objek dalam PHP</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="px-3 pt-3">
          <strong>Penjelasan:</strong>
          <p>Class adalah blueprint atau template untuk membuat objek. Objek adalah instance dari class.</p>
          
          <strong>Contoh Code:</strong>
          <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
// Membuat class Pelajar
class Pelajar {
    // Class kosong
}

// Membuat objek dari class Pelajar
$andi = new Pelajar();

echo "Objek berhasil dibuat!";
?&gt;
          </pre>

          <strong>Output:</strong>
          <div class="alert alert-success">
            Objek berhasil dibuat!
          </div>

          <strong>Konsep Penting:</strong>
          <ul>
            <li><strong>Class:</strong> Template atau cetak biru untuk membuat objek</li>
            <li><strong>Object:</strong> Instance konkret dari sebuah class</li>
            <li><strong>new:</strong> Keyword untuk membuat objek baru dari class</li>
          </ul>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Kegiatan Praktikum 2: Properti dan Metode -->
<div class="modal fade" id="modalPraktikum2" tabindex="-1" aria-labelledby="modalPraktikum2Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalPraktikum2Label">Properti dan Metode</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="px-3 pt-3">
          <strong>Penjelasan:</strong>
          <p>Properti adalah variabel yang dimiliki oleh class. Metode adalah fungsi yang dimiliki oleh class.</p>
          
          <strong>Langkah 1: Menambahkan Properti</strong>
          <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
class Pelajar {
    public $nama;
    public $umur;
    public $kelas;
}
?&gt;
          </pre>

          <strong>Langkah 2: Menambahkan Metode</strong>
          <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
class Pelajar {
    public $nama;
    public $umur;
    public $kelas;

    public function perkenalan() {
        echo "Halo, nama saya " . $this-&gt;nama . 
             ". Saya berumur " . $this-&gt;umur . 
             " tahun dan saat ini saya duduk di kelas " . 
             $this-&gt;kelas . ".&lt;br&gt;";
    }
}
?&gt;
          </pre>

          <strong>Konsep Penting:</strong>
          <ul>
            <li><strong>public:</strong> Access modifier yang memungkinkan akses dari luar class</li>
            <li><strong>$this:</strong> Merujuk pada objek saat ini</li>
            <li><strong>Properti:</strong> Menyimpan data/state dari objek</li>
            <li><strong>Metode:</strong> Mendefinisikan behavior/tingkah laku objek</li>
          </ul>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Kegiatan Praktikum 3: Implementasi Lengkap -->
<div class="modal fade" id="modalPraktikum3" tabindex="-1" aria-labelledby="modalPraktikum3Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title" id="modalPraktikum3Label">Implementasi Lengkap</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="px-3 pt-3">
          <strong>Contoh Code Lengkap:</strong>
          <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
class Pelajar {
    public $nama;
    public $umur;
    public $kelas;

    public function perkenalan() {
        echo "Halo, nama saya " . $this-&gt;nama . 
             ". Saya berumur " . $this-&gt;umur . 
             " tahun dan saat ini saya duduk di kelas " . 
             $this-&gt;kelas . ".&lt;br&gt;";
    }
}

// Membuat objek dan mengisi properti
$andi = new Pelajar();
$andi-&gt;nama = "Andi";
$andi-&gt;umur = 16;
$andi-&gt;kelas = "10A";

// Memanggil metode
$andi-&gt;perkenalan();
?&gt;
          </pre>

          <strong>Output:</strong>
          <div class="alert alert-info">
            Halo, nama saya Andi. Saya berumur 16 tahun dan saat ini saya duduk di kelas 10A.
          </div>

          <strong>Penjelasan Alur:</strong>
          <ol>
            <li>Mendefinisikan class <code>Pelajar</code> dengan 3 properti dan 1 metode</li>
            <li>Membuat objek <code>$andi</code> dari class <code>Pelajar</code></li>
            <li>Mengisi nilai properti menggunakan operator <code>-&gt;</code></li>
            <li>Memanggil metode <code>perkenalan()</code> untuk menampilkan data</li>
          </ol>

          <strong>Catatan Penting:</strong>
          <ul>
            <li><code>$this</code> digunakan untuk mengakses properti dan metode dalam class yang sama</li>
            <li>Operator <code>-&gt;</code> digunakan untuk mengakses properti atau metode dari objek</li>
            <li><code>public</code> berarti properti/metode dapat diakses dari luar class</li>
          </ul>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Bagian Tugas Latihan -->
<div class="container mb-3">
  <h2 class="text-left my-2">Tugas Latihan</h2>
</div>

<div class="container mb-5">
  <div class="row text-center">

    <!-- Card Tugas Latihan Gabungan -->
    <div class="col-md-12 mb-4">
      <div class="card" style="width: 40%;">
        <a href="#carouselTugasGabungan" data-bs-toggle="modal" data-bs-target="#carouselTugasGabungan">
          <img src="<?= base_url('assets/img/ssFormLogin1.png'); ?>" class="card-img-top" alt="Tugas Latihan" style="height: 200px; object-fit: cover; cursor: pointer;">
        </a>
        <div class="card-body">
          <h5 class="card-title">Tugas Latihan Class Persegi</h5>
          <p class="card-text">Implementasi lengkap: Membuat Class, Objek, dan Constructor</p>
          <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalTugasLatihan">Lihat Semua Soal & Jawaban</button>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Modal Carousel Tugas Latihan Gabungan -->
<div class="modal fade" id="carouselTugasGabungan" tabindex="-1" aria-labelledby="carouselTugasGabunganLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div id="carouselTugasGabunganSlides" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#carouselTugasGabunganSlides" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#carouselTugasGabunganSlides" data-bs-slide-to="1" aria-label="Slide 2"></button>
          <button type="button" data-bs-target="#carouselTugasGabunganSlides" data-bs-slide-to="2" aria-label="Slide 3"></button>
          <button type="button" data-bs-target="#carouselTugasGabunganSlides" data-bs-slide-to="3" aria-label="Slide 4"></button>
          <button type="button" data-bs-target="#carouselTugasGabunganSlides" data-bs-slide-to="4" aria-label="Slide 5"></button>
          <button type="button" data-bs-target="#carouselTugasGabunganSlides" data-bs-slide-to="5" aria-label="Slide 6"></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="<?= base_url('assets/img/ssFormLogin1.png'); ?>" class="d-block w-100" alt="Image 1" style="height: 600px; object-fit: contain;">
          </div>
          <div class="carousel-item">
            <img src="<?= base_url('assets/img/ssFormLogin2.png'); ?>" class="d-block w-100" alt="Image 2" style="height: 600px; object-fit: contain;">
          </div>
          <div class="carousel-item">
            <img src="<?= base_url('assets/img/ssFormLogin3.png'); ?>" class="d-block w-100" alt="Image 3" style="height: 600px; object-fit: contain;">
          </div>
          <div class="carousel-item">
            <img src="<?= base_url('assets/img/ssFormLogin4.png'); ?>" class="d-block w-100" alt="Image 4" style="height: 600px; object-fit: contain;">
          </div>
          <div class="carousel-item">
            <img src="<?= base_url('assets/img/ssFormRegister1.png'); ?>" class="d-block w-100" alt="Image 5" style="height: 600px; object-fit: contain;">
          </div>
          <div class="carousel-item">
            <img src="<?= base_url('assets/img/ssFormRegister2.png'); ?>" class="d-block w-100" alt="Image 6" style="height: 600px; object-fit: contain;">
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselTugasGabunganSlides" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselTugasGabunganSlides" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tugas Latihan Gabungan -->
<div class="modal fade" id="modalTugasLatihan" tabindex="-1" aria-labelledby="modalTugasLatihanLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title" id="modalTugasLatihanLabel">Tugas Latihan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="px-3 pt-3">
          
          <!-- Tugas Latihan 1 -->
          <strong>Tugas Latihan 1: Membuat Class Buku dengan Properti dan Metode</strong>
          <p class="mt-2"><strong>Soal:</strong><br>Buatlah class dengan nama "Buku" dengan properti "judul" dan "penulis". Tambahkan metode "cetakInfo" yang akan mencetak judul dan penulis buku tersebut.</p>

          <strong>Contoh Jawaban:</strong>
          <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
// Membuat class Buku
class Buku {
    public $judul;
    public $penulis;

    // Metode untuk mencetak informasi buku
    public function cetakInfo() {
        echo "Judul Buku: " . $this-&gt;judul . "&lt;br&gt;";
        echo "Penulis: " . $this-&gt;penulis . "&lt;br&gt;";
    }
}
?&gt;
          </pre>

          <strong>Penjelasan:</strong>
          <ul>
            <li>Class <code>Buku</code> memiliki 2 properti: <code>$judul</code> dan <code>$penulis</code></li>
            <li>Metode <code>cetakInfo()</code> menampilkan informasi buku</li>
            <li>Menggunakan <code>$this</code> untuk mengakses properti dalam class</li>
          </ul>

          <hr class="my-4">

          <!-- Tugas Latihan 2 -->
          <strong>Tugas Latihan 2: Implementasi Objek dan Pemanggilan Metode</strong>
          <p class="mt-2"><strong>Soal:</strong><br>Instansiasi objek dari class "Buku", berikan nilai pada properti, dan panggil metode "cetakInfo".</p>

          <strong>Contoh Jawaban:</strong>
          <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
// Membuat objek pertama
$buku1 = new Buku();
$buku1-&gt;judul = "Pemrograman PHP";
$buku1-&gt;penulis = "John Doe";

// Memanggil metode cetakInfo
echo "&lt;strong&gt;Buku Pertama:&lt;/strong&gt;&lt;br&gt;";
$buku1-&gt;cetakInfo();

echo "&lt;br&gt;";

// Membuat objek kedua
$buku2 = new Buku();
$buku2-&gt;judul = "Belajar CodeIgniter 3";
$buku2-&gt;penulis = "Jane Smith";
$buku2-&gt;cetakInfo();
?&gt;
          </pre>

          <strong>Output:</strong>
          <div class="alert alert-warning">
            <strong>Buku Pertama:</strong><br>
            Judul Buku: Pemrograman PHP<br>
            Penulis: John Doe<br><br>
            <strong>Buku Kedua:</strong><br>
            Judul Buku: Belajar CodeIgniter 3<br>
            Penulis: Jane Smith
          </div>

          <strong>Penjelasan:</strong>
          <ul>
            <li>Membuat 2 objek berbeda (<code>$buku1</code> dan <code>$buku2</code>) dari class yang sama</li>
            <li>Setiap objek memiliki data yang independen</li>
            <li>Operator <code>-&gt;</code> digunakan untuk mengakses properti dan metode</li>
            <li>Setiap objek dapat memanggil metode <code>cetakInfo()</code> dengan datanya sendiri</li>
          </ul>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Bagian PDF Tugas -->
<div class="container mb-3" style="margin-top: 40px;">
  <h2 class="text-left my-2">PDF Tugas</h2>
</div>

<div class="container mb-5">
  <div class="row text-left">
    <div class="mb-3">
      <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#pdfTugas">
        <i class="fas fa-file-pdf"></i> Tugas 7 - Form Login Dan Register
      </button>
    </div>
  </div>
</div>

<!-- Modal for Displaying PDF -->
<div class="modal fade" id="pdfTugas" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Tugas 7 - Form Login Dan Register</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <iframe src="<?= base_url('assets/img/modul1-2-PBO-AisySyarah-011 (1).pdf'); ?>" width="100%" height="500px" frameborder="0"></iframe>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Understood</button>
      </div>
    </div>
  </div>
</div>

<!-- Footer Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>