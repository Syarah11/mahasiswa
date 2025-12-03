<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/stylePortfolioArray.css'); ?>">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>

<!-- Bagian Header terpusat di tengah (100vh) -->
<div class="container d-flex flex-column justify-content-center align-items-center" style="height: 100vh;">
  <div class="text-center">
    <h1 class="display-3 mb-4">Dasar PBO PHP</h1>
    <h3 class="mb-4">Pemrograman Berbasis Objek</h3>
    <figure>
      <blockquote class="blockquote">
        <p>Pemrograman Berbasis Objek (PBO) adalah paradigma pemrograman yang menggunakan konsep objek, class, properti, metode, constructor, dan keyword this untuk membuat program yang terstruktur dan mudah dipelihara.</p>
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

    <!-- Card 1: Pembuatan Kelas & Metode -->
    <div class="col-md-4 mb-4">
      <div class="card" style="width: 100%;">
        <div class="card-body">
          <i class="fas fa-user-graduate fa-3x mb-3 text-primary"></i>
          <h5 class="card-title">Kelas & Metode</h5>
          <p class="card-text">Membuat class Mahasiswa dengan properti dan metode cetakData</p>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPraktikum1">Lihat Detail</button>
        </div>
      </div>
    </div>

    <!-- Card 2: Membuat Objek -->
    <div class="col-md-4 mb-4">
      <div class="card" style="width: 100%;">
        <div class="card-body">
          <i class="fas fa-object-group fa-3x mb-3 text-success"></i>
          <h5 class="card-title">Membuat Objek</h5>
          <p class="card-text">Instansiasi objek dan mengatur properti</p>
          <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalPraktikum2">Lihat Detail</button>
        </div>
      </div>
    </div>

    <!-- Card 3: Constructor & this -->
    <div class="col-md-4 mb-4">
      <div class="card" style="width: 100%;">
        <div class="card-body">
          <i class="fas fa-cogs fa-3x mb-3 text-info"></i>
          <h5 class="card-title">Constructor & this</h5>
          <p class="card-text">Menggunakan constructor dan keyword this</p>
          <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modalPraktikum3">Lihat Detail</button>
        </div>
      </div>
    </div>

    <!-- Card 4: Contoh Persegi -->
    <div class="col-md-12 mb-4">
      <div class="card" style="width: 100%;">
        <div class="card-body">
          <i class="fas fa-square fa-3x mb-3 text-warning"></i>
          <h5 class="card-title">Contoh: Class Persegi</h5>
          <p class="card-text">Implementasi lengkap dengan perhitungan luas dan keliling</p>
          <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalPraktikum4">Lihat Detail</button>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Modal Praktikum 1: Pembuatan Kelas & Metode -->
<div class="modal fade" id="modalPraktikum1" tabindex="-1" aria-labelledby="modalPraktikum1Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalPraktikum1Label">Pembuatan Kelas & Menambahkan Metode</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="px-3 pt-3">
          <strong>Tujuan:</strong>
          <ul>
            <li>Membuat kelas Mahasiswa dengan properti nama, nim, dan jurusan</li>
            <li>Menambahkan metode cetakData yang mencetak informasi mahasiswa</li>
          </ul>
          
          <strong>Contoh Code:</strong>
          <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
class Mahasiswa {
    public $nama;
    public $nim;
    public $jurusan;

    public function cetakData() {
        echo "Nama: " . $this-&gt;nama . "&lt;br&gt;";
        echo "NIM: " . $this-&gt;nim . "&lt;br&gt;";
        echo "Jurusan: " . $this-&gt;jurusan . "&lt;br&gt;";
    }
}
?&gt;
          </pre>

          <strong>Penjelasan:</strong>
          <ul>
            <li><strong>Class Mahasiswa:</strong> Template untuk membuat objek mahasiswa</li>
            <li><strong>Properti public:</strong> nama, nim, jurusan dapat diakses dari luar class</li>
            <li><strong>Metode cetakData():</strong> Fungsi untuk menampilkan data mahasiswa</li>
            <li><strong>$this:</strong> Keyword untuk mengakses properti dalam class yang sama</li>
          </ul>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Praktikum 2: Membuat Objek -->
<div class="modal fade" id="modalPraktikum2" tabindex="-1" aria-labelledby="modalPraktikum2Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalPraktikum2Label">Membuat Objek</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="px-3 pt-3">
          <strong>Tujuan:</strong>
          <p>Membuat objek dari kelas Mahasiswa, atur propertinya, dan panggil metode cetakData</p>
          
          <strong>Contoh Code:</strong>
          <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
// Membuat objek mahasiswa1
$mahasiswa1 = new Mahasiswa();

// Mengatur properti
$mahasiswa1-&gt;nama = "Andi";
$mahasiswa1-&gt;nim = "12345678";
$mahasiswa1-&gt;jurusan = "Sistem Informasi";

// Memanggil metode
$mahasiswa1-&gt;cetakData();
?&gt;
          </pre>

          <strong>Output:</strong>
          <div class="alert alert-success">
            Nama: Andi<br>
            NIM: 12345678<br>
            Jurusan: Sistem Informasi
          </div>

          <strong>Penjelasan Alur:</strong>
          <ol>
            <li><code>new Mahasiswa()</code> - Membuat objek baru dari class Mahasiswa</li>
            <li>Operator <code>-&gt;</code> digunakan untuk mengakses properti objek</li>
            <li>Mengisi nilai pada setiap properti (nama, nim, jurusan)</li>
            <li>Memanggil metode <code>cetakData()</code> untuk menampilkan informasi</li>
          </ol>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Praktikum 3: Constructor & this keyword -->
<div class="modal fade" id="modalPraktikum3" tabindex="-1" aria-labelledby="modalPraktikum3Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title" id="modalPraktikum3Label">Menerapkan Constructor & this keyword</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="px-3 pt-3">
          <strong>Tujuan:</strong>
          <ul>
            <li>Modifikasi kelas Mahasiswa dengan menambahkan constructor</li>
            <li>Menggunakan this keyword untuk mengakses properti</li>
          </ul>
          
          <strong>Contoh Code dengan Constructor:</strong>
          <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
class Mahasiswa {
    public $nama;
    public $nim;
    public $jurusan;

    // Constructor
    public function __construct($nama, $nim, $jurusan) {
        $this-&gt;nama = $nama;
        $this-&gt;nim = $nim;
        $this-&gt;jurusan = $jurusan;
    }

    public function cetakData() {
        echo "Nama: " . $this-&gt;nama . "&lt;br&gt;";
        echo "NIM: " . $this-&gt;nim . "&lt;br&gt;";
        echo "Jurusan: " . $this-&gt;jurusan . "&lt;br&gt;";
    }
}

// Membuat objek dengan constructor
$mahasiswa2 = new Mahasiswa("Budi", "87654321", "Sistem Informasi");
$mahasiswa2-&gt;cetakData();
?&gt;
          </pre>

          <strong>Output:</strong>
          <div class="alert alert-info">
            Nama: Budi<br>
            NIM: 87654321<br>
            Jurusan: Sistem Informasi
          </div>

          <strong>Konsep Penting:</strong>
          <ul>
            <li><strong>__construct():</strong> Method khusus yang otomatis dipanggil saat objek dibuat</li>
            <li><strong>$this:</strong> Merujuk pada objek saat ini (current object)</li>
            <li><strong>Parameter Constructor:</strong> Memudahkan inisialisasi properti saat membuat objek</li>
            <li><strong>Keuntungan:</strong> Lebih efisien dan kode lebih singkat</li>
          </ul>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Praktikum 4: Contoh Class Persegi -->
<div class="modal fade" id="modalPraktikum4" tabindex="-1" aria-labelledby="modalPraktikum4Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title" id="modalPraktikum4Label">Contoh Source: Class Persegi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="px-3 pt-3">
          <strong>Implementasi Lengkap Class Persegi:</strong>
          
          <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
class Persegi {
    public $panjang;
    public $lebar;

    // Constructor
    public function __construct($panjang, $lebar) {
        $this-&gt;panjang = $panjang;
        $this-&gt;lebar = $lebar;
    }

    // Metode menghitung luas
    public function hitungLuas() {
        return $this-&gt;panjang * $this-&gt;lebar;
    }

    // Metode menghitung keliling
    public function hitungKeliling() {
        return 2 * ($this-&gt;panjang + $this-&gt;lebar);
    }
}

// Membuat objek persegi
$persegi1 = new Persegi(10, 5);

// Menampilkan hasil
echo "Luas Persegi: " . $persegi1-&gt;hitungLuas() . "&lt;br&gt;";
echo "Keliling Persegi: " . $persegi1-&gt;hitungKeliling() . "&lt;br&gt;";
?&gt;
          </pre>

          <strong>Output:</strong>
          <div class="alert alert-warning">
            Luas Persegi: 50<br>
            Keliling Persegi: 30
          </div>

          <strong>Penjelasan Detail:</strong>
          <ul>
            <li><strong>Properti:</strong> <code>$panjang</code> dan <code>$lebar</code> menyimpan dimensi persegi</li>
            <li><strong>Constructor:</strong> Langsung menerima panjang dan lebar saat objek dibuat</li>
            <li><strong>hitungLuas():</strong> Menghitung luas = panjang × lebar</li>
            <li><strong>hitungKeliling():</strong> Menghitung keliling = 2 × (panjang + lebar)</li>
            <li><strong>return:</strong> Metode mengembalikan nilai hasil perhitungan</li>
          </ul>

          <strong>Keunggulan Menggunakan OOP:</strong>
          <ul>
            <li>✓ Kode lebih terorganisir dan mudah dipahami</li>
            <li>✓ Mudah membuat banyak objek dengan properti berbeda</li>
            <li>✓ Metode dapat digunakan ulang untuk setiap objek</li>
            <li>✓ Maintenance kode lebih mudah</li>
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
      <div class="card" style="width: 50%;">
        <a href="#carouselTugasGabungan" data-bs-toggle="modal" data-bs-target="#carouselTugasGabungan">
          <img src="<?= base_url('assets/img/OOPPHP.png'); ?>" class="card-img-top" alt="Tugas Latihan" style="height: 250px; object-fit: cover; cursor: pointer;">
        </a>
        <div class="card-body">
          <h5 class="card-title">Tugas Latihan Class Persegi</h5>
          <p class="card-text">Implementasi lengkap: Membuat Class, Objek, dan Constructor</p>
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
        <h5 class="modal-title" id="modalTugasGabunganLabel">Tugas Latihan: Class Persegi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
        <div class="px-3 pt-3">
          
          <!-- Tugas 1 -->
          <div class="mb-5">
            <h4 class="text-primary mb-3"><i class="fas fa-file-code"></i> Tugas 1: Membuat Class Persegi</h4>
            <strong>Soal:</strong>
            <p>Buatlah class Persegi dengan properti panjang dan lebar. Tambahkan metode untuk menghitung luas dan keliling persegi tersebut.</p>

            <strong>Jawaban:</strong>
            <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
class Persegi {
    public $panjang;
    public $lebar;

    // Metode menghitung luas
    public function hitungLuas() {
        return $this-&gt;panjang * $this-&gt;lebar;
    }

    // Metode menghitung keliling
    public function hitungKeliling() {
        return 2 * ($this-&gt;panjang + $this-&gt;lebar);
    }
}
?&gt;
            </pre>

            <strong>Penjelasan:</strong>
            <ul>
              <li>Class <code>Persegi</code> memiliki 2 properti: <code>$panjang</code> dan <code>$lebar</code></li>
              <li>Metode <code>hitungLuas()</code> mengembalikan hasil panjang × lebar</li>
              <li>Metode <code>hitungKeliling()</code> mengembalikan hasil 2 × (panjang + lebar)</li>
              <li>Menggunakan <code>return</code> untuk mengembalikan nilai hasil perhitungan</li>
            </ul>
          </div>

          <hr class="my-4">

          <!-- Tugas 2 -->
          <div class="mb-5">
            <h4 class="text-success mb-3"><i class="fas fa-object-group"></i> Tugas 2: Membuat Objek</h4>
            <strong>Soal:</strong>
            <p>Buatlah objek dari class Persegi, atur propertinya, dan tampilkan hasil perhitungan luas dan keliling dengan memanggil metodenya.</p>

            <strong>Jawaban:</strong>
            <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
// Membuat objek persegi
$persegi1 = new Persegi();

// Mengatur properti
$persegi1-&gt;panjang = 10;
$persegi1-&gt;lebar = 5;

// Menampilkan hasil
echo "Panjang: " . $persegi1-&gt;panjang . "&lt;br&gt;";
echo "Lebar: " . $persegi1-&gt;lebar . "&lt;br&gt;";
echo "Luas: " . $persegi1-&gt;hitungLuas() . "&lt;br&gt;";
echo "Keliling: " . $persegi1-&gt;hitungKeliling() . "&lt;br&gt;";
?&gt;
            </pre>

            <strong>Output:</strong>
            <div class="alert alert-success">
              Panjang: 10<br>
              Lebar: 5<br>
              Luas: 50<br>
              Keliling: 30
            </div>

            <strong>Penjelasan:</strong>
            <ul>
              <li>Objek <code>$persegi1</code> dibuat dari class <code>Persegi</code></li>
              <li>Properti diisi manual setelah objek dibuat</li>
              <li>Metode dipanggil menggunakan operator <code>-&gt;</code></li>
            </ul>
          </div>

          <hr class="my-4">

          <!-- Tugas 3 -->
          <div class="mb-4">
            <h4 class="text-info mb-3"><i class="fas fa-cogs"></i> Tugas 3: Modifikasi dengan Constructor</h4>
            <strong>Soal:</strong>
            <p>Modifikasi class Persegi dengan menambahkan constructor yang menerima panjang dan lebar sebagai parameter.</p>

            <strong>Jawaban:</strong>
            <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
class Persegi {
    public $panjang;
    public $lebar;

    // Constructor dengan parameter
    public function __construct($panjang, $lebar) {
        $this-&gt;panjang = $panjang;
        $this-&gt;lebar = $lebar;
    }

    public function hitungLuas() {
        return $this-&gt;panjang * $this-&gt;lebar;
    }

    public function hitungKeliling() {
        return 2 * ($this-&gt;panjang + $this-&gt;lebar);
    }
}

// Membuat objek dengan constructor
$persegi2 = new Persegi(15, 8);

echo "Panjang: " . $persegi2-&gt;panjang . "&lt;br&gt;";
echo "Lebar: " . $persegi2-&gt;lebar . "&lt;br&gt;";
echo "Luas: " . $persegi2-&gt;hitungLuas() . "&lt;br&gt;";
echo "Keliling: " . $persegi2-&gt;hitungKeliling() . "&lt;br&gt;";
?&gt;
            </pre>

            <strong>Output:</strong>
            <div class="alert alert-info">
              Panjang: 15<br>
              Lebar: 8<br>
              Luas: 120<br>
              Keliling: 46
            </div>

            <strong>Penjelasan:</strong>
            <ul>
              <li>Constructor <code>__construct()</code> menerima parameter panjang dan lebar</li>
              <li>Properti langsung diisi saat objek dibuat</li>
              <li>Lebih praktis dan efisien dibanding mengisi properti manual</li>
            </ul>
          </div>

          <div class="alert alert-warning mt-4">
            <strong><i class="fas fa-lightbulb"></i> Perbedaan Utama:</strong>
            <ul class="mb-0">
              <li><strong>Tugas 1:</strong> Mendefinisikan struktur class dengan properti dan metode</li>
              <li><strong>Tugas 2:</strong> Membuat objek dan mengisi properti secara manual</li>
              <li><strong>Tugas 3:</strong> Menggunakan constructor untuk inisialisasi otomatis</li>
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
        <iframe src="<?= base_url('assets/img/MODUL-PEMROGRAMAN-WEB-I.pdf'); ?>" width="100%" height="500px" frameborder="0"></iframe>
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