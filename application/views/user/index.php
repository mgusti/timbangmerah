<script>window.currentUserEmail = <?= json_encode(strtolower((string) $this->session->userdata('email'))) ?>;</script>
<div class="row">
   <div class="col-12">
      <div class="card text-sm">
         <div class="card-header p-2">
            <ul class="nav nav-pills">
               <li class="nav-item"><a class="nav-link active" href="#tab-users" data-toggle="tab"><i class="fas fa-users mr-1"></i> Users</a></li>
               <li class="nav-item"><a class="nav-link" href="#tab-roles" data-toggle="tab" id="tabRolesLink"><i class="fas fa-user-shield mr-1"></i> Role & Permission</a></li>
            </ul>
         </div>
         <div class="card-body">
            <div class="tab-content">
               <div class="tab-pane active" id="tab-users">
                  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:8px;">
                     <div class="text-muted small">Kelola akun pengguna. Akses menu dibatasi berdasarkan role & permission.</div>
                     <button class="btn btn-primary btn-sm" id="btnAddUser"><i class="fas fa-plus"></i> Tambah User</button>
                  </div>

                  <div class="table-responsive">
                     <table id="tbUsers" class="table table-sm table-hover display responsive nowrap" style="width:100%;">
                        <thead>
                           <tr>
                              <th>No</th>
                              <th>Nama</th>
                              <th>Email</th>
                              <th>Role</th>
                              <th>Status</th>
                              <th>Dibuat</th>
                              <th>Aksi</th>
                           </tr>
                        </thead>
                        <tbody></tbody>
                     </table>
                  </div>
               </div>

               <div class="tab-pane" id="tab-roles">
                  <div class="row">
                     <div class="col-lg-5">
                        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap" style="gap:8px;">
                           <div class="text-muted small">Buat role dan atur hak akses menu/modul.</div>
                           <button class="btn btn-primary btn-sm" id="btnAddRole"><i class="fas fa-plus"></i> Tambah Role</button>
                        </div>
                        <div class="table-responsive">
                           <table class="table table-sm table-hover" id="tbRoles" style="width:100%;">
                              <thead>
                                 <tr>
                                    <th>Role</th>
                                    <th class="text-center">User</th>
                                    <th>Aksi</th>
                                 </tr>
                              </thead>
                              <tbody></tbody>
                           </table>
                        </div>
                        <div class="small text-muted">Catatan: Role Admin (ID 1) selalu punya akses penuh.</div>
                     </div>
                     <div class="col-lg-7">
                        <div class="card card-outline card-secondary mb-0">
                           <div class="card-header py-2">
                              <strong id="permRoleTitle">Permission Role</strong>
                              <div class="small text-muted" id="permRoleSubtitle">Pilih role lalu centang modul yang boleh diakses.</div>
                           </div>
                           <div class="card-body">
                              <form id="formRolePermissions">
                                 <input type="hidden" id="perm_role_id" name="role_id">
                                 <div id="permModules" class="row">
                                    <?php foreach ($modules as $key => $label) : ?>
                                       <div class="col-md-6">
                                          <div class="custom-control custom-checkbox mb-2">
                                             <input type="checkbox" class="custom-control-input perm-module" id="perm_<?= htmlspecialchars($key) ?>" name="modules[]" value="<?= htmlspecialchars($key) ?>">
                                             <label class="custom-control-label" for="perm_<?= htmlspecialchars($key) ?>"><?= htmlspecialchars($label) ?></label>
                                          </div>
                                       </div>
                                    <?php endforeach; ?>
                                 </div>
                                 <div class="alert alert-info py-2 px-3 small d-none" id="permAdminNote">
                                    Role Admin selalu punya akses penuh.
                                 </div>
                                 <div class="text-right">
                                    <button type="submit" class="btn btn-primary btn-sm" id="btnSavePerms" disabled><i class="fas fa-save"></i> Simpan Permission</button>
                                 </div>
                              </form>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>

   </section>
</div>

<!-- Modal User -->
<div class="modal fade" id="modalUser" tabindex="-1" role="dialog" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="modalUserTitle">Tambah User</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form id="formUser">
            <div class="modal-body">
               <input type="hidden" name="id" id="user_id">
               <div class="form-row">
                  <div class="form-group col-md-6">
                     <label class="small font-weight-bold">Nama Depan <span class="text-danger">*</span></label>
                     <input type="text" class="form-control form-control-sm" name="nama_depan" id="nama_depan" required>
                  </div>
                  <div class="form-group col-md-6">
                     <label class="small font-weight-bold">Nama Belakang</label>
                     <input type="text" class="form-control form-control-sm" name="nama_belakang" id="nama_belakang">
                  </div>
               </div>
               <div class="form-group">
                  <label class="small font-weight-bold">Email <span class="text-danger">*</span></label>
                  <input type="email" class="form-control form-control-sm" name="email" id="user_email" required>
               </div>
               <div class="form-row">
                  <div class="form-group col-md-6">
                     <label class="small font-weight-bold">Role <span class="text-danger">*</span></label>
                     <select class="form-control form-control-sm" name="role_id" id="role_id" required>
                        <?php foreach ($roles as $role) : ?>
                           <option value="<?= $role->id ?>"><?= htmlspecialchars(ucwords($role->role)) ?></option>
                        <?php endforeach; ?>
                     </select>
                  </div>
                  <div class="form-group col-md-6">
                     <label class="small font-weight-bold">Status <span class="text-danger">*</span></label>
                     <select class="form-control form-control-sm" name="is_active" id="is_active">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                     </select>
                  </div>
               </div>
               <div class="form-group mb-1">
                  <label class="small font-weight-bold">Password <span id="passwordHint" class="text-danger">*</span></label>
                  <input type="password" class="form-control form-control-sm" name="password" id="password" autocomplete="new-password">
                  <small class="text-muted" id="passwordHelp">Minimal 6 karakter. Kosongkan saat edit jika tidak ingin mengubah password.</small>
               </div>
               <div class="alert alert-warning py-2 px-3 mt-2 mb-0 small d-none" id="selfEditNote">
                  Anda sedang mengedit akun sendiri: role dan status tidak dapat diubah.
               </div>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
               <button type="submit" class="btn btn-primary btn-sm" id="btnSaveUser">Simpan</button>
            </div>
         </form>
      </div>
   </div>
</div>

<!-- Modal Role -->
<div class="modal fade" id="modalRole" tabindex="-1" role="dialog" aria-hidden="true">
   <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="modalRoleTitle">Tambah Role</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form id="formRole">
            <div class="modal-body">
               <input type="hidden" name="id" id="role_row_id">
               <div class="form-group mb-0">
                  <label class="small font-weight-bold">Nama Role <span class="text-danger">*</span></label>
                  <input type="text" class="form-control form-control-sm" name="role" id="role_name" required>
               </div>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
               <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            </div>
         </form>
      </div>
   </div>
</div>
