$(".custom-file-input").on("change", function() {
   var fileName = $(this).val().split("\\").pop();
   $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
});


function resetError(){
   $('#pError').addClass('d-none');
}

load_profil()
function load_profil() {
   $.ajax({
      url: base_url + 'profil/get_user_session',
      dataType: "JSON",
      success: function (response) {
         $('[name="id_user"]').val(response.id);
         $('[name="nama_depan"]').val(response.nama_depan);
         $('[name="nama_belakang"]').val(response.nama_belakang);
         $('#temp-user-name').html(response.nama_depan + ' ' + response.nama_belakang);
         $('.profile-username').html(response.nama_depan + ' ' + response.nama_belakang);
         if (response.jk == 'lk') {
            $('#rLakiLaki').attr('checked', true);
         } else {
            $('#rPerempuan').attr('checked', true);
         }
         $('[name="tgl_lahir"]').val(response.tgl_lahir);
         $('.user-email').children().html(response.email);
         $('[name="alamat"]').val(response.alamat);
         $('.curent-img').html(response.image)
         $('.profile-user-img').attr("src", base_url + '/src/img/' + response.image)
         $('#temp-user-image').attr("src", base_url + '/src/img/' + response.image)
         if (response.mode == 'dark') {
            $('#darkmode').attr("checked", true)
         }
         // $('#temp-user-image').attr("src", base_url + '/src/img/default.jpg')
      }
   })
}

$('#fProfil').on('reset', function () {
   load_profil()
   resetError()
});

$('#fProfil').on('submit', function (e) {
   e.preventDefault()
   $.ajax({
      url:base_url + 'profil/edit_profil',
      type:"post",
      data:new FormData(this),
      processData:false,
      contentType:false,
      cache:false,
      async:false,
      dataType: "JSON",
      success: function(response){
         if (response.status == 'failed') {
            $('#btn-submit-profil').html('Simpan')
            $('#pError').removeClass('d-none');
            $('#pError').html(response.msg);
         } else {
            toastr.success('Data pribadi diperbarui')
            load_profil()
            resetError()
         }
      },
      error: function() {
         toastr.error('Terjadi kesalahan! periksa koneksi internet lalu muat kembali halaman');
      }
   });
});

// $('#ubah-password').click(function (e) { 
//    e.preventDefault();
//    console.log('ubah pw')
// })

$('#form-confirm-password').hide()
$('#form-change-password').hide()


$('#toggle-change-password').on('click', function () {
   $(this).hide(200)
   $('#form-confirm-password').show(400)
   $('[name="current_pw"]').focus()
})

$('[name="current_pw"]').bind('keyup', function () {
   $('#error-msg').removeClass('d-none')
   $('#error-msg').addClass('d-none')
   if ($(this).val().length <= 4) {  
      $('[name="current_pw"]').addClass('is-invalid')
      $('#btn-change-paswword').removeClass('btn-outline-primary').addClass('btn-outline-danger');
      $('#btn-change-paswword').html('<i class="fas fa-times"></i>')
   } else {
      $('[name="current_pw"]').removeClass('is-invalid')
      $('#btn-change-paswword').removeClass('btn-outline-danger').addClass('btn-outline-primary');
      $('#btn-change-paswword').html('<i class="fas fa-check"></i>')
   }
})

$('#btn-change-paswword').on('click', function (e) {
   e.preventDefault()
   if ($('[name="current_pw"]').val().length <= 4) {
      $('#form-confirm-password')[0].reset()
      $('#form-confirm-password').hide(200)
      $('#toggle-change-password').show(400)
   }  else {
      var post_pw = $('[name="current_pw"]').val()
      $.ajax({
         type: "POST",
         url: base_url + "profil/confirm_password",
         data: {pw:post_pw},
         dataType: "JSON",
         beforeSend: function() {
            $('#btn-change-paswword').html('<i class="fas fa-spinner fa-spin"></i>')
         },
         success: function (response) {
            if (response.status == 'failed') {
               $('#error-msg').html(response.error_msg).removeClass('d-none')
            } else {
               $('#form-confirm-password').hide(200)
               $('#form-change-password').show(400)
               $('[name="password1"]').focus()
            }
         },
         error: function() {
            toastr.error('Terjadi kesalahan, periksa koneksi internet lalu muat ulang halaman!');
         }
      })
   }
})

$('#btn-tutup-change-password').click(function (e) { 
   e.preventDefault()
   $('#form-confirm-password')[0].reset()
   $('#form-change-password').hide(200)
   $('#toggle-change-password').show(400)
   $('[name="current_pw"]').addClass('is-invalid')
   $('#btn-change-paswword').removeClass('btn-outline-primary').addClass('btn-outline-danger')
   $('#btn-change-paswword').html('<i class="fas fa-times"></i>')
})

// $('[name="password1"]').on('change', function () {
//    if ($(this).val().length < 4) {
//       $(this).addClass('is-invalid')
//    }
//    return
// })
$('[name="password1"], [name="password2"]').on('keypress', function() {
   $(this).removeClass('is-invalid')
   $('#pw1-error-msg').addClass('d-none')
   $('#pw2-error-msg').addClass('d-none')
})

$('#form-change-password').on('submit', function (e) {
   var pw1 = $('[name="password1"]')
   var pw2 = $('[name="password2"]')
   var pw1Err = $('#pw1-error-msg')
   var pw2Err = $('#pw2-error-msg')
   e.preventDefault()
   if (pw1.val().length < 4) {
      $(pw1).addClass('is-invalid')
      pw1Err.html('Password minimal 4 karakter').removeClass('d-none')
   } else if (pw1.val() != pw2.val()) {
      $(pw2).addClass('is-invalid')
      pw2Err.html('Konfirmasi gagal, password tidak sama!').removeClass('d-none')
   } else {
      $.ajax({
         type: "POST",
         url: "profil/change_password",
         data: {newPw: pw2.val()},
         dataType: "JSON",
         beforeSend: function () {
            $('#form-change-password').find('button[type=submit]').html('<i class="fas fa-spinner fa-spin"></i>').attr('disabled', true)
         },
         success: function (response) {
            $('#form-change-password').find('button[type=submit]').html('Ubah password').prop('disabled', false)
            if (response.status == 'failed') {
               toastr.error(response.error_msg);
            } else {
               location.replace(base_url)
            }
         }
      })
   }
})