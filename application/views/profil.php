<div class="row">
   <div class="col-md-4">

      <!-- Profile Image -->
      <div class="card card-primary card-outline">
         <div class="card-body box-profile">
            <div class="text-center">
               <img class="profile-user-img img-circle" src="<?= base_url('src/img/') . $image ?>" alt="User profile picture">
            </div>
            <p class="text-center text-xs user-email  pt-1"><cite></cite></p>

            <h3 class="profile-username text-center"><?= ucwords($nama_depan . ' ' . $nama_belakang) ?></h3>

            <p class="text-muted text-center"><?= $role ?></p>

            <ul class="list-group list-group-unbordered mb-3">
               <li class="list-group-item">
                  <span>Bergabung sejak<cite class="float-right font-weight-bold text-xs"><?= $date_created ?></cite></span>
               </li>
            </ul>
         </div>
         <!-- /.card-body -->
      </div>
      <!-- /.card -->

   </div>
   <!-- /.col -->
   <div class="col-md-8">
      <div class="card">
         <div class="card-header p-2">
            <ul class="nav nav-pills">
               <li class="nav-item"><a class="nav-link active" href="#edit_profil" data-toggle="tab">Edit Profil</a></li>
               <li class="nav-item"><a class="nav-link" href="#pengaturan" data-toggle="tab">Pengaturan</a></li>
            </ul>
         </div><!-- /.card-header -->
         <div class="card-body">
            <div class="tab-content">
               <div class="active tab-pane" id="edit_profil">
                  <form id="fProfil" enctype="multipart/form-data" class="pl-2 pr-2">
                     <input type="hidden" name="id_user">
                     <div class="row">
                        <div class="form-group col-sm-6">
                           <!-- <div class="text-xs font-italic font-weight-bold">Nama depan</div> -->
                           <input type="text" class="form-control" name="nama_depan" placeholder="Nama depan" value="<?= $nama_depan ?>" autocomplete="off">
                        </div>
                        <div class="form-group col-sm-6">
                           <input type="text" class="form-control" name="nama_belakang" placeholder="Nama belakang" value="<?= $nama_belakang ?>" autocomplete="off">
                        </div>
                     </div>
                     <div class="row">
                        <div class="form-group clearfix col-lg-6 justify-content-center align-self-center">
                           <div class="icheck-primary d-inline">
                              <input type="radio" id="rLakiLaki" value="lk" name="jk">
                              <label for="rLakiLaki">
                                 Laki-laki &nbsp &nbsp
                              </label>
                           </div>
                           <div class="icheck-primary d-inline">
                              <input type="radio" id="rPerempuan" value="pr" name="jk">
                              <label for="rPerempuan">
                                 Perempuan
                              </label>
                           </div>
                        </div>
                        <div class="form-group col-lg-6">
                           <input type="date" name="tgl_lahir" class="form-control">
                        </div>
                     </div>
                     <div class="row">
                        <div class="form-group col-sm-12">
                           <input type="email" readonly name="email" class="form-control" placeholder="Email" value="<?= $email ?>">
                        </div>
                     </div>
                     <div class="row">
                        <div class="form-group col-sm-12">
                           <textarea class="form-control" name="alamat" placeholder="Alamat"></textarea>
                        </div>
                     </div>
                     <div class="row">
                        <div class="form-group col-sm-12 text-md">
                           <!-- <label class="form-group" for="profil_image" id="current-img">
                              <img src="<?= base_url('src/img/') . $image ?>" class="img-rounded" width="100" height="100">
                           </label>
                           <input type="file" name="profil_image" class="form-control-file" id="profil_image" size="100">
                           <span id="pError" class="text-danger font-italic"></span> -->

                           <!-- <div class="custom-file">
                              <input type="file" name="profil_image" class="custom-file-input" id="customFile">
                              <label class="custom-file-label" for="customFile"><?= $image ?></label>
                           </div> -->

                           <div class="input-group">
                              <div class="custom-file">
                                 <input type="file" name="profil_image" class="custom-file-input" id="inputGroupFile04">
                                 <label class="custom-file-label curent-img" for="inputGroupFile04">Choose file</label>
                              </div>
                              <div class="input-group-append">
                                 <button class="btn btn-outline-danger" type="button"><i class="fas fa-trash-alt"></i></button>
                              </div>
                           </div>
                           <span id="pError" class="text-danger font-italic text-xs"></span>
                        </div>
                     </div>
                     <div class="row">
                        <div class="form-group col-12">
                           <!-- <button class="btn btn-warning" id="ubah-password">Ubah password</button> -->
                           <div class="float-right">
                              <button type="reset" class="btn btn-secondary">Reset</button>
                              <button type="submit" class="btn btn-primary" id="btn-submit-profil">Simpan</button>
                           </div>
                        </div>
                     </div>
                  </form>
               </div>
               <!-- /.tab-pane -->
               <div class="tab-pane" id="pengaturan">
                  <form id="fMode" class="mb-3">
                     <div class="custom-control custom-switch">
                        <input type="checkbox" name="mode" class="custom-control-input" id="darkmode">
                        <label class="custom-control-label" for="darkmode">Dark mode</label>
                     </div>
                  </form>
                  <div class="text-center">
                     <div class="input-group  mb-3">
                        <button type="button" class="btn btn-outline-primary backup" style="width: 200px"><i class="fa fa-download mr-2"></i>Backup Database</button>
                     </div>
                     <div class="input-group">
                        <button type="button" id="toggle-change-password" class="btn btn-warning" style="width: 200px"><i class="fas fa-user-cog mr-2"></i>Ubah Password</button>
                     </div>
                     <div>
                        <form id="form-confirm-password">
                           <div class="input-group">
                              <input type="password" class="form-control is-invalid" name="current_pw" placeholder="Masukan password anda" autocomplete="off">
                              <div class="input-group-append">
                                 <button type="submit" class="btn btn-outline-danger" id="btn-change-paswword" type="button"><i class="fas fa-times"></i></button>
                              </div>
                           </div>
                           <div class="text-left text-danger text-xs font-italic ml-1 d-none" id="error-msg"></div>
                        </form>
                        <form id="form-change-password">
                           <div class="mb-2">
                              <div class="input-group">
                                 <input type="password" name="password1" class="form-control" placeholder="Masukan password baru">
                              </div>
                              <div class="text-left text-danger text-xs font-italic ml-1 d-none" id="pw1-error-msg"></div>
                           </div>
                           <div class="mb-2">
                              <div class="input-group">
                                 <input type="password" name="password2" class="form-control" placeholder="Ulangi password baru">
                              </div>
                              <div class="text-left text-danger text-xs font-italic ml-1 d-none" id="pw2-error-msg"></div>
                           </div>
                           <div class="text-left">
                              <div class="float-right">
                                 <button type="button" class="btn btn-secondary mr-2" id="btn-tutup-change-password">Tutup</button>
                                 <button type="reset" class="btn btn-warning">Reset</button>
                                 <button type="submit" class="btn btn-primary">Ubah password</button>
                              </div>
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
               <!-- /.tab-pane -->
            </div>
            <!-- /.tab-content -->
         </div><!-- /.card-body -->
      </div>
      <!-- /.card -->
   </div>
   <!-- /.col -->
</div>




</section>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->