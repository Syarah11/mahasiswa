<!-- application/views/aboutView.php -->

<!-- Tambahkan link ke Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">

<!-- Panggil file CSS dari folder assets -->
<link rel="stylesheet" href="<?= base_url('assets/css/styleProfile.css') ?>">

<!-- Bagian About / Profil -->
<section id="profile" class="my-5">
    <div class="container">
        <div class="row align-items-center">
            <!-- Foto Profil -->
             <div class="col-md-4 text-center">
                <img src="<?= base_url('assets/img/poto 1.png') ?>" 
                     class="img-fluid rounded-circle shadow-lg" 
                     alt="Foto Profil" 
                     style="width: 250px; transition: transform 0.3s ease;">
            </div>
            
            <!-- Informasi Pribadi -->
            <div class="col-md-8">
                <h2 class="display-4 font-weight-bold">Aisy Syarah</h2>
                <p class="text-muted mb-4"><strong>Mahasiswa Sistem Informasi</strong></p>
                <p class="lead">Saya Aisy Syarah, seorang mahasiswa yang memiliki semangat tinggi terhadap dunia teknologi. Ketertarikan saya pada desain grafis dan pemrograman menjadi motivasi utama untuk terus belajar dan mengembangkan diri. Bagi saya, teknologi adalah sarana untuk menciptakan solusi inovatif dan efisien, sekaligus menghadirkan pengalaman visual yang memikat bagi para pengguna.</p>
                
                <!-- Informasi Kontak -->
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Tanggal Lahir:</strong> 11.08.2003</p>
                        <p><strong>Usia:</strong> 21</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Email:</strong> aisysyarahh@gmail.com</p>
                        <p><strong>Telepon:</strong> 0857-0642-2297</p>
                    </div>
                </div>

                <!-- Informasi Lainnya -->
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Kewarganegaraan:</strong> Indonesia</p>
                        <p><strong>Pendidikan:</strong> Institut Teknologi Mojosari</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Alamat:</strong> Nganjuk, Jawa Timur</p>
                    </div>
                </div>

                <!-- Tombol untuk Mengunduh Resume -->
               
                <!-- Tombol Download CV -->
                <a href="<?= base_url('assets/img/ResumeAisy.pdf') ?>" class="btn btn-primary btn-lg mt-4" download>
                    <i class="fas fa-download"></i> Download Resume
                </a>
            </div>
        </div>
    </div>
</section>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>



<!-- Script Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" 
        integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" 
        crossorigin="anonymous"></script>
