// var url = $(location).attr('href')
// var segment = url.split( '/' )
// console.log(segment[4]);

// $('.nav-sidebar').find('a').click(function () {
//     // $(this).addClass('active');
//     $(this).addClass('active')
// });

// console.log(window.location == this.location);
// if (window.location == this.location) {
//     $('ul.nav a').addClass('active')
// }

// setInterval(function() {
//     var date = new Date();
//     $('#clock-wrapper').html(
//         date.getHours() + " : " + date.getMinutes() + " : " + date.getSeconds()
//         );
// }, 500);
// $('#darkmode').on('click', function () {
//    // $('body').addClass('dark-mode');
//    $.ajax({
//       type: "post",
//       url: base_url + "switch_mode",
//       dataType: "json",
//       success: function (response) {
//          console.log(response);
//       }
//    });
// });

$(document).ready(function(){
   setInterval('updateClock()', 1000);
});

function updateClock (){
   var currentTime = new Date ( );
   var currentHours = currentTime.getHours ( );
   var currentMinutes = currentTime.getMinutes ( );
   var currentSeconds = currentTime.getSeconds ( );
 
       // Pad the minutes and seconds with leading zeros, if required
   currentMinutes = ( currentMinutes < 10 ? "0" : "" ) + currentMinutes;
   currentSeconds = ( currentSeconds < 10 ? "0" : "" ) + currentSeconds;
 
       // Choose either "AM" or "PM" as appropriate
   var timeOfDay = ( currentHours < 12 ) ? "AM" : "PM";
 
       // Convert the hours component to 12-hour format if needed
   currentHours = ( currentHours > 12 ) ? currentHours - 12 : currentHours;
 
       // Convert an hours component of "0" to "12"
   currentHours = ( currentHours == 0 ) ? 12 : currentHours;
 
       // Compose the string for display
   var currentTimeString = currentHours + ":" + currentMinutes + ":" + currentSeconds + " " + timeOfDay;
       
   $("#clock-wrapper").html(currentTimeString);	  	
}

$('#darkmode').on('click', function () {
   $.ajax({
      type: "post",
      url: base_url + 'profil/switch_mode',
      data: $('#fMode').serialize(),
      dataType: "JSON",
      success: function (response) {
         if (response.mode == 'dark') {
            $('body').addClass('dark-mode');  
         } else {
            $('body').removeClass('dark-mode');   
         }
      }
   });
});

$(".backup").on("click", function() {
   $('.backup').html('<i class="fas fa-spinner fa-spin fa-lg"></i>');
   $.ajax({
      url: base_url + 'db_backup/backup', 
      success: function(response) {
         if (response) {
            $('.backup').html('<i class="fa fa-download"></i> Backup Database');
            toastr.success('Back up database berhasil')
         }
      },
      error: function() {
         toastr.error('Terjadi kesalahan! periksa koneksi internet lalu muat kembali halaman');
      }
   });
});
