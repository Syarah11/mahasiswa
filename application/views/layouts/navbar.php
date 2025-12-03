<!-- Load Custom Navbar CSS -->
<link rel="stylesheet" href="<?= base_url('assets/css/styleNavbar.css'); ?>">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url() ?>">Syarah</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Left Side Menu -->
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(1) == '' || $this->uri->segment(1) == 'home') ? 'active' : '' ?>" href="<?= base_url() ?>">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(1) == 'about') ? 'active' : '' ?>" href="<?= base_url('about') ?>">
                        <i class="fas fa-user"></i> About
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(1) == 'porto') ? 'active' : '' ?>" href="<?= base_url('porto') ?>">
                        <i class="fas fa-briefcase"></i> Portfolio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(1) == 'Blok') ? 'active' : '' ?>" href="<?= base_url('Blog') ?>">
                        <i class="fas fa-briefcase"></i> Blog
                    </a>
            </ul>

            <!-- Right Side - User Menu & Logout -->
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <?php if ($this->session->userdata('logged_in')): ?>
                    <!-- User Info -->
                    <li class="nav-item">
                        <span class="nav-link user-welcome">
                            <i class="fas fa-user-circle"></i> 
                            Halo, <strong><?= $this->session->userdata('username') ?></strong>
                        </span>
                    </li>
                    
                    <!-- Logout Button -->
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-danger btn-sm ms-lg-2" 
                           href="<?= base_url('auth/logout') ?>"
                           onclick="return confirm('Apakah Anda yakin ingin logout?')">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                <?php else: ?>
                    <!-- Login Button -->
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-primary btn-sm" 
                           href="<?= base_url('auth/login') ?>">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                    <!-- Register Button -->
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-success btn-sm ms-lg-2" 
                           href="<?= base_url('auth/register') ?>">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>