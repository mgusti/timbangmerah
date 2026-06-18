var tPenyusutan = $("#tPenyusutan").DataTable({
   processing: true,
   serverSide: true,
   responsive: true,
   lengthChange: false,
   pageLength: 10,
   lengthMenu: [
      [5, 10, 25, 50, 100, 1000],
      ['5 baris', '10 baris', '25 baris', '50 baris', '100 baris', '1000 baris']
   ],
   order: [],
   ajax: {
      url: base_url + "report/getAllPenyusutanAset",
      type: "POST",
      data: function(d){
         d.thn_selected = $('[name=thn_selected]').val();
      }
   },
   language: {
      url: base_url + 'src/json/id.json',
   },
   columns: [
      {data: null},
      {data: 'nama_barang'},
      {data: 'kdper'},
      {data: 'uraian', visible: false},
      {data: 'kd_penyusutan', visible: false},
      {data: 'masa_manfaat'},
      {data: 'thn_perolehan'},
      {data: 'sumber'},
      {data: 'harga_satuan'},
      {data: 'penyusutan_per_tahun'},
      {data: 'nilai_aset'},
   ],
   columnDefs: [
      {
         targets: [0, -1],
         orderable: false
      },
      {
         targets: [0, 4, 5, 6, ,7, ,8 , 9, -1],
         className: 'text-center'
      },
   ],
    buttons: [
       {
          extend:    'excelHtml5',
          text:      '<i class="fas fa-file-excel"></i> Excel',
          titleAttr: 'Export Excel',
          title: 'Data Penyusutan Aset',
          className: "btn btn-sm btn-outline-success"
       },
       {
             text: '<i class="fas fa-sync-alt"></i>',
             titleAttr: 'Refresh',
             action: function ( e, dt, node, config ) {
                $('#tPenyusutan').DataTable().ajax.reload()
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
       }
    ],
    dom:
       "<'row'<'col-12 d-flex align-items-center gap-2 py-1'B>>" +
       "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6 text-right'f>>" +
       "<'row'<'col-sm-12'tr>>" +
       "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 text-right'p>>",
   pagingType: 'simple',
   })
tPenyusutan.on('draw.dt', function () {
   var info = tPenyusutan.page.info();
   tPenyusutan.column(0, { search: 'applied', order: 'applied', page: 'applied' }).nodes().each(function (cell, i) {
       cell.innerHTML = i + 1 + info.start;
   })
})

$('#thn').on('change', function () {
   var thnSelected = $(this).val()
   var penyusutanTittleThn = $('#penyusutan-tittle-thn').text()
   $('#penyusutan-tittle-thn').text(function (i, v){
      return v === penyusutanTittleThn ? thnSelected : penyusutanTittleThn
   })
   $('#tPenyusutan').DataTable().ajax.reload()
})