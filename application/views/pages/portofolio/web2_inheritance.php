<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/stylePortfolioArray.css'); ?>">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>

<!-- Bagian Header terpusat di tengah (100vh) -->
<div class="container d-flex flex-column justify-content-center align-items-center" style="height: 100vh;">
  <div class="text-center">
    <h1 class="display-3 mb-4">Pewarisan (Inheritance)</h1>
    <h3 class="mb-4">Konsep OOP PHP</h3>
    <figure>
      <blockquote class="blockquote">
        <p>Inheritance adalah konsep dalam OOP yang memungkinkan sebuah class (subclass) mewarisi properti dan metode dari class lain (superclass). Ini memungkinkan code reuse dan hierarki class yang terstruktur.</p>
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

    <!-- Card 1: Membuat Superclass -->
    <div class="col-md-4 mb-4">
      <div class="card" style="width: 100%;">
        <div class="card-body">
          <i class="fas fa-layer-group fa-3x mb-3 text-primary"></i>
          <h5 class="card-title">Membuat Superclass</h5>
          <p class="card-text">Membuat class Hewan sebagai parent class</p>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPraktikum1">Lihat Detail</button>
        </div>
      </div>
    </div>

    <!-- Card 2: Membuat Subclass -->
    <div class="col-md-4 mb-4">
      <div class="card" style="width: 100%;">
        <div class="card-body">
          <i class="fas fa-sitemap fa-3x mb-3 text-success"></i>
          <h5 class="card-title">Membuat Subclass</h5>
          <p class="card-text">Class Kucing yang mewarisi dari Hewan dengan overriding</p>
          <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalPraktikum2">Lihat Detail</button>
        </div>
      </div>
    </div>

    <!-- Card 3: Testing -->
    <div class="col-md-4 mb-4">
      <div class="card" style="width: 100%;">
        <div class="card-body">
          <i class="fas fa-vial fa-3x mb-3 text-info"></i>
          <h5 class="card-title">Melakukan Testing</h5>
          <p class="card-text">Implementasi dan testing inheritance</p>
          <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modalPraktikum3">Lihat Detail</button>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Modal Praktikum 1: Membuat Superclass -->
<div class="modal fade" id="modalPraktikum1" tabindex="-1" aria-labelledby="modalPraktikum1Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalPraktikum1Label">Membuat Superclass (Parent Class)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="px-3 pt-3">
          <strong>Tujuan:</strong>
          <p>Membuat superclass sebagai class induk yang akan diwariskan ke subclass</p>
          
          <strong>File: Hewan.php</strong>
          <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
class Hewan {
    public $jenis;

    public function __construct($jenis) {
        $this-&gt;jenis = $jenis;
    }

    public function suara() {
        return "Suara hewan ini adalah...";
    }
}
?&gt;
          </pre>

          <strong>Penjelasan:</strong>
          <ul>
            <li><strong>Superclass/Parent Class:</strong> Class Hewan adalah class induk</li>
            <li><strong>Properti $jenis:</strong> Menyimpan jenis hewan</li>
            <li><strong>Constructor:</strong> Menginisialisasi properti jenis saat objek dibuat</li>
            <li><strong>Metode suara():</strong> Metode dasar yang bisa di-override oleh subclass</li>
          </ul>

          <div class="alert alert-primary mt-3">
            <strong><i class="fas fa-info-circle"></i> Catatan:</strong><br>
            Superclass adalah class yang menjadi dasar/induk dari class lain. Properti dan metode di superclass dapat diwariskan ke subclass.
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Praktikum 2: Membuat Subclass -->
<div class="modal fade" id="modalPraktikum2" tabindex="-1" aria-labelledby="modalPraktikum2Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalPraktikum2Label">Membuat Subclass (Child Class)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="px-3 pt-3">
          <strong>Tujuan:</strong>
          <p>Membuat subclass yang mewarisi dari superclass dengan konsep overriding dan keyword parent</p>
          
          <strong>File: Kucing.php</strong>
          <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
require_once "Hewan.php";

class Kucing extends Hewan {
    
    // Overriding Metode suara
    public function suara() {
        return "Meong!";
    }

    // Menggunakan keyword parent
    public function deskripsi() {
        return "Ini adalah jenis " . $this-&gt;jenis . 
               " dan bersuara: " . parent::suara();
    }
}
?&gt;
          </pre>

          <strong>Konsep Penting:</strong>
          <ul>
            <li><strong>extends:</strong> Keyword untuk mewarisi class (Kucing mewarisi Hewan)</li>
            <li><strong>require_once:</strong> Memuat file Hewan.php agar bisa digunakan</li>
            <li><strong>Overriding:</strong> Metode suara() di-override untuk mengubah perilaku</li>
            <li><strong>parent::</strong> Mengakses metode dari superclass</li>
            <li><strong>$this-&gt;jenis:</strong> Properti yang diwariskan dari class Hewan</li>
          </ul>

          <div class="alert alert-success mt-3">
            <strong><i class="fas fa-lightbulb"></i> Overriding:</strong><br>
            Overriding adalah proses mengganti implementasi metode yang diwarisi dari parent class dengan implementasi baru di child class.
          </div>

          <div class="alert alert-info mt-3">
            <strong><i class="fas fa-code"></i> Keyword parent::</strong><br>
            Digunakan untuk mengakses metode atau properti dari parent class. Sangat berguna ketika kita ingin menggunakan fungsi asli dari parent class meskipun sudah di-override.
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Praktikum 3: Testing -->
<div class="modal fade" id="modalPraktikum3" tabindex="-1" aria-labelledby="modalPraktikum3Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title" id="modalPraktikum3Label">Melakukan Testing</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="px-3 pt-3">
          <strong>Tujuan:</strong>
          <p>Menguji implementasi inheritance, overriding, dan penggunaan keyword parent</p>
          
          <strong>File: index.php</strong>
          <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
require_once "Kucing.php";

$kucingAnggora = new Kucing("Anggora");

echo $kucingAnggora-&gt;suara(); 
// Output: "Meong!"

echo "&lt;br&gt;";

echo $kucingAnggora-&gt;deskripsi(); 
// Output: "Ini adalah jenis Anggora dan bersuara: Suara hewan ini adalah..."
?&gt;
          </pre>

          <strong>Output:</strong>
          <div class="alert alert-info">
            Meong!<br>
            Ini adalah jenis Anggora dan bersuara: Suara hewan ini adalah...
          </div>

          <strong>Penjelasan Output:</strong>
          <ul>
            <li><strong>Baris 1:</strong> Memanggil metode suara() yang sudah di-override, menghasilkan "Meong!"</li>
            <li><strong>Baris 2:</strong> Metode deskripsi() menggunakan:
              <ul>
                <li><code>$this-&gt;jenis</code> → Properti yang diwariskan dari Hewan</li>
                <li><code>parent::suara()</code> → Memanggil metode suara() dari class Hewan (bukan yang di-override)</li>
              </ul>
            </li>
          </ul>

          <strong>Alur Inheritance:</strong>
          <div class="bg-light p-3 rounded mt-3">
            <pre style="font-family: monospace;">
┌─────────────────────┐
│   Class Hewan       │ ← Superclass/Parent
│  - $jenis           │
│  - suara()          │
└──────────┬──────────┘
           │ extends
           ↓
┌─────────────────────┐
│   Class Kucing      │ ← Subclass/Child
│  - suara() override │
│  - deskripsi()      │
└─────────────────────┘
            </pre>
          </div>

          <div class="alert alert-warning mt-3">
            <strong><i class="fas fa-star"></i> Keuntungan Inheritance:</strong>
            <ul class="mb-0">
              <li>✓ Code reuse - tidak perlu menulis ulang kode yang sama</li>
              <li>✓ Hierarki class yang terstruktur</li>
              <li>✓ Mudah untuk extend dan modifikasi</li>
              <li>✓ Polymorphism - objek child bisa diperlakukan sebagai objek parent</li>
            </ul>
          </div>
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
      <div class="card" style="width: 100%; margin: 0 auto;">
        <a href="#carouselTugasGabungan" data-bs-toggle="modal" data-bs-target="#carouselTugasGabungan">
          <img src="<?= base_url('assets/img/ssFormLogin1.png'); ?>" class="card-img-top" alt="Tugas Latihan" style="height: 250px; object-fit: cover; cursor: pointer;">
        </a>
        <div class="card-body">
          <h5 class="card-title">Tugas Latihan: Inheritance Mobil & MobilSport</h5>
          <p class="card-text">Implementasi konsep Inheritance, Overriding, dan Keyword Parent</p>
          <button class="btn btn-warning btn-lg" data-bs-toggle="modal" data-bs-target="#modalTugasGabungan">Lihat Semua Soal & Jawaban</button>
        </div>
      </div>
    </div>

    <!-- Modal Carousel Tugas Gabungan -->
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

  </div>
</div>

<!-- Modal Tugas Gabungan -->
<div class="modal fade" id="modalTugasGabungan" tabindex="-1" aria-labelledby="modalTugasGabunganLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title" id="modalTugasGabunganLabel">Tugas Latihan: Inheritance</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
        <div class="px-3 pt-3">
          
          <!-- Tugas 1 & 2 -->
          <div class="mb-5">
            <h4 class="text-primary mb-3"><i class="fas fa-car"></i> Tugas 1 & 2: Class Mobil dan MobilSport</h4>
            <strong>Soal:</strong>
            <ol>
              <li>Buatlah kelas Mobil dengan metode berjalan() dan berhenti()</li>
              <li>Kemudian buat subclass MobilSport yang melakukan overriding metode berjalan()</li>
            </ol>

            <strong>File: Mobil.php (Superclass)</strong>
            <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
class Mobil {
    public $merk;
    public $warna;

    public function __construct($merk, $warna) {
        $this-&gt;merk = $merk;
        $this-&gt;warna = $warna;
    }

    public function berjalan() {
        return "Mobil " . $this-&gt;merk . " sedang berjalan dengan kecepatan normal.";
    }

    public function berhenti() {
        return "Mobil " . $this-&gt;merk . " berhenti.";
    }
}
?&gt;
            </pre>

            <strong>File: MobilSport.php (Subclass dengan Overriding)</strong>
            <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
require_once "Mobil.php";

class MobilSport extends Mobil {
    public $turbo;

    public function __construct($merk, $warna, $turbo = true) {
        parent::__construct($merk, $warna);
        $this-&gt;turbo = $turbo;
    }

    // Overriding metode berjalan
    public function berjalan() {
        if ($this-&gt;turbo) {
            return "Mobil sport " . $this-&gt;merk . 
                   " melaju dengan kecepatan tinggi! 🏎️💨";
        }
        return parent::berjalan();
    }
}
?&gt;
            </pre>

            <strong>Penjelasan:</strong>
            <ul>
              <li><strong>Class Mobil:</strong> Parent class dengan metode dasar berjalan() dan berhenti()</li>
              <li><strong>Class MobilSport:</strong> Child class yang mewarisi Mobil</li>
              <li><strong>Overriding:</strong> Metode berjalan() di-override untuk kecepatan tinggi</li>
              <li><strong>Properti tambahan:</strong> $turbo khusus untuk MobilSport</li>
            </ul>
          </div>

          <hr class="my-4">

          <!-- Tugas 3 -->
          <div class="mb-5">
            <h4 class="text-success mb-3"><i class="fas fa-code-branch"></i> Tugas 3: Menggunakan Keyword Parent</h4>
            <strong>Soal:</strong>
            <p>Dalam subclass MobilSport, gunakan keyword parent untuk memanggil metode berjalan dari superclass Mobil.</p>

            <strong>File: MobilSport.php (Menggunakan parent::)</strong>
            <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
require_once "Mobil.php";

class MobilSport extends Mobil {
    public $turbo;

    public function __construct($merk, $warna, $turbo = true) {
        // Memanggil constructor parent
        parent::__construct($merk, $warna);
        $this-&gt;turbo = $turbo;
    }

    public function berjalan() {
        if ($this-&gt;turbo) {
            return "Mobil sport " . $this-&gt;merk . 
                   " melaju dengan kecepatan tinggi! 🏎️💨";
        }
        // Memanggil metode berjalan() dari parent
        return parent::berjalan();
    }

    // Metode baru yang menggunakan parent
    public function infoLengkap() {
        $info = parent::berjalan(); // Panggil metode parent
        $info .= "\nDitambah dengan fitur turbo untuk performa maksimal!";
        return $info;
    }
}
?&gt;
            </pre>

            <strong>Testing: index.php</strong>
            <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
require_once "MobilSport.php";

// Test MobilSport dengan turbo
$ferrari = new MobilSport("Ferrari", "Merah", true);
echo $ferrari-&gt;berjalan();
echo "&lt;br&gt;";
echo $ferrari-&gt;berhenti();
echo "&lt;br&gt;&lt;br&gt;";

// Test tanpa turbo (menggunakan parent::berjalan())
$porsche = new MobilSport("Porsche", "Hitam", false);
echo $porsche-&gt;berjalan();
echo "&lt;br&gt;&lt;br&gt;";

// Test metode infoLengkap
echo $ferrari-&gt;infoLengkap();
?&gt;
            </pre>

            <strong>Output:</strong>
            <div class="alert alert-success">
              Mobil sport Ferrari melaju dengan kecepatan tinggi! 🏎️💨<br>
              Mobil Ferrari berhenti.<br><br>
              Mobil Porsche sedang berjalan dengan kecepatan normal.<br><br>
              Mobil Porsche sedang berjalan dengan kecepatan normal.<br>
              Ditambah dengan fitur turbo untuk performa maksimal!
            </div>

            <strong>Penggunaan parent:: :</strong>
            <ul>
              <li><code>parent::__construct()</code> - Memanggil constructor dari class Mobil</li>
              <li><code>parent::berjalan()</code> - Memanggil metode berjalan() original dari Mobil</li>
              <li>Berguna saat kita ingin menggunakan fungsi parent meski sudah di-override</li>
            </ul>
          </div>

          <hr class="my-4">

          <!-- Tugas 4 -->
          <div class="mb-4">
            <h4 class="text-info mb-3"><i class="fas fa-project-diagram"></i> Tugas 4: Implementasi Inheritance Lainnya</h4>
            <strong>Soal:</strong>
            <p>Ciptakan kelas lainnya dan coba implementasikan konsep inheritance. Diskusikan mengapa Anda memilih struktur pewarisan tersebut.</p>

            <strong>Contoh Implementasi: Sistem Kendaraan</strong>
            <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
// File: Kendaraan.php (Superclass)
class Kendaraan {
    public $merk;
    public $tahun;

    public function __construct($merk, $tahun) {
        $this-&gt;merk = $merk;
        $this-&gt;tahun = $tahun;
    }

    public function info() {
        return "Kendaraan: " . $this-&gt;merk . " (" . $this-&gt;tahun . ")";
    }
}

// File: Motor.php (Subclass 1)
class Motor extends Kendaraan {
    public $tipeHandlebar;

    public function __construct($merk, $tahun, $tipeHandlebar) {
        parent::__construct($merk, $tahun);
        $this-&gt;tipeHandlebar = $tipeHandlebar;
    }

    public function info() {
        return parent::info() . " - Motor dengan handlebar: " . 
               $this-&gt;tipeHandlebar;
    }
}

// File: Truk.php (Subclass 2)
class Truk extends Kendaraan {
    public $kapasitasMuatan;

    public function __construct($merk, $tahun, $kapasitasMuatan) {
        parent::__construct($merk, $tahun);
        $this-&gt;kapasitasMuatan = $kapasitasMuatan;
    }

    public function info() {
        return parent::info() . " - Truk dengan kapasitas: " . 
               $this-&gt;kapasitasMuatan . " ton";
    }
}
?&gt;
            </pre>

            <strong>Testing:</strong>
            <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
$yamaha = new Motor("Yamaha R15", 2023, "Sport");
echo $yamaha-&gt;info();
echo "&lt;br&gt;";

$hino = new Truk("Hino Dutro", 2022, 5);
echo $hino-&gt;info();
?&gt;
            </pre>

            <strong>Output:</strong>
            <div class="alert alert-info">
              Kendaraan: Yamaha R15 (2023) - Motor dengan handlebar: Sport<br>
              Kendaraan: Hino Dutro (2022) - Truk dengan kapasitas: 5 ton
            </div>

            <strong>Alasan Struktur Pewarisan:</strong>
            <div class="bg-light p-3 rounded mt-3">
              <strong>Hierarki:</strong>
              <pre style="font-family: monospace;">
        Kendaraan (Parent)
            ├── Mobil
            │   └── MobilSport
            ├── Motor
            └── Truk
              </pre>
              
              <strong>Keputusan Desain:</strong>
              <ul>
                <li>✓ <strong>Kendaraan</strong> sebagai superclass karena semua kendaraan punya merk dan tahun</li>
                <li>✓ <strong>Mobil, Motor, Truk</strong> sebagai subclass karena punya karakteristik spesifik</li>
                <li>✓ <strong>MobilSport</strong> extends Mobil karena merupakan jenis mobil khusus</li>
                <li>✓ Menggunakan <strong>parent::</strong> untuk memperluas fungsi, bukan mengganti total</li>
                <li>✓ Setiap level inheritance menambahkan properti/metode spesifik</li>
              </ul>
            </div>
          </div>

          <div class="alert alert-warning mt-4">
            <strong><i class="fas fa-lightbulb"></i> Prinsip Inheritance yang Baik:</strong>
            <ul class="mb-0">
              <li><strong>IS-A Relationship:</strong> MobilSport IS-A Mobil, Mobil IS-A Kendaraan</li>
              <li><strong>Code Reuse:</strong> Properti umum di parent, spesifik di child</li>
              <li><strong>Extensibility:</strong> Mudah menambah subclass baru tanpa ubah parent</li>
              <li><strong>Override Wisely:</strong> Override hanya jika benar-benar perlu perilaku berbeda</li>
              <li><strong>Use parent::</strong> Ketika ingin extend, bukan replace fungsi parent</li>
            </ul>
          </div>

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
        <iframe src="<?= base_url('assets/img/Tugas7_AisySyarah_011.pdf'); ?>" width="100%" height="500px" frameborder="0"></iframe>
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