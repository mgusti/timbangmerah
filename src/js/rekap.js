var tRekap = $("#tRekap").DataTable({
   processing: true,
   serverSide: true,
   responsive: true,
   stateSave: true,
   lengthChange: false,
   order: [],
   ajax: {
      url: base_url + "report/getAllRekap",
      type: "POST",
      data: function(d){
         d.opt_rekap = $('[name=opt_rekap]').val();
         d.opt_id_thn = $('[name=rekap_th_perolehan]').val();
      },
   },
   language: {
      url: base_url + 'src/json/id.json',
   },
   pageLength: 10,
   lengthMenu: [
      [5, 10, 25, 50, 100, 1000],
      ['5 baris', '10 baris', '25 baris', '50 baris', '100 baris', '1000 baris']
   ],
   buttons:[
      {
         extend:    'excelHtml5',
         text:      '<i class="fas fa-file-excel"></i> Excel',
         titleAttr: 'Export Excel',
         title: 'Data Rekap Aset',
         className: "btn btn-sm btn-outline-success"
      },
      {
         text: '<i class="fas fa-sync-alt"></i>',
         titleAttr: 'Refresh',
         action: function ( e, dt, node, config ) {
            $('#tRekap').DataTable().ajax.reload()
         },
         className: "btn btn-sm btn-outline-secondary",
      },
      {
         extend: 'colvis',
         text: '<i class="fas fa-columns"></i> Kolom',
         postfixButtons: ['colvisRestore'],
         className: "btn btn-sm btn-outline-info"
      },
      {
         extend: 'pageLength',
         className: "btn btn-sm btn-outline-secondary"
      },
   ],
   dom:
      "<'row'<'col-12 d-flex align-items-center gap-2 py-1'B>>" +
      "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6 text-right'f>>" +
      "<'row'<'col-sm-12'tr>>" +
      "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 text-right'p>>",
   columnDefs: [
      {
         targets: [0, 1, 2],
         orderable: true
      },
      {
         targets: '_all',
         orderable: false,
         className: 'text-center'
      },
      {
         targets: 2,
         width: '300px'
      },
      {
         targets: [0],
         width: '20'
      }
   ],
   pagingType: 'simple',
})
// tRekap.on('draw.dt', function () {
//     var info = tRekap.page.info();
//     tRekap.column(0, { search: 'applied', order: 'applied', page: 'applied' }).nodes().each(function (cell, i) {
//         cell.innerHTML = i + 1 + info.start;
//     });
// });

// SELECT TAHUN PEROLEHAN
$('#rekap-thn-perolehan').select2({
   ajax: {
      url: base_url + "report/remoteThnPerolehan",
      dataType: "json",
      delay: 350,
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
   placeholder: 'Pilih',
   theme: 'bootstrap4',
   dropdownAutoWidth : true,
   language: "id",
   selectOnClose: true
})
$('#rekap-thn-perolehan').on('select2:select', function (e) {
   var thn = e.params.data.text;
   $('#rekap-tittle-thn').text(thn)
})

var btnRekapOpt = $('#btn-rekap-opt')

btnRekapOpt.on('click', function (e) {
   e.preventDefault()
   // $("[name=rekap_th_perolehan]").empty().trigger('change')
   // $('#tRekap').DataTable().ajax.reload()

   $('#rekap-tittle').text(function (i, v){
      return v === 'TABEL REKAP ASET NOL TAHUN s/d ' ? 'TABEL REKAP ASET TAHUN   ' : 'TABEL REKAP ASET NOL TAHUN s/d '
   })
   
   $('[name=opt_rekap]').val(function (i, v){
      return v === '1' ? '0' : '1'
   })

   $(this).text(function (i, v){
      return v === 'Rekap nol tahun' ? 'Rekap tahunan' : 'Rekap nol tahun'
   })
   
   $("[name=rekap_th_perolehan]").select2('open')

   var btnValue = $(this).text()
   if (btnValue == 'Rekap tahunan') {
      $('.rekap-label').text('Tahun')
   } else {
      $('.rekap-label').text('Sampai dengan tahun')
   }
})

$('[name=rekap_th_perolehan]').on('change', function () {
   $('#tRekap').DataTable().ajax.reload()
})