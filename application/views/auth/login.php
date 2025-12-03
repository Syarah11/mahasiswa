<body class="bg-primary">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-5">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4">Login</h3>
                                </div>
                                <div class="card-body">
                                    <!-- Flash Message Error -->
                                    <?php if (!empty($error)): ?>
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Flash Message Success -->
                                    <?php if ($this->session->flashdata('success')): ?>
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Form Login -->
                                    <?php echo form_open('auth/do_login', ['method' => 'POST']); ?>
                                        
                                        <!-- Username/Email Field -->
                                        <div class="form-floating mb-3">
                                            <input 
                                                class="form-control" 
                                                id="inputUsername" 
                                                type="text" 
                                                name="username" 
                                                placeholder="Username atau Email" 
                                                value="<?php echo isset($saved_username) ? $saved_username : ''; ?>" 
                                                required 
                                            />
                                            <label for="inputUsername">Username atau Email</label>
                                        </div>

                                        <!-- Password Field -->
                                        <div class="form-floating mb-3">
                                            <input 
                                                class="form-control" 
                                                id="inputPassword" 
                                                type="password" 
                                                name="password" 
                                                placeholder="Password" 
                                                required 
                                            />
                                            <label for="inputPassword">Password</label>
                                        </div>

                                        <!-- Remember Me Checkbox -->
                                        <div class="form-check mb-3">
                                            <input 
                                                class="form-check-input" 
                                                id="inputRememberPassword" 
                                                type="checkbox" 
                                                name="remember" 
                                                value="on"
                                                <?php 
                                                // Hanya centang otomatis jika cookie ada DAN user baru logout
                                                echo (isset($saved_username) && !empty($saved_username) && $this->session->userdata('just_logged_out')) ? 'checked' : ''; 
                                                ?> 
                                            />
                                            <label class="form-check-label" for="inputRememberPassword">
                                                Remember Me
                                            </label>
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                            <a class="small" href="<?php echo base_url('auth/forgot_password'); ?>">
                                                Forgot Password?
                                            </a>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-sign-in-alt"></i> Login
                                            </button>
                                        </div>

                                    <?php echo form_close(); ?>
                                </div>

                                <!-- Link ke Register -->
                                <div class="card-footer text-center py-3">
                                    <div class="small">
                                        <a href="<?php echo base_url('auth/register'); ?>">
                                            Need an account? Sign up!
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>