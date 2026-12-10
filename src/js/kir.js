var tbKir;
var kirQr;

function initKirQr(text) {
   var el = document.getElementById('kir-qrcode');
   if (!el) return;
   el.innerHTML = '';
   kirQr = new QRCode(el, {
      text: text,
      width: 180,
      height: 180,
      colorDark: '#000000',
      colorLight: '#ffffff',
      correctLevel: QRCode.CorrectLevel.H
   });
}

function getKirQrDataUrl() {
   var el = document.getElementById('kir-qrcode');
   if (!el) return null;
   var canvas = el.querySelector('canvas');
   if (canvas) return canvas.toDataURL('image/png');
   var img = el.querySelector('img');
   if (img && img.src) return img.src;
   return null;
}

$(function () {
   if (!$('#tbKir').length) return;

   tbKir = $("#tbKir").DataTable({
      processing: true,
      serverSide: true,
      responsive: true,
      order: [],
      ajax: {
         url: base_url + "report/getAllKir",
         type: "POST",
         data: function (d) {
            d.id_ruangan = $('#kir_ruangan').val();
         }
      },
      language: {
         url: base_url + 'src/json/id.json',
      },
      pageLength: 10,
      lengthMenu: [
         [5, 10, 25, 50, 100, 1000],
         ['5 baris', '10 baris', '25 baris', '50 baris', '100 baris', '1000 baris']
      ],
      columns: [
         { data: null, orderable: false },
         { data: "kkp_nama_barang" },
         {
            data: "no_inventaris",
            render: function (data, type, row) {
               return row.no_inventaris.inv + '<br/>' + '<span class="border-top border-dark">' + row.no_inventaris.lbl + '(' + row.no_inventaris.idx + ')</span>';
            },
            className: "text-center"
         },
         { data: "thn_perolehan", className: "text-center" },
         { data: "merk" },
         { data: "tipe" },
         { data: "ukuran_cc" },
         { data: "bahan" },
         { data: "kondisi" }
      ],
      buttons: [
         {
            extend: 'excelHtml5',
            text: '<i class="fas fa-file-excel"></i> Excel',
            titleAttr: 'Export Excel',
            title: 'KIR - Kartu Inventaris Ruangan',
            className: "btn btn-sm btn-outline-success"
         },
         {
            text: '<i class="fas fa-sync-alt"></i>',
            titleAttr: 'Refresh',
            action: function () {
               $('#tbKir').DataTable().ajax.reload();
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
      pagingType: 'simple'
   });

   tbKir.on('draw.dt', function () {
      var info = tbKir.page.info();
      tbKir.column(0, { search: 'applied', order: 'applied', page: 'applied' }).nodes().each(function (cell, i) {
         cell.innerHTML = i + 1 + info.start;
      });
   });

   $('#kir_ruangan').select2({
      ajax: {
         url: base_url + "report/remoteRuangan",
         dataType: "json",
         type: "post",
         delay: 250,
         data: function (params) {
            return { search: params.term };
         },
         processResults: function (data) {
            return { results: data };
         },
         cache: true
      },
      placeholder: 'Pilih ruangan...',
      theme: 'bootstrap4',
      dropdownAutoWidth: true,
      language: "id",
      minimumInputLength: 0
   });

   $('#kir_ruangan').on('select2:open', function () {
      var searchField = $(this).data('select2').dropdown.$search;
      if (searchField && searchField.length) {
         var searchVal = searchField.val();
         if (!searchVal) searchField.trigger('input');
      }
   });

   $('#kir_ruangan').on('change', function () {
      var id = $(this).val();
      if (!id) {
         $('#kir-info').hide();
         tbKir.ajax.reload();
         return;
      }
      $.getJSON(base_url + 'report/getRuanganDetail/' + id, function (res) {
         if (res) {
            $('#kir-nama-ruangan').text(res.ruangan || '-');
            var detail = [];
            if (res.gedung) detail.push(res.gedung);
            if (res.karu) detail.push('Penanggung jawab: ' + res.karu);
            $('#kir-detail-ruangan').text(detail.join(' | '));
            var url = base_url + 'kir/ruangan/' + res.id;
            $('#kir-link-text').text(url);
            $('#btn-open-link').attr('href', url);
            initKirQr(url);
            $('#kir-info').show();
         }
      });
      tbKir.ajax.reload();
   });

   $('#btn-download-qr').on('click', function () {
      var dataUrl = getKirQrDataUrl();
      if (!dataUrl) {
         toastr.warning('QR belum tersedia. Pilih ruangan terlebih dahulu.');
         return;
      }
      var nama = ($('#kir-nama-ruangan').text() || 'ruangan').replace(/[^a-z0-9\-]+/gi, '_').toLowerCase();
      var a = document.createElement('a');
      a.href = dataUrl;
      a.download = 'qr_kir_' + nama + '.png';
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
   });
});