<!-- Tambahkan Font Awesome dan CSS khusus halaman ini -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/styleCardPortfolio.css'); ?>">



<div class="container mt-5">
    <!-- Header Section -->
    <div class="text-center mb-4">
        <h2 class="section-title">Portfolio Praktikum</h2>
        <p class="section-subtitle">Kumpulan Latihan & Tugas Pemrograman Web</p>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs nav-tabs-custom" id="portfolioTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="web1-tab" data-bs-toggle="tab" data-bs-target="#web1" 
                    type="button" role="tab" aria-controls="web1" aria-selected="true">
                <i class="fas fa-code"></i> Pemrograman Web I
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="web2-tab" data-bs-toggle="tab" data-bs-target="#web2" 
                    type="button" role="tab" aria-controls="web2" aria-selected="false">
                <i class="fas fa-laptop-code"></i> Pemrograman Web II
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="portfolioTabContent">
        
        <!-- TAB PEMROGRAMAN WEB I -->
        <div class="tab-pane fade show active" id="web1" role="tabpanel" aria-labelledby="web1-tab">
            <div class="row">
                <!-- Card 1 - HTML -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= base_url('assets/img/html.png'); ?>" class="card-img-top" alt="HTML">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Modul I HTML</h5>
                            <p class="card-text">Latihan & Tugas Praktikum</p>
                            <a href="<?= base_url('portofolio/html'); ?>" class="btn btn-primary mt-auto">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 2 - CSS -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= base_url('assets/img/css.png'); ?>" class="card-img-top" alt="CSS">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Modul II CSS</h5>
                            <p class="card-text">Latihan & Tugas Praktikum</p>
                            <a href="<?= base_url('portofolio/css'); ?>" class="btn btn-primary mt-auto">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 3 - PHP -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= base_url('assets/img/PHP.png'); ?>" class="card-img-top" alt="PHP">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Modul III Struktur Dasar PHP</h5>
                            <p class="card-text">Latihan & Tugas Praktikum</p>
                            <a href="<?= base_url('portofolio/strPHP'); ?>" class="btn btn-primary mt-auto">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 4 - Kondisi -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= base_url('assets/img/kondisi22.jpg'); ?>" class="card-img-top" alt="Kondisi">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Modul IV Pernyataan Kondisi</h5>
                            <p class="card-text">Latihan & Tugas Praktikum</p>
                            <a href="<?= base_url('portofolio/kondisi'); ?>" class="btn btn-primary mt-auto">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 5 - Perulangan -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= base_url('assets/img/loop.png'); ?>" class="card-img-top" alt="Perulangan">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Modul V Pernyataan Perulangan</h5>
                            <p class="card-text">Latihan & Tugas Praktikum</p>
                            <a href="<?= base_url('portofolio/perulangan'); ?>" class="btn btn-primary mt-auto">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 6 - Array -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= base_url('assets/img/array.png'); ?>" class="card-img-top" alt="Array">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Modul VI Array</h5>
                            <p class="card-text">Latihan & Tugas Praktikum</p>
                            <a href="<?= base_url('portofolio/array'); ?>" class="btn btn-primary mt-auto">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 7 - Form -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= base_url('assets/img/form1.png'); ?>" class="card-img-top" alt="Form">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Modul VII Form</h5>
                            <p class="card-text">Latihan & Tugas Praktikum</p>
                            <a href="<?= base_url('portofolio/form'); ?>" class="btn btn-primary mt-auto">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB PEMROGRAMAN WEB II -->
        <div class="tab-pane fade" id="web2" role="tabpanel" aria-labelledby="web2-tab">
            <div class="row">
                <!-- Card 1 - PBO -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= base_url('assets/img/PBO.webp'); ?>" class="card-img-top" alt="PBO">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Modul I Pengenalan PBO</h5>
                            <p class="card-text">Pemrograman Berorientasi Objek</p>
                            <a href="<?= base_url('portofolio/pbo'); ?>" class="btn btn-success mt-auto">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 2 - Dasar OOP PHP -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= base_url('assets/img/OOPPHP.jpeg'); ?>" class="card-img-top" alt="OOP PHP">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Modul II Dasar OOP PHP</h5>
                            <p class="card-text">Pemrograman Berbasis Objek PHP</p>
                            <a href="<?= base_url('portofolio/dasarPBO'); ?>" class="btn btn-success mt-auto">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 3 - Inheritance -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= base_url('assets/img/inheritance.jpg'); ?>" class="card-img-top" alt="Inheritance">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Modul III Inheritance</h5>
                            <p class="card-text">Pewarisan dalam OOP</p>
                            <a href="<?= base_url('portofolio/inheri'); ?>" class="btn btn-success mt-auto">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 4 - MVC -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= base_url('assets/img/MVC.png'); ?>" class="card-img-top" alt="MVC">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Modul IV MVC</h5>
                            <p class="card-text">Model-View-Controller Pattern</p>
                            <a href="<?= base_url('portofolio/mvc'); ?>" class="btn btn-success mt-auto">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
        crossorigin="anonymous"></script>

<script>
// Optional: Save active tab to localStorage
document.querySelectorAll('#portfolioTab button').forEach(button => {
    button.addEventListener('click', function() {
        localStorage.setItem('activePortfolioTab', this.id);
    });
});

// Restore active tab on page load
window.addEventListener('DOMContentLoaded', function() {
    const activeTab = localStorage.getItem('activePortfolioTab');
    if (activeTab) {
        const tab = document.getElementById(activeTab);
        if (tab) {
            const bootstrapTab = new bootstrap.Tab(tab);
            bootstrapTab.show();
        }
    }
});
</script>