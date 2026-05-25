$('#select2thn').select2({
   ajax: {
      url: base_url + "report/remoteThnPerolehan",
      dataType: "json",
      type: "post",
      data: function(params){
         return {
            search: params.term,
         }
      },
      processResults: function (data) {
         return {
            results: data
         };
      },
      cache: true
   },
   language: "id",
   dropdownAutoWidth : true,
})

function load_data(thn, keyword, kategori) {
   $.ajax({
      method:"POST",
      url: base_url + "find/hasil",
      data: {thn: thn, keyword:keyword, kat: kategori},
      beforeSend: function() {
         var html = ''
         html += '<div class="list-group-item m-1">'
         html += '<div class="w-100 text-center"><i class="fas fa-spinner fa-spin fa-lg"> </i> Memuat...</div>'
         html += '</div>'
         $('.list-group').html(html)
      },
      success: function(response) {
         var html = '';
         if (response.count > 0 ) {
            $.each(response.data, function(key, value) {
               html += '<div class="list-group-item m-1">'
               html += '<div class="media">'
               html += '<img class="align-self-center mr-3" width="80" src="'+ base_url +'src/img/default.jpg" alt="Photo">'
               html += '<div class="media-body">'
               html += '<p class="blockquote-footer float-right">Ditambahkan tanggal <strong>' + value.date_created + '</strong></p>'
               html += '<h6><strong>' + value.kkp_nama_barang + '</strong></h6>'
               html += '<div><table><tr>'
               html += '<td class="text-center p-2">' + value.no_inventaris + '</br><span class="border-top border-dark">' + value.label + '</span></td>'
               html += '<td class="col"><strong>' + value.alokasi + '</strong></td>'
               html += '</table></tr></div>'
               html += '</div>'
               html += '</div>'
               html += '</div>'
            })
         } else {
            html += '<div class="list-group-item m-1">'
            html += '<h6 class="w-100 text-center">Tidak ada data ditemukan</h6>'
				html += '</div>'
         }
         $('.list-group').html(html)
      }
   });
}

var timeout = null;
$('#keyword').bind('keyup', function() {
   clearTimeout(timeout);
   timeout = setTimeout(() => {
      var keyLength = $(this).val().length
      var keyword = $(this).val()
      var thn = $("#select2thn").val()
      var kategori = $('#kategori').val()
      if (keyLength >= 1 || thn.length >= 1) {
         load_data(thn, keyword, kategori)
         $(".list-group").removeClass("d-none")
      } else if (keyLength <= 0 && thn == "") {
         $(".list-group").addClass("d-none")
      } else {
         load_data(thn, keyword)
      }
   }, 400);
});

$('#select2thn').change(function () { 
   var thn = $('#select2thn').val();
   var keyword = $('#keyword').val();
   var kategori = $('#kategori').val()
   load_data(thn, keyword, kategori)
   $(".list-group").removeClass("d-none")
   if (thn.length == 0 && keyword.length <= 0 ) {
      $(".list-group").addClass("d-none")
   }
})

$('#kategori').on('change', function() {
   var thn = $('#select2thn').val()
   var keyword = $('#keyword').val()
   var kategori = $('#kategori').val()
   load_data(thn, keyword, kategori)
   $('#keyword').focus()
})

