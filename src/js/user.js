var tbUsers;

$(function () {
   if ($('#tbUsers').length) {
      tbUsers = $('#tbUsers').DataTable({
         processing: true,
         responsive: true,
         ajax: {
            url: base_url + 'user/getAll',
            type: 'GET'
         },
         columns: [
            { data: 0 },
            { data: 1 },
            { data: 2 },
            { data: 3 },
            { data: 4, className: 'text-center' },
            { data: 5 },
            { data: 6, orderable: false, className: 'text-nowrap' }
         ],
         language: { url: base_url + 'src/json/id.json' },
         pageLength: 10,
         lengthMenu: [
            [5, 10, 25, 50, 100],
            ['5 baris', '10 baris', '25 baris', '50 baris', '100 baris']
         ],
         dom:
            "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6 text-right'f>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 text-right'p>>",
         pagingType: 'simple'
      });

      $('#btnAddUser').on('click', function () {
         resetUserForm();
         $('#modalUserTitle').text('Tambah User');
         $('#password').prop('required', true);
         $('#passwordHint').show();
         $('#passwordHelp').text('Minimal 6 karakter.');
         $('#selfEditNote').addClass('d-none');
         $('#role_id').prop('disabled', false);
         $('#is_active').prop('disabled', false);
         $('#modalUser').appendTo('body').modal('show');
      });

      $('#formUser').on('submit', function (e) {
         e.preventDefault();
         var id = $('#user_id').val();
         var url = id ? (base_url + 'user/update') : (base_url + 'user/add');
         var $btn = $('#btnSaveUser');
         $btn.prop('disabled', true).text('Menyimpan...');
         $.ajax({
            url: url,
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (res) {
               if (res.status === 'success') {
                  toastr.success(res.message);
                  $('#modalUser').modal('hide');
                  tbUsers.ajax.reload(null, false);
               } else {
                  toastr.error(res.message || 'Gagal menyimpan data.');
               }
            },
            error: function () {
               toastr.error('Terjadi kesalahan server.');
            },
            complete: function () {
               $btn.prop('disabled', false).text('Simpan');
            }
         });
      });
   }

   // Roles tab
   if ($('#tbRoles').length) {
      loadRoles();

      $('#tabRolesLink').on('shown.bs.tab', function () {
         loadRoles();
      });

      $('#btnAddRole').on('click', function () {
         $('#role_row_id').val('');
         $('#role_name').val('');
         $('#modalRoleTitle').text('Tambah Role');
         $('#modalRole').appendTo('body').modal('show');
      });

      $('#formRole').on('submit', function (e) {
         e.preventDefault();
         $.post(base_url + 'user/saveRole', $(this).serialize(), function (res) {
            if (res.status === 'success') {
               toastr.success(res.message);
               $('#modalRole').modal('hide');
               loadRoles(true);
            } else {
               toastr.error(res.message || 'Gagal menyimpan role.');
            }
         }, 'json').fail(function () {
            toastr.error('Terjadi kesalahan server.');
         });
      });

      $('#formRolePermissions').on('submit', function (e) {
         e.preventDefault();
         var roleId = $('#perm_role_id').val();
         if (!roleId) {
            toastr.warning('Pilih role terlebih dahulu.');
            return;
         }
         var $btn = $('#btnSavePerms');
         $btn.prop('disabled', true).text('Menyimpan...');
         $.post(base_url + 'user/saveRolePermissions', $(this).serialize(), function (res) {
            if (res.status === 'success') {
               toastr.success(res.message);
               loadRoles(false);
            } else {
               toastr.error(res.message || 'Gagal menyimpan permission.');
            }
         }, 'json').fail(function () {
            toastr.error('Terjadi kesalahan server.');
         }).always(function () {
            $btn.prop('disabled', false).html('<i class="fas fa-save"></i> Simpan Permission');
         });
      });
   }
});

function resetUserForm() {
   $('#formUser')[0].reset();
   $('#user_id').val('');
   $('#role_id').prop('disabled', false);
   $('#is_active').prop('disabled', false);
}

function editUser(id) {
   $.getJSON(base_url + 'user/getById/' + id, function (row) {
      if (!row) {
         toastr.error('Data user tidak ditemukan.');
         return;
      }
      resetUserForm();
      $('#modalUserTitle').text('Edit User');
      $('#user_id').val(row.id);
      $('#nama_depan').val(row.nama_depan || '');
      $('#nama_belakang').val(row.nama_belakang || '');
      $('#user_email').val(row.email || '');
      $('#role_id').val(row.role_id);
      $('#is_active').val(String(row.is_active));
      $('#password').val('').prop('required', false);
      $('#passwordHint').hide();
      $('#passwordHelp').text('Kosongkan jika tidak ingin mengubah password. Minimal 6 karakter bila diisi.');

      var myEmail = (typeof window.currentUserEmail !== 'undefined') ? String(window.currentUserEmail).toLowerCase() : '';
      var rowEmail = (row.email || '').toLowerCase();
      var isSelf = myEmail && rowEmail && myEmail === rowEmail;
      if (isSelf) {
         $('#selfEditNote').removeClass('d-none');
         $('#role_id').prop('disabled', true);
         $('#is_active').prop('disabled', true);
      } else {
         $('#selfEditNote').addClass('d-none');
         $('#role_id').prop('disabled', false);
         $('#is_active').prop('disabled', false);
      }

      $('#modalUser').appendTo('body').modal('show');
   }).fail(function () {
      toastr.error('Gagal mengambil data user.');
   });
}

function toggleUser(id) {
   if (!confirm('Ubah status aktif user ini?')) return;
   $.post(base_url + 'user/toggleActive/' + id, {}, function (res) {
      if (res.status === 'success') {
         toastr.success(res.message);
         tbUsers.ajax.reload(null, false);
      } else {
         toastr.error(res.message || 'Gagal mengubah status.');
      }
   }, 'json').fail(function () {
      toastr.error('Terjadi kesalahan server.');
   });
}

function loadRoles(keepSelection) {
   var selected = keepSelection ? $('#perm_role_id').val() : ($('#perm_role_id').val() || '');
   $.getJSON(base_url + 'user/getRoles', function (res) {
      var rows = res.data || [];

      // refresh role dropdown in user form
      var $roleSelect = $('#role_id');
      var currentRoleVal = $roleSelect.val();
      if ($roleSelect.length) {
         $roleSelect.empty();
         rows.forEach(function (r) {
            $roleSelect.append('<option value="' + r.id + '">' + escapeHtml(ucwordsJs(r.role)) + '</option>');
         });
         if (currentRoleVal && $roleSelect.find('option[value="' + currentRoleVal + '"]').length) {
            $roleSelect.val(currentRoleVal);
         }
      }

      var $tbody = $('#tbRoles tbody');
      $tbody.empty();
      if (!rows.length) {
         $tbody.append('<tr><td colspan="3" class="text-center text-muted">Belum ada role.</td></tr>');
         return;
      }
      rows.forEach(function (r) {
         var isAdmin = parseInt(r.id, 10) === 1;
         var actions = ''
            + '<button class="btn btn-xs btn-outline-info mr-1" onclick="selectRolePerm(' + r.id + ')"><i class="fas fa-key"></i> Akses</button>'
            + '<button class="btn btn-xs btn-outline-primary mr-1" onclick="editRole(' + r.id + ', \'' + escapeHtml(r.role) + '\')"><i class="fas fa-edit"></i></button>';
         if (!isAdmin) {
            actions += '<button class="btn btn-xs btn-outline-danger" onclick="deleteRole(' + r.id + ')"><i class="fas fa-trash"></i></button>';
         }
         var activeClass = (String(selected) === String(r.id)) ? ' class="table-active"' : '';
         $tbody.append('<tr' + activeClass + '>'
            + '<td>' + escapeHtml(ucwordsJs(r.role)) + (isAdmin ? ' <span class="badge badge-primary">Full Access</span>' : '') + '</td>'
            + '<td class="text-center">' + (r.user_count || 0) + '</td>'
            + '<td class="text-nowrap">' + actions + '</td>'
            + '</tr>');
      });

      if (selected) {
         selectRolePerm(selected, true);
      }
   }).fail(function () {
      toastr.error('Gagal memuat data role.');
   });
}

function editRole(id, name) {
   $('#role_row_id').val(id);
   $('#role_name').val(name || '');
   $('#modalRoleTitle').text('Edit Role');
   $('#modalRole').appendTo('body').modal('show');
}

function deleteRole(id) {
   if (!confirm('Hapus role ini?')) return;
   $.post(base_url + 'user/deleteRole/' + id, {}, function (res) {
      if (res.status === 'success') {
         toastr.success(res.message);
         if (String($('#perm_role_id').val()) === String(id)) {
            clearPermForm();
         }
         loadRoles();
      } else {
         toastr.error(res.message || 'Gagal menghapus role.');
      }
   }, 'json').fail(function () {
      toastr.error('Terjadi kesalahan server.');
   });
}

function selectRolePerm(roleId, silent) {
   $.getJSON(base_url + 'user/getRolePermissions/' + roleId, function (res) {
      if (res.status !== 'success') {
         if (!silent) toastr.error(res.message || 'Gagal memuat permission.');
         return;
      }
      var role = res.role || {};
      var perms = res.permissions || [];
      var isAdmin = parseInt(role.id, 10) === 1;
      $('#perm_role_id').val(role.id);
      $('#permRoleTitle').text('Permission: ' + ucwordsJs(role.role || 'Role'));
      $('#permRoleSubtitle').text(isAdmin ? 'Role admin memiliki akses penuh ke semua modul.' : 'Centang modul yang boleh diakses role ini.');
      $('.perm-module').prop('checked', false);
      perms.forEach(function (m) {
         $('#perm_' + cssEscape(m)).prop('checked', true);
      });
      $('.perm-module').prop('disabled', isAdmin);
      $('#btnSavePerms').prop('disabled', isAdmin);
      if (isAdmin) {
         // show all checked for clarity
         $('.perm-module').prop('checked', true);
         $('#permAdminNote').removeClass('d-none');
      } else {
         $('#permAdminNote').addClass('d-none');
      }
      // highlight row
      $('#tbRoles tbody tr').removeClass('table-active');
      $('#tbRoles tbody tr').each(function () {
         if ($(this).find('button[onclick*="selectRolePerm(' + role.id + ')"]').length) {
            $(this).addClass('table-active');
         }
      });
   }).fail(function () {
      if (!silent) toastr.error('Gagal memuat permission role.');
   });
}

function clearPermForm() {
   $('#perm_role_id').val('');
   $('#permRoleTitle').text('Permission Role');
   $('#permRoleSubtitle').text('Pilih role lalu centang modul yang boleh diakses.');
   $('.perm-module').prop('checked', false).prop('disabled', false);
   $('#btnSavePerms').prop('disabled', true);
   $('#permAdminNote').addClass('d-none');
}

function escapeHtml(str) {
   return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
}

function ucwordsJs(str) {
   return String(str || '').toLowerCase().replace(/\b\w/g, function (c) { return c.toUpperCase(); });
}

function cssEscape(str) {
   // simple escape for ids we generate (alphanum/_/-)
   return String(str || '').replace(/[^a-zA-Z0-9_\-]/g, '_');
}
