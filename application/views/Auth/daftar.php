</head>

<body class="hold-transition register-page text-sm">
    <div class="register-box">
        <div class="card card-outline card-primary">
            <div class="card-header text-center">
                <span class="h2"><b style="color:#6366f1;font-weight:800;">Daftar Akun Baru</b></span>
            </div>
            <div class="card-body">
                <p class="login-box-msg">Isi dengan data anda</p>
                <form action="<?= base_url('auth/daftar') ?>" method="post">
                    <div class="row pl-2 pr-2 mb-2">

                        <div class="input-group">
                            <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" value="<?= set_value('name') ?>">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-user"></span>
                                </div>
                            </div>
                        </div>
                        <?= form_error('name', '<div class="col">
                            <h6 class="mb-0 text-danger font-italic"><small>',  '</small></h6>
                            </div>') ?>
                    </div>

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

                    <div class="input-group mb-2">
                        <input type="password" name="password1" class="form-control" placeholder="Password">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>

                    <div class="row pl-2 pr-2 mb-2">
                        <div class="input-group">
                            <input type="password" name="password2" class="form-control" placeholder="Ulangi password">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-lock"></span>
                                </div>
                            </div>
                        </div>
                        <?= form_error('password1', '<div class="col">
                            <h6 class="mb-0 text-danger font-italic"><small>',  '</small></h6>
                            </div>') ?>
                    </div>
                    <div class="row mb-3 mt-4">

                        <!-- /.col -->
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary btn-block">Daftar</button>
                        </div>
                        <!-- /.col -->
                    </div>
                </form>

                <a href=<?= base_url('auth/index') ?> class="text-center">Sudah punya akun ?</a>
            </div>
            <!-- /.form-box -->
        </div><!-- /.card -->
    </div>
    <!-- /.register-box -->

</body>

</html>