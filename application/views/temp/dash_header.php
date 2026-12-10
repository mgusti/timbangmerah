<?php if ($mode == 'dark') {
   $profilMode = 'dark-mode';
} else {
   $profilMode = '';
} ?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Timbang Merah - SIM Aset</title>

   <!-- Google Font: Plus Jakarta Sans -->
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
   <!-- Font Awesome -->
   <link rel="stylesheet" href="<?= base_url('assets/plugins/fontawesome-free/css/all.min.css') ?>">
   <!-- iCheck for checkboxes and radio inputs -->
   <link rel="stylesheet" href="<?= base_url() ?>assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
   <!-- overlayScrollbars -->
   <link rel="stylesheet" href="<?= base_url('assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') ?>">

   <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>

   <!-- DataTables -->
   <link rel="stylesheet" href="<?= base_url() ?>assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
   <link rel="stylesheet" href="<?= base_url() ?>assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
   <link rel="stylesheet" href="<?= base_url() ?>assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

   <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css"> -->
   <!-- <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css"> -->
   <!-- <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css"> -->

   <!-- Toastr -->
   <link rel="stylesheet" href="<?= base_url() ?>assets/plugins/toastr/toastr.min.css">

   <!-- sweetalert2 -->
   <link rel="stylesheet" href="<?= base_url() ?>assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">

   <!-- Select2 -->
   <link rel="stylesheet" href="<?= base_url() ?>assets/plugins/select2/css/select2.min.css">
   <link rel="stylesheet" href="<?= base_url() ?>assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">


   <!-- Style -->
   <link rel="stylesheet" href="<?= base_url('src/css/style.css') ?>">

   <!-- Theme AdminLTE style -->
   <link rel="stylesheet" href="<?= base_url('assets/temp/css/adminlte.css') ?>">

   <script>
      var base_url = "<?= base_url() ?>"
   </script>
</head>

<body class="hold-transition sidebar-mini layout-fixed text-sm <?= $profilMode ?>">
   <!-- Site wrapper -->
   <div class="wrapper">
      <!-- Navbar -->
      <nav class="main-header navbar navbar-expand navbar-white navbar-light fixed-top p-1">
         <!-- Left navbar links -->
         <ul class="navbar-nav">
            <li class="nav-item">
               <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item my-auto">
               <span class="font-weight-bold h5 p-3"><?= $tittle ?></span>
            </li>
         </ul>

         <!-- Right navbar links -->
         <ul class="navbar-nav ml-auto mr-2">

            <!-- Notifications Dropdown Menu -->
            <li class="nav-item dropdown">
               <a class="nav-link" href="#">
                  <span class="font-weight-bold" id="clock-wrapper"></span>
               </a>
            </li>
            <li class="nav-item">
               <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                  <i class="fas fa-expand-arrows-alt"></i>
               </a>
            </li>
            <li class="nav-item">
               <div class="btn-group">
                  <a href="<?= base_url('profil') ?>" class="btn btn-default btn-sm"><i class="far fa-user nav-icon mr-1"></i>Profil</a>
                  <button type="button" class="btn btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">
                     <span class="sr-only">Toggle Dropdown</span>
                  </button>
                  <div class="dropdown-menu" role="menu">
                     <a class="dropdown-item" href="<?= base_url('profil#pengaturan') ?>"><i class="fas fa-cog mr-1"></i>Edit profil</a>
                     <a class="dropdown-item" href="<?= base_url('auth/logout') ?>"><i class="fas fa-sign-out-alt mr-2"></i>Keluar</a>
                     <div class="dropdown-divider"></div>
                     <a class="dropdown-item" href="<?= base_url('about') ?>">Tentang kami</a>
                  </div>
               </div>
            </li>
         </ul>
      </nav>
      <!-- /.navbar -->

      <!-- Main Sidebar Container -->
      <aside class="main-sidebar sidebar-custom">
         <!-- Brand Logo -->
         <a href="<?= base_url('find') ?>" class="brand-link-custom">
            <div class="logo-wrapper">
               <img src="<?= base_url('assets/temp/img/logo.png') ?>" alt="Timbang Merah Logo" class="brand-logo-img">
            </div>
         </a>
         <!-- Sidebar -->
         <div class="sidebar">
            <!-- Sidebar user (optional) -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
               <div class="image">
                  <img src="<?= base_url('src/img/') . $image ?>" id="temp-user-image" class="img-circle elevation-2" alt="User Image">
               </div>
               <div class="info">
                  <a href="<?= base_url('profil') ?>" id="temp-user-name" class="d-block"><?= ucwords($nama_depan . ' ' . $nama_belakang) ?></a>
               </div>
            </div>

            <!-- SidebarSearch Form -->
            <div class="form-inline">
               <div class="input-group" data-widget="sidebar-search">
                  <input class="form-control form-control-sidebar" type="search" placeholder="Cari" aria-label="Search">
                  <div class="input-group-append">
                     <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                     </button>
                  </div>
               </div>
            </div>

            <!-- Sidebar Menu -->
            <nav class="mt-2">
               <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
                  <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
                  <li class="nav-item">
                     <?php if ($this->uri->segment(1) == 'find') {
                        $find = 'active';
                     } else {
                        $find = '';
                     } ?>
                     <a href="<?= base_url('find') ?>" class="nav-link <?= $find ?>">
                        <i class="nav-icon fas fa-search-location"></i>
                        <p>
                           Temukan
                        </p>
                     </a>
                  </li>
                  <li class="nav-item">
                     <?php if ($this->uri->segment(1) == 'dash') {
                        $dash = 'active';
                     } else {
                        $dash = '';
                     } ?>
                     <a href="<?= base_url('dash') ?>" class="nav-link <?= $dash ?>">
                        <i class="nav-icon fas fa-database"></i>
                        <p>
                           Master
                        </p>
                     </a>
                  </li>
                  <li class="nav-item">
                     <?php if ($this->uri->segment(1) == 'report' and $this->uri->segment(2) == '' or $this->uri->segment(2) == 'index') {
                        $report = 'active';
                     } else {
                        $report = '';
                     } ?>
                     <a href="<?= base_url('report') ?>" class="nav-link <?= $report ?>">
                        <i class="nav-icon fas fa-server"></i>
                        <p>
                           KKP
                        </p>
                     </a>
                  </li>
                  <li class="nav-header"><small>PELAPORAN</small></li>
                  <?php
                  if ($this->uri->segment(1) == 'report' and ($this->uri->segment(2) == 'alokasi' or $this->uri->segment(2) == 'rekap' or $this->uri->segment(2) == 'penyusutan' or $this->uri->segment(2) == 'kir')) {
                     $menuClass = 'menu-open';
                     $classActiveReport = 'active';
                  } else {
                     $menuClass = '';
                     $classActiveReport = '';
                  }
                  ?>
                  <li class="nav-item <?= $menuClass ?>">
                     <a href="" class="nav-link <?= $classActiveReport ?>">
                        <i class="nav-icon far fa-calendar"></i>
                        <p>
                           Laporan
                           <i class="fas fa-angle-left right"></i>
                           <!-- <span class="badge badge-light right">4</span> -->
                        </p>
                     </a>
                     <ul class="nav nav-treeview">
                        <li class="nav-item">
                           <?php
                           if (
                              $this->uri->segment(2) == 'alokasi'
                           ) {
                              $classActiveAlokasi = 'active';
                           } else {
                              $classActiveAlokasi = '';
                           }
                           ?>
                           <a href="<?= base_url('report/alokasi') ?>" class="nav-link <?= $classActiveAlokasi ?>">
                              <i class="far fa-circle nav-icon"></i>
                              <p class="font-italic">Alokasi aset</p>
                           </a>
                        </li>
                        <li class="nav-item">
                           <?php
                           if (
                              $this->uri->segment(2) == 'rekap'
                           ) {
                              $classActiveRekap = 'active';
                           } else {
                              $classActiveRekap = '';
                           }
                           ?>
                           <a href="<?= base_url('report/rekap') ?>" class="nav-link <?= $classActiveRekap ?>">
                              <i class="far fa-circle nav-icon"></i>
                              <p class="font-italic">Rekap tahunan</p>
                           </a>
                        </li>
                        <li class="nav-item">
                           <?php
                           if (
                              $this->uri->segment(2) == 'penyusutan'
                           ) {
                              $classActivePenyusutan = 'active';
                           } else {
                              $classActivePenyusutan = '';
                           }
                           ?>
                           <a href="<?= base_url('report/penyusutan') ?>" class="nav-link <?= $classActivePenyusutan ?>">
                              <i class="far fa-circle nav-icon"></i>
                              <p class="font-italic">Rekap Penyusutan</p>
                           </a>
                        </li>
                        <li class="nav-item">
                           <?php
                           if ($this->uri->segment(2) == 'kir') {
                              $classActiveKir = 'active';
                           } else {
                              $classActiveKir = '';
                           }
                           ?>
                           <a href="<?= base_url('report/kir') ?>" class="nav-link <?= $classActiveKir ?>">
                              <i class="far fa-circle nav-icon"></i>
                              <p class="font-italic">KIR</p>
                           </a>
                        </li>
                     </ul>
                  </li>
               </ul>
            </nav>
            <!-- /.sidebar-menu -->
         </div>
         <!-- /.sidebar -->
      </aside>

      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
         <!-- Content Header (Page header) -->
         <section class="content-header p-2">
            <div class="container-fluid">
               <div class="row">
                  <div class="w-100" id="edit" style="height: 36px;">
                  </div>
               </div>
            </div><!-- /.container-fluid -->
         </section>

         <!-- Main content -->
         <section class="content">
            <div class="container-fluid">