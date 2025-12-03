<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/stylePortfolioArray.css'); ?>">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>

<!-- Bagian Header terpusat di tengah (100vh) -->
<div class="container d-flex flex-column justify-content-center align-items-center" style="height: 100vh;">
  <div class="text-center">
    <h1 class="display-3 mb-4">MVC Pattern</h1>
    <h3 class="mb-4">Model-View-Controller</h3>
    <figure>
      <blockquote class="blockquote">
        <p>MVC adalah design pattern yang memisahkan aplikasi menjadi tiga komponen utama: Model (data), View (tampilan), dan Controller (logika). Pemisahan ini membuat kode lebih terorganisir, mudah dipelihara, dan scalable.</p>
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

    <!-- Card 1: Membuat Model -->
    <div class="col-md-3 mb-4">
      <div class="card" style="width: 100%;">
        <div class="card-body">
          <i class="fas fa-database fa-3x mb-3 text-primary"></i>
          <h5 class="card-title">Membuat Model</h5>
          <p class="card-text">Mengelola data dan logika database</p>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPraktikum1">Lihat Detail</button>
        </div>
      </div>
    </div>

    <!-- Card 2: Membuat View -->
    <div class="col-md-3 mb-4">
      <div class="card" style="width: 100%;">
        <div class="card-body">
          <i class="fas fa-eye fa-3x mb-3 text-success"></i>
          <h5 class="card-title">Membuat View</h5>
          <p class="card-text">Menampilkan data ke pengguna</p>
          <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalPraktikum2">Lihat Detail</button>
        </div>
      </div>
    </div>

    <!-- Card 3: Membuat Controller -->
    <div class="col-md-3 mb-4">
      <div class="card" style="width: 100%;">
        <div class="card-body">
          <i class="fas fa-cogs fa-3x mb-3 text-info"></i>
          <h5 class="card-title">Membuat Controller</h5>
          <p class="card-text">Mengatur alur aplikasi</p>
          <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modalPraktikum3">Lihat Detail</button>
        </div>
      </div>
    </div>

    <!-- Card 4: Menghubungkan MVC -->
    <div class="col-md-3 mb-4">
      <div class="card" style="width: 100%;">
        <div class="card-body">
          <i class="fas fa-project-diagram fa-3x mb-3 text-warning"></i>
          <h5 class="card-title">Menghubungkan MVC</h5>
          <p class="card-text">Integrasi lengkap MVC</p>
          <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalPraktikum4">Lihat Detail</button>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Modal Praktikum 1: Membuat Model -->
<div class="modal fade" id="modalPraktikum1" tabindex="-1" aria-labelledby="modalPraktikum1Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalPraktikum1Label">Membuat Model</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="px-3 pt-3">
          <strong>Tujuan:</strong>
          <p>Model bertugas mengelola data dan logika bisnis aplikasi, termasuk interaksi dengan database.</p>
          
          <strong>File: application/models/Mahasiswa_model.php</strong>
          <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model {
    
    private $table = 'mahasiswa';

    // Get all data
    public function get_all() {
        return $this-&gt;db-&gt;get($this-&gt;table)-&gt;result();
    }

    // Get data by ID
    public function get_by_id($id) {
        return $this-&gt;db-&gt;get_where($this-&gt;table, ['id' =&gt; $id])-&gt;row();
    }

    // Insert data
    public function insert($data) {
        return $this-&gt;db-&gt;insert($this-&gt;table, $data);
    }

    // Update data
    public function update($id, $data) {
        $this-&gt;db-&gt;where('id', $id);
        return $this-&gt;db-&gt;update($this-&gt;table, $data);
    }

    // Delete data
    public function delete($id) {
        return $this-&gt;db-&gt;delete($this-&gt;table, ['id' =&gt; $id]);
    }
}
?&gt;
          </pre>

          <strong>Penjelasan:</strong>
          <ul>
            <li><strong>extends CI_Model:</strong> Model harus extends dari CI_Model</li>
            <li><strong>$table:</strong> Menyimpan nama tabel database</li>
            <li><strong>get_all():</strong> Mengambil semua data dari tabel</li>
            <li><strong>get_by_id():</strong> Mengambil data berdasarkan ID</li>
            <li><strong>insert():</strong> Menambah data baru</li>
            <li><strong>update():</strong> Mengubah data yang ada</li>
            <li><strong>delete():</strong> Menghapus data</li>
          </ul>

          <div class="alert alert-primary mt-3">
            <strong><i class="fas fa-info-circle"></i> Fungsi Model:</strong><br>
            Model bertanggung jawab untuk semua operasi yang berhubungan dengan database. Model tidak boleh berhubungan langsung dengan View.
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Praktikum 2: Membuat View -->
<div class="modal fade" id="modalPraktikum2" tabindex="-1" aria-labelledby="modalPraktikum2Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalPraktikum2Label">Membuat View</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="px-3 pt-3">
          <strong>Tujuan:</strong>
          <p>View bertugas menampilkan data ke pengguna. View hanya berisi kode HTML dan sedikit PHP untuk menampilkan data.</p>
          
          <strong>File: application/views/mahasiswa/index.php</strong>
          <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;head&gt;
    &lt;title&gt;Data Mahasiswa&lt;/title&gt;
    &lt;link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;div class="container mt-5"&gt;
        &lt;h2&gt;Data Mahasiswa&lt;/h2&gt;
        &lt;a href="&lt;?= base_url('mahasiswa/create') ?&gt;" class="btn btn-primary mb-3"&gt;
            Tambah Mahasiswa
        &lt;/a&gt;
        
        &lt;table class="table table-bordered"&gt;
            &lt;thead&gt;
                &lt;tr&gt;
                    &lt;th&gt;No&lt;/th&gt;
                    &lt;th&gt;NIM&lt;/th&gt;
                    &lt;th&gt;Nama&lt;/th&gt;
                    &lt;th&gt;Jurusan&lt;/th&gt;
                    &lt;th&gt;Aksi&lt;/th&gt;
                &lt;/tr&gt;
            &lt;/thead&gt;
            &lt;tbody&gt;
                &lt;?php $no = 1; foreach($mahasiswa as $mhs): ?&gt;
                &lt;tr&gt;
                    &lt;td&gt;&lt;?= $no++ ?&gt;&lt;/td&gt;
                    &lt;td&gt;&lt;?= $mhs-&gt;nim ?&gt;&lt;/td&gt;
                    &lt;td&gt;&lt;?= $mhs-&gt;nama ?&gt;&lt;/td&gt;
                    &lt;td&gt;&lt;?= $mhs-&gt;jurusan ?&gt;&lt;/td&gt;
                    &lt;td&gt;
                        &lt;a href="&lt;?= base_url('mahasiswa/edit/'.$mhs-&gt;id) ?&gt;" 
                           class="btn btn-warning btn-sm"&gt;Edit&lt;/a&gt;
                        &lt;a href="&lt;?= base_url('mahasiswa/delete/'.$mhs-&gt;id) ?&gt;" 
                           class="btn btn-danger btn-sm" 
                           onclick="return confirm('Yakin hapus?')"&gt;Hapus&lt;/a&gt;
                    &lt;/td&gt;
                &lt;/tr&gt;
                &lt;?php endforeach; ?&gt;
            &lt;/tbody&gt;
        &lt;/table&gt;
    &lt;/div&gt;
&lt;/body&gt;
&lt;/html&gt;
          </pre>

          <strong>Penjelasan:</strong>
          <ul>
            <li><strong>$mahasiswa:</strong> Variabel yang dikirim dari Controller</li>
            <li><strong>foreach:</strong> Looping untuk menampilkan semua data</li>
            <li><strong>base_url():</strong> Helper untuk membuat URL</li>
            <li><strong>HTML + PHP:</strong> View menggunakan kombinasi HTML dan PHP minimal</li>
          </ul>

          <div class="alert alert-success mt-3">
            <strong><i class="fas fa-lightbulb"></i> Prinsip View:</strong><br>
            View hanya menampilkan data, tidak boleh ada logika bisnis atau query database. Semua data sudah disiapkan oleh Controller.
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Praktikum 3: Membuat Controller -->
<div class="modal fade" id="modalPraktikum3" tabindex="-1" aria-labelledby="modalPraktikum3Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title" id="modalPraktikum3Label">Membuat Controller</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="px-3 pt-3">
          <strong>Tujuan:</strong>
          <p>Controller bertugas mengatur alur aplikasi, menerima input dari user, memproses dengan Model, dan menampilkan ke View.</p>
          
          <strong>File: application/controllers/Mahasiswa.php</strong>
          <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Load model
        $this-&gt;load-&gt;model('Mahasiswa_model');
    }

    // Menampilkan semua data
    public function index() {
        $data['mahasiswa'] = $this-&gt;Mahasiswa_model-&gt;get_all();
        $this-&gt;load-&gt;view('mahasiswa/index', $data);
    }

    // Form tambah data
    public function create() {
        $this-&gt;load-&gt;view('mahasiswa/create');
    }

    // Proses simpan data
    public function store() {
        $data = [
            'nim' =&gt; $this-&gt;input-&gt;post('nim'),
            'nama' =&gt; $this-&gt;input-&gt;post('nama'),
            'jurusan' =&gt; $this-&gt;input-&gt;post('jurusan')
        ];
        
        $this-&gt;Mahasiswa_model-&gt;insert($data);
        redirect('mahasiswa');
    }

    // Form edit data
    public function edit($id) {
        $data['mahasiswa'] = $this-&gt;Mahasiswa_model-&gt;get_by_id($id);
        $this-&gt;load-&gt;view('mahasiswa/edit', $data);
    }

    // Proses update data
    public function update($id) {
        $data = [
            'nim' =&gt; $this-&gt;input-&gt;post('nim'),
            'nama' =&gt; $this-&gt;input-&gt;post('nama'),
            'jurusan' =&gt; $this-&gt;input-&gt;post('jurusan')
        ];
        
        $this-&gt;Mahasiswa_model-&gt;update($id, $data);
        redirect('mahasiswa');
    }

    // Hapus data
    public function delete($id) {
        $this-&gt;Mahasiswa_model-&gt;delete($id);
        redirect('mahasiswa');
    }
}
?&gt;
          </pre>

          <strong>Penjelasan:</strong>
          <ul>
            <li><strong>extends CI_Controller:</strong> Controller harus extends dari CI_Controller</li>
            <li><strong>__construct():</strong> Load model yang dibutuhkan</li>
            <li><strong>index():</strong> Method default untuk menampilkan data</li>
            <li><strong>$this-&gt;load-&gt;model():</strong> Memuat model</li>
            <li><strong>$this-&gt;load-&gt;view():</strong> Memuat view</li>
            <li><strong>$this-&gt;input-&gt;post():</strong> Mengambil data POST</li>
            <li><strong>redirect():</strong> Mengarahkan ke halaman lain</li>
          </ul>

          <div class="alert alert-info mt-3">
            <strong><i class="fas fa-code"></i> Tugas Controller:</strong><br>
            Controller adalah "jembatan" antara Model dan View. Controller menerima request, memproses lewat Model, dan mengirim hasil ke View.
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Praktikum 4: Menghubungkan MVC -->
<div class="modal fade" id="modalPraktikum4" tabindex="-1" aria-labelledby="modalPraktikum4Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title" id="modalPraktikum4Label">Menghubungkan MVC</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
        <div class="px-3 pt-3">
          
          <strong>Alur Kerja MVC:</strong>
          
          <div class="bg-light p-3 rounded mt-3 mb-4">
            <pre style="font-family: monospace;">
┌─────────────┐
│   Browser   │ (User mengakses URL)
└──────┬──────┘
       │
       ↓
┌─────────────────────────────────────────┐
│         Controller (Mahasiswa)          │
│  - Menerima request dari user           │
│  - Load Model: Mahasiswa_model          │
│  - Ambil data: $data = get_all()        │
│  - Kirim ke View: load-&gt;view()          │
└─────┬─────────────────────┬─────────────┘
      │                     │
      ↓                     ↓
┌──────────────┐    ┌──────────────┐
│    Model     │    │     View     │
│  (Database)  │    │   (HTML)     │
│              │    │              │
│ - get_all()  │    │ - Tampilkan  │
│ - insert()   │    │   data dalam │
│ - update()   │    │   tabel HTML │
│ - delete()   │    │              │
└──────────────┘    └──────┬───────┘
                           │
                           ↓
                    ┌─────────────┐
                    │   Browser   │
                    │  (Output)   │
                    └─────────────┘
            </pre>
          </div>

          <strong>Contoh Alur Lengkap:</strong>
          <div class="mb-4">
            <h6 class="text-primary">1. User Mengakses: http://localhost/mahasiswa</h6>
            <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
// Router mengarahkan ke Controller Mahasiswa, method index()

// Controller: application/controllers/Mahasiswa.php
public function index() {
    // 1. Panggil Model untuk ambil data
    $data['mahasiswa'] = $this-&gt;Mahasiswa_model-&gt;get_all();
    
    // 2. Kirim data ke View
    $this-&gt;load-&gt;view('mahasiswa/index', $data);
}
            </pre>

            <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
// Model: application/models/Mahasiswa_model.php
public function get_all() {
    // Query ke database
    return $this-&gt;db-&gt;get('mahasiswa')-&gt;result();
}
            </pre>

            <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
// View: application/views/mahasiswa/index.php
&lt;?php foreach($mahasiswa as $mhs): ?&gt;
    &lt;tr&gt;
        &lt;td&gt;&lt;?= $mhs-&gt;nim ?&gt;&lt;/td&gt;
        &lt;td&gt;&lt;?= $mhs-&gt;nama ?&gt;&lt;/td&gt;
    &lt;/tr&gt;
&lt;?php endforeach; ?&gt;
            </pre>
          </div>

          <strong>Struktur Folder CodeIgniter:</strong>
          <div class="bg-light p-3 rounded mt-3">
            <pre style="font-family: monospace;">
application/
├── controllers/
│   └── Mahasiswa.php           ← Controller
├── models/
│   └── Mahasiswa_model.php     ← Model
└── views/
    └── mahasiswa/
        ├── index.php           ← View List
        ├── create.php          ← View Form Tambah
        └── edit.php            ← View Form Edit
            </pre>
          </div>

          <div class="alert alert-warning mt-4">
            <strong><i class="fas fa-star"></i> Keuntungan MVC:</strong>
            <ul class="mb-0">
              <li>✓ <strong>Separation of Concerns:</strong> Setiap komponen punya tugas spesifik</li>
              <li>✓ <strong>Maintainability:</strong> Mudah maintain karena terpisah</li>
              <li>✓ <strong>Reusability:</strong> Model bisa digunakan di banyak Controller</li>
              <li>✓ <strong>Testability:</strong> Mudah testing karena terpisah</li>
              <li>✓ <strong>Team Work:</strong> Tim bisa kerja parallel (frontend & backend)</li>
            </ul>
          </div>

          <div class="alert alert-info mt-3">
            <strong><i class="fas fa-exclamation-triangle"></i> Aturan Penting:</strong>
            <ul class="mb-0">
              <li>❌ Model tidak boleh tahu tentang View</li>
              <li>❌ View tidak boleh query database langsung</li>
              <li>✓ Semua request harus lewat Controller</li>
              <li>✓ Controller bertugas koordinasi Model & View</li>
              <li>✓ Model fokus ke database dan logika data</li>
              <li>✓ View fokus ke tampilan HTML</li>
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
          <h5 class="card-title">Tugas Latihan: Implementasi MVC - CRUD Buku</h5>
          <p class="card-text">Membuat aplikasi CRUD lengkap dengan konsep MVC</p>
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
        <h5 class="modal-title" id="modalTugasGabunganLabel">Tugas Latihan: CRUD Buku dengan MVC</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
        <div class="px-3 pt-3">
          
          <!-- Tugas 1 -->
          <div class="mb-5">
            <h4 class="text-primary mb-3"><i class="fas fa-book"></i> Tugas 1: Membuat Database dan Model</h4>
            <strong>Soal:</strong>
            <p>Buatlah database perpustakaan dengan tabel buku (id, judul, pengarang, penerbit, tahun) dan buat Model untuk mengakses data buku.</p>

            <strong>1. Struktur Database</strong>
            <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
CREATE TABLE buku (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    pengarang VARCHAR(100) NOT NULL,
    penerbit VARCHAR(100) NOT NULL,
    tahun INT(4) NOT NULL
);

-- Insert contoh data
INSERT INTO buku (judul, pengarang, penerbit, tahun) VALUES
('Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005),
('Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980),
('Perahu Kertas', 'Dee Lestari', 'Bentang Pustaka', 2009);
            </pre>

            <strong>2. Model: application/models/Buku_model.php</strong>
            <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku_model extends CI_Model {
    
    private $table = 'buku';

    // Ambil semua data buku
    public function get_all_buku() {
        return $this-&gt;db-&gt;get($this-&gt;table)-&gt;result();
    }

    // Ambil data buku berdasarkan ID
    public function get_buku_by_id($id) {
        return $this-&gt;db-&gt;get_where($this-&gt;table, ['id' =&gt; $id])-&gt;row();
    }

    // Tambah data buku
    public function insert_buku($data) {
        return $this-&gt;db-&gt;insert($this-&gt;table, $data);
    }

    // Update data buku
    public function update_buku($id, $data) {
        $this-&gt;db-&gt;where('id', $id);
        return $this-&gt;db-&gt;update($this-&gt;table, $data);
    }

    // Hapus data buku
    public function delete_buku($id) {
        return $this-&gt;db-&gt;delete($this-&gt;table, ['id' =&gt; $id]);
    }

    // Cari buku berdasarkan judul
    public function search_buku($keyword) {
        $this-&gt;db-&gt;like('judul', $keyword);
        $this-&gt;db-&gt;or_like('pengarang', $keyword);
        return $this-&gt;db-&gt;get($this-&gt;table)-&gt;result();
    }
}
?&gt;
            </pre>

            <strong>Penjelasan:</strong>
            <ul>
              <li>Model berisi semua fungsi untuk operasi database</li>
              <li>Menggunakan Query Builder CodeIgniter untuk keamanan</li>
              <li>Semua method return data untuk diproses Controller</li>
            </ul>
          </div>

          <hr class="my-4">

          <!-- Tugas 2 -->
          <div class="mb-5">
            <h4 class="text-success mb-3"><i class="fas fa-file-code"></i> Tugas 2: Membuat Controller</h4>
            <strong>Soal:</strong>
            <p>Buatlah Controller Buku yang menangani semua operasi CRUD (Create, Read, Update, Delete).</p>

            <strong>File: application/controllers/Buku.php</strong>
            <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this-&gt;load-&gt;model('Buku_model');
        $this-&gt;load-&gt;helper('url');
    }

    // Halaman utama - List semua buku
    public function index() {
        $data['buku'] = $this-&gt;Buku_model-&gt;get_all_buku();
        $this-&gt;load-&gt;view('buku/index', $data);
    }

    // Form tambah buku
    public function create() {
        $this-&gt;load-&gt;view('buku/create');
    }

    // Proses simpan buku baru
    public function store() {
        $data = [
            'judul' =&gt; $this-&gt;input-&gt;post('judul'),
            'pengarang' =&gt; $this-&gt;input-&gt;post('pengarang'),
            'penerbit' =&gt; $this-&gt;input-&gt;post('penerbit'),
            'tahun' =&gt; $this-&gt;input-&gt;post('tahun')
        ];
        
        if ($this-&gt;Buku_model-&gt;insert_buku($data)) {
            redirect('buku');
        }
    }

    // Form edit buku
    public function edit($id) {
        $data['buku'] = $this-&gt;Buku_model-&gt;get_buku_by_id($id);
        $this-&gt;load-&gt;view('buku/edit', $data);
    }

    // Proses update buku
    public function update($id) {
        $data = [
            'judul' =&gt; $this-&gt;input-&gt;post('judul'),
            'pengarang' =&gt; $this-&gt;input-&gt;post('pengarang'),
            'penerbit' =&gt; $this-&gt;input-&gt;post('penerbit'),
            'tahun' =&gt; $this-&gt;input-&gt;post('tahun')
        ];
        
        if ($this-&gt;Buku_model-&gt;update_buku($id, $data)) {
            redirect('buku');
        }
    }

    // Hapus buku
    public function delete($id) {
        if ($this-&gt;Buku_model-&gt;delete_buku($id)) {
            redirect('buku');
        }
    }

    // Fitur pencarian
    public function search() {
        $keyword = $this-&gt;input-&gt;post('keyword');
        $data['buku'] = $this-&gt;Buku_model-&gt;search_buku($keyword);
        $this-&gt;load-&gt;view('buku/index', $data);
    }
}
?&gt;
            </pre>

            <strong>Penjelasan:</strong>
            <ul>
              <li>Controller mengatur alur aplikasi</li>
              <li>Menerima input dari user via form</li>
              <li>Memanggil Model untuk operasi database</li>
              <li>Mengirim hasil ke View untuk ditampilkan</li>
            </ul>
          </div>

          <hr class="my-4">

          <!-- Tugas 3 -->
          <div class="mb-5">
            <h4 class="text-info mb-3"><i class="fas fa-desktop"></i> Tugas 3: Membuat View</h4>
            <strong>Soal:</strong>
            <p>Buatlah View untuk menampilkan daftar buku, form tambah buku, dan form edit buku.</p>

            <strong>1. View List Buku: application/views/buku/index.php</strong>
            <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;head&gt;
    &lt;title&gt;Perpustakaan - Daftar Buku&lt;/title&gt;
    &lt;link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;div class="container mt-5"&gt;
        &lt;h2 class="mb-4"&gt;📚 Daftar Buku Perpustakaan&lt;/h2&gt;
        
        &lt;div class="row mb-3"&gt;
            &lt;div class="col-md-6"&gt;
                &lt;a href="&lt;?= base_url('buku/create') ?&gt;" class="btn btn-primary"&gt;
                    &lt;i class="fas fa-plus"&gt;&lt;/i&gt; Tambah Buku
                &lt;/a&gt;
            &lt;/div&gt;
            &lt;div class="col-md-6"&gt;
                &lt;form action="&lt;?= base_url('buku/search') ?&gt;" method="post"&gt;
                    &lt;div class="input-group"&gt;
                        &lt;input type="text" name="keyword" class="form-control" 
                               placeholder="Cari judul atau pengarang..."&gt;
                        &lt;button type="submit" class="btn btn-secondary"&gt;Cari&lt;/button&gt;
                    &lt;/div&gt;
                &lt;/form&gt;
            &lt;/div&gt;
        &lt;/div&gt;
        
        &lt;table class="table table-striped table-bordered"&gt;
            &lt;thead class="thead-dark"&gt;
                &lt;tr&gt;
                    &lt;th&gt;No&lt;/th&gt;
                    &lt;th&gt;Judul Buku&lt;/th&gt;
                    &lt;th&gt;Pengarang&lt;/th&gt;
                    &lt;th&gt;Penerbit&lt;/th&gt;
                    &lt;th&gt;Tahun&lt;/th&gt;
                    &lt;th&gt;Aksi&lt;/th&gt;
                &lt;/tr&gt;
            &lt;/thead&gt;
            &lt;tbody&gt;
                &lt;?php if(!empty($buku)): ?&gt;
                    &lt;?php $no = 1; foreach($buku as $b): ?&gt;
                    &lt;tr&gt;
                        &lt;td&gt;&lt;?= $no++ ?&gt;&lt;/td&gt;
                        &lt;td&gt;&lt;?= $b-&gt;judul ?&gt;&lt;/td&gt;
                        &lt;td&gt;&lt;?= $b-&gt;pengarang ?&gt;&lt;/td&gt;
                        &lt;td&gt;&lt;?= $b-&gt;penerbit ?&gt;&lt;/td&gt;
                        &lt;td&gt;&lt;?= $b-&gt;tahun ?&gt;&lt;/td&gt;
                        &lt;td&gt;
                            &lt;a href="&lt;?= base_url('buku/edit/'.$b-&gt;id) ?&gt;" 
                               class="btn btn-warning btn-sm"&gt;Edit&lt;/a&gt;
                            &lt;a href="&lt;?= base_url('buku/delete/'.$b-&gt;id) ?&gt;" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirm('Yakin hapus buku ini?')"&gt;Hapus&lt;/a&gt;
                        &lt;/td&gt;
                    &lt;/tr&gt;
                    &lt;?php endforeach; ?&gt;
                &lt;?php else: ?&gt;
                    &lt;tr&gt;
                        &lt;td colspan="6" class="text-center"&gt;Tidak ada data buku&lt;/td&gt;
                    &lt;/tr&gt;
                &lt;?php endif; ?&gt;
            &lt;/tbody&gt;
        &lt;/table&gt;
    &lt;/div&gt;
&lt;/body&gt;
&lt;/html&gt;
            </pre>

            <strong>2. View Form Tambah: application/views/buku/create.php</strong>
            <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;head&gt;
    &lt;title&gt;Tambah Buku&lt;/title&gt;
    &lt;link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;div class="container mt-5"&gt;
        &lt;h2&gt;Tambah Buku Baru&lt;/h2&gt;
        
        &lt;form action="&lt;?= base_url('buku/store') ?&gt;" method="post"&gt;
            &lt;div class="form-group"&gt;
                &lt;label&gt;Judul Buku:&lt;/label&gt;
                &lt;input type="text" name="judul" class="form-control" required&gt;
            &lt;/div&gt;
            
            &lt;div class="form-group"&gt;
                &lt;label&gt;Pengarang:&lt;/label&gt;
                &lt;input type="text" name="pengarang" class="form-control" required&gt;
            &lt;/div&gt;
            
            &lt;div class="form-group"&gt;
                &lt;label&gt;Penerbit:&lt;/label&gt;
                &lt;input type="text" name="penerbit" class="form-control" required&gt;
            &lt;/div&gt;
            
            &lt;div class="form-group"&gt;
                &lt;label&gt;Tahun Terbit:&lt;/label&gt;
                &lt;input type="number" name="tahun" class="form-control" required&gt;
            &lt;/div&gt;
            
            &lt;button type="submit" class="btn btn-primary"&gt;Simpan&lt;/button&gt;
            &lt;a href="&lt;?= base_url('buku') ?&gt;" class="btn btn-secondary"&gt;Batal&lt;/a&gt;
        &lt;/form&gt;
    &lt;/div&gt;
&lt;/body&gt;
&lt;/html&gt;
            </pre>

            <strong>3. View Form Edit: application/views/buku/edit.php</strong>
            <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;head&gt;
    &lt;title&gt;Edit Buku&lt;/title&gt;
    &lt;link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;div class="container mt-5"&gt;
        &lt;h2&gt;Edit Data Buku&lt;/h2&gt;
        
        &lt;form action="&lt;?= base_url('buku/update/'.$buku-&gt;id) ?&gt;" method="post"&gt;
            &lt;div class="form-group"&gt;
                &lt;label&gt;Judul Buku:&lt;/label&gt;
                &lt;input type="text" name="judul" class="form-control" 
                       value="&lt;?= $buku-&gt;judul ?&gt;" required&gt;
            &lt;/div&gt;
            
            &lt;div class="form-group"&gt;
                &lt;label&gt;Pengarang:&lt;/label&gt;
                &lt;input type="text" name="pengarang" class="form-control" 
                       value="&lt;?= $buku-&gt;pengarang ?&gt;" required&gt;
            &lt;/div&gt;
            
            &lt;div class="form-group"&gt;
                &lt;label&gt;Penerbit:&lt;/label&gt;
                &lt;input type="text" name="penerbit" class="form-control" 
                       value="&lt;?= $buku-&gt;penerbit ?&gt;" required&gt;
            &lt;/div&gt;
            
            &lt;div class="form-group"&gt;
                &lt;label&gt;Tahun Terbit:&lt;/label&gt;
                &lt;input type="number" name="tahun" class="form-control" 
                       value="&lt;?= $buku-&gt;tahun ?&gt;" required&gt;
            &lt;/div&gt;
            
            &lt;button type="submit" class="btn btn-warning"&gt;Update&lt;/button&gt;
            &lt;a href="&lt;?= base_url('buku') ?&gt;" class="btn btn-secondary"&gt;Batal&lt;/a&gt;
        &lt;/form&gt;
    &lt;/div&gt;
&lt;/body&gt;
&lt;/html&gt;
            </pre>

            <strong>Penjelasan:</strong>
            <ul>
              <li>View hanya menampilkan data yang dikirim Controller</li>
              <li>Form menggunakan method POST untuk keamanan</li>
              <li>Action form mengarah ke method Controller</li>
              <li>Form edit sudah terisi dengan data yang akan diedit</li>
            </ul>
          </div>

          <hr class="my-4">

          <!-- Tugas 4 -->
          <div class="mb-4">
            <h4 class="text-danger mb-3"><i class="fas fa-check-circle"></i> Tugas 4: Testing Aplikasi</h4>
            <strong>Soal:</strong>
            <p>Lakukan testing untuk semua fitur CRUD dan buat dokumentasi alur kerjanya.</p>

            <strong>Checklist Testing:</strong>
            <div class="bg-light p-3 rounded">
              <ul>
                <li>✓ <strong>Create:</strong> Bisa menambah buku baru</li>
                <li>✓ <strong>Read:</strong> Menampilkan semua data buku</li>
                <li>✓ <strong>Update:</strong> Bisa edit data buku</li>
                <li>✓ <strong>Delete:</strong> Bisa hapus buku dengan konfirmasi</li>
                <li>✓ <strong>Search:</strong> Fitur pencarian berjalan</li>
                <li>✓ <strong>Validation:</strong> Form tidak boleh kosong</li>
              </ul>
            </div>

            <strong>URL Testing:</strong>
            <pre class="bg-light rounded-2 p-3" style="font-family: monospace;">
http://localhost/perpustakaan/buku           → Tampil list buku
http://localhost/perpustakaan/buku/create    → Form tambah buku
http://localhost/perpustakaan/buku/store     → Proses simpan
http://localhost/perpustakaan/buku/edit/1    → Form edit buku ID 1
http://localhost/perpustakaan/buku/update/1  → Proses update ID 1
http://localhost/perpustakaan/buku/delete/1  → Hapus buku ID 1
            </pre>

            <strong>Dokumentasi Alur:</strong>
            <div class="alert alert-success mt-3">
              <strong>Alur Tambah Buku:</strong>
              <ol class="mb-0">
                <li>User klik tombol "Tambah Buku"</li>
                <li>Controller load View form create</li>
                <li>User isi form dan klik Simpan</li>
                <li>Controller terima POST data</li>
                <li>Controller panggil Model insert_buku()</li>
                <li>Model simpan ke database</li>
                <li>Controller redirect ke halaman index</li>
                <li>View tampilkan data terbaru</li>
              </ol>
            </div>
          </div>

          <div class="alert alert-warning mt-4">
            <strong><i class="fas fa-lightbulb"></i> Best Practice MVC:</strong>
            <ul class="mb-0">
              <li>✓ Model: Fokus pada logika data dan database</li>
              <li>✓ View: Hanya HTML dan looping data</li>
              <li>✓ Controller: Koordinasi Model dan View</li>
              <li>✓ Gunakan validation untuk keamanan</li>
              <li>✓ Gunakan Query Builder, bukan query manual</li>
              <li>✓ Pisahkan logic dan presentation</li>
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