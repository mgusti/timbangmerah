<!-- Javacsript here -->
</head>

<body class="hold-transition login-page text-sm">
    <div class="login-box">
        <!-- /.login-logo -->
        <div class="card card-outline card-primary">
            <div class="card-header text-center">
                <span class="h1"><b style="color:#6366f1;font-weight:800;">Login</b></span>
            </div>
            <div class="card-body">
                <p class="login-box-msg">Masukan email dan password anda</p>

                <?= $this->session->flashdata('pesan'); ?>

                <form action="<?= base_url('auth/index')?>" method="post">
                    <div class="row pl-2 pr-2 mb-2">
                    <div class="input-group">
                        <input type="text" name="email" class="form-control" placeholder="Email" value="<?= set_value('email') ?>">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                    </div>
                    <?= form_error('email', '<div class="col">
                            <h6 class="mb-0 text-danger font-italic"><small>',  '</small></h6>
                            </div>') ?>
                    </div>
                    <div class="row pl-2 pr-2 mb-2">
                        <div class="input-group">
                            <input type="password" name="password" class="form-control" placeholder="Password">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-lock"></span>
                                </div>
                            </div>
                        </div>
                        <?= form_error('password', '<div class="col">
                            <h6 class="mb-0 text-danger font-italic"><small>',  '</small></h6>
                            </div>') ?>
                    </div>
                    <div class="row">
                        <div class="col-8">
                            <div class="icheck-primary">
                                <input type="checkbox" id="remember">
                                <label for="remember">
                                    Ingat Saya
                                </label>
                            </div>
                        </div>
                        <!-- /.col -->
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
                        </div>
                        <!-- /.col -->
                    </div>
                </form>

                <!-- /.social-auth-links -->

                <p class="mb-1">
                    <a href="forgot-password.html">Lupa password</a>
                </p>
                <p class="mb-0">
                    <a href=<?= base_url('auth/daftar') ?> class="text-center">Daftar akun baru</a>
                </p>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
    <!-- /.login-box -->

</body>

</html>