$(document).ready(function() {
   $('body').overlayScrollbars({ });
   $('#formKKP').hide();
})

var table = $('#tbKKP').DataTable({
   processing: true,
   serverSide: true,
    responsive: {
       details: {
          type: 'column',
          target: -1
       }
    },
    lengthChange: true,
    pagingType: 'simple',
    order: [],
   language: {
      url: base_url + 'src/json/id.json',
   },
   ajax: {
      url: base_url + "report/getAllKKP",
      type: "POST"
   },
   columns: [
      {data: 'index'},
      {
         data: "nama_barang",
            render: function ( data, type, row ) {
               return '<div>' + row.nama_barang.nama + ' <span class="badge badge-warning text-right">' + row.nama_barang.jml + '</span></div>'
            }
      },
      {data: 'kdper'},
      {data: 'kd_penyusutan'},
      {data: 'masa_manfaat'},
      {data: 'thn_perolehan'},
      {data: 'label_inventaris', visible: false},
      {data: 'sumber'},
      {data: 'merk', visible: false},
      {data: 'tipe', visible: false},
      {data: 'ukuran_cc', visible: false},
      {data: 'bahan', visible: false},
      {data: 'pabrik', visible: false},
      {data: 'rangka', visible: false},
      {data: 'mesin', visible: false},
      {data: 'nopol', visible: false},
      {data: 'bpkb', visible: false},
      {data: 'harga_satuan'},
      {data: 'penyusutan_per_tahun'},
      {data: 'date_created_for_show', visible: false},
      {data: 'act', orderable:false, className: 'control'},
   ],
   buttons: [
      {
         text: '<i class="fas fa-sync-alt"></i>',
         titleAttr: 'Refresh',
         className: "btn btn-sm btn-outline-secondary",
         action: function ( e, dt, node, config ) {
            $('#tbKKP').DataTable().ajax.reload()
         }
      },
      {
         className: "btnAddKKP btn btn-sm btn-outline-primary",
         text: '<i class="fas fa-plus"></i> Tambah',
         titleAttr: 'Tambah',
          action: function ( e, dt, node, config ) {
             $('div.dt-buttons').hide();
             $('#formKKP').show(400)
             reset()
          }
      },
      {
         extend: 'colvis',
         text: '<i class="fas fa-columns"></i> Kolom',
         postfixButtons: ['colvisRestore'],
         className: "btn btn-sm btn-outline-info"
      }],
   dom:
      "<'row'<'col-12 d-flex align-items-center gap-2 py-1'B>>" +
      "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6 text-right'f>>" +
      "<'row'<'col-sm-12'tr>>" +
       "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 text-right'p>>",
   });

// focus on search box select2
$(document).on("select2:open", () => {
   document.querySelector(".select2-container--open .select2-search__field").focus()
})

   // select2 for kdper/kode barang
$('#kdper').select2({
   ajax: {
      url: base_url + "report/remoteKdPer",
      dataType: "json",
      type: "post",
      delay: 250,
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
   minimumInputLength: 4,
   selectOnClose: true
})
// select2 for kode masa manfaat/penyusutan
$('#kd_penyusutan').select2({
   ajax: {
      url: base_url + "report/remoteKdPenyusutan",
      dataType: "json",
      type: "post",
      delay: 250,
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
   minimumInputLength: 2,
   language: "id",
   selectOnClose: true
})
$('#kd_penyusutan').on('select2:select', function (e) {
   var data = e.params.data.elemen;
   $('#masa_manfaat').val(data + " Tahun")
})

// select2 for label inventaris
$('#label_inventaris').select2({
   ajax: {
      url: base_url + "report/remoteLabelInventaris",
      dataType: "json",
      type: "post",
      delay: 250,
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
   minimumInputLength: 4,
   language: "id",
   selectOnClose: true
})

// select2 nomor inventaris | Tahun perolehan
$('#th_perolehan').select2({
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
   placeholder: 'Pilih',
   theme: 'bootstrap4',
   dropdownAutoWidth : true,
   language: "id",
   selectOnClose: true
})

// select2 asal usul / sumber dana
$('#sumber').select2({
   ajax: {
      url: base_url + "report/remoteSumber",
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
   placeholder: 'Pilih',
   theme: 'bootstrap4',
   dropdownAutoWidth : true,
   language: "id",
   selectOnClose: true
})

// select2 alokasi
$('#alokasi').select2({
   ajax: {
      url: base_url + "report/remoteAlokasi",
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
   placeholder: 'Pilih',
   theme: 'bootstrap4',
   dropdownAutoWidth : true,
   language: "id",
   selectOnClose: true
})

// Inputmask harga satuan
$('#harga_satuan').inputmask("currency",{
   radixPoint:",", 
   groupSeparator: ".", 
   digits: 2,
   prefix: 'Rp ',
   autoGroup: true,
})

// inputmask jumlah
$('#jumlah').inputmask('integer',{
   rightAlign: false,
   min:1,
   max:999
})

// Hitung penyusutan per tahun

$('#harga_satuan').on('change', function () {
   const rupiah = (number)=>{
      return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR"
      }).format(number);
   }

   var masa_manfaat = $('#masa_manfaat').val().replace(/\D/g, '')

   var str = $('#harga_satuan').val().replace(/\D/g, '');
   var harga = str.substring(0,str.length-2)+"."+str.substring(str.length-2);

   var hasil = harga / masa_manfaat
   
   
   $('#penyusutan_per_tahun').val(rupiah(hasil))
})
var formKKPBehavior = "";
function act(id, type) {
   if (type == "edit") {
      $('.control-kondisi').hide()
      $('.control-jumlah').hide();
      formKKPBehavior = "edit"
      $.ajax({
         type: "GET",
         url: base_url + "report/getKKPById/" + id,
         dataType: "JSON",
         success: function(response) {
            $('#formKKP').show(500);
            // $('[name="id"]').val(response.id);
            $('[name="get_date_created_for_update"]').val(response.out.date_created);
            $('[name="nama_barang"]').val(response.out.kkp_nama_barang);
            $('[name="merk"]').val(response.out.merk);
            $('[name="tipe"]').val(response.out.tipe);
            $('[name="ukuran_cc"]').val(response.out.ukuran_cc);
            $('[name="bahan"]').val(response.out.bahan);
            $('[name="pabrik"]').val(response.out.pabrik);
            $('[name="rangka"]').val(response.out.rangka);
            $('[name="mesin"]').val(response.out.mesin);
            $('[name="nopol"]').val(response.out.nopol);
            $('[name="bpkb"]').val(response.out.bpkb);
            var formatHarga = response.out.harga_satuan.replace(".",",")
            $('[name="harga_satuan"]').val(formatHarga);
            $('[name="jumlah"]').val(response.jml);
            $('[name="jumlah_distinct"]').val(response.jml);
            // $('[name="penyusutan_per_tahun"]').val(response.penyusutan_per_tahun)
            // $('[name="kondisi"]').val(response.kondisi);
            // $('[name="label_index"]').val(response.index_label);
            $.getJSON(base_url + "report/getKdPerToUpdate/" + response.out.id_master_kode_aset, function (data) {
               var optValue = new Option(data.text, data.id, true, true);
               $('#kdper').append(optValue).trigger('change');
            })
            $.getJSON(base_url + "report/getKdMasaManfaatToUpdate/" + response.out.id_penyusutan, function (data) {
               var optValue = new Option(data.text, data.id, true, true);
               $('#kd_penyusutan').append(optValue).trigger('change');
               $('[name="masa_manfaat"]').val(data.masa_manfaat + ' Tahun');
            })
            $.getJSON(base_url + "report/getThnPerolehanToUpdate/" + response.out.id_thn_perolehan, function (data) {
               var optValue = new Option(data.text, data.id, true, true);
               $('#th_perolehan').append(optValue).trigger('change');
            })
            $.getJSON(base_url + "report/getLabelInventarisToUpdate/" + response.out.id_label_inventaris, function (data) {
               var optValue = new Option(data.text, data.id, true, true);
               $('#label_inventaris').append(optValue).trigger('change');
            })
            $.getJSON(base_url + "report/getSumberToUpdate/" + response.out.id_sumber, function (data) {
               var optValue = new Option(data.text, data.id, true, true);
               $('#sumber').append(optValue).trigger('change');
            })
            $.getJSON(base_url + "report/getRuanganToUpdate/" + response.out.id_ruangan, function (data) {
               var optValue = new Option(data.text, data.id, true, true);
               $('#alokasi').append(optValue).trigger('change');
            })
         }
      });
   } 
   else {
      var result = confirm('yakah mau hapus data ???');
      if (result) {
         $.ajax({
            type: "POST",
            url: base_url + "report/delKKP/" + id,
            dataType: "JSON",
            success: function(response) {
               if (response.status == 'success') {
                  toastr.info(response.info)
                     $('#tbKKP').DataTable().ajax.reload()
                  } else {
                     console.log('error database');
                  }
            }
         });
      }
   }
}

// Insert with validation table kkp
$(function() {
   $.validator.setDefaults({
      submitHandler: function() {
         if (formKKPBehavior=="edit") {
            var url = base_url + "report/editKKP"
         } else {
            var url = base_url + "report/addKKP"
         }
         $.ajax({
            type: "POST",
            url: url,
            data: $('#formKKP').serialize(),
            dataType: "json",
            success: function(response) {
                if (response.status == 'success') {
                   $('div.dt-buttons').show();
                   reset()
                   $('#formKKP').validate().resetForm();
                   $('#tbKKP').DataTable().ajax.reload()
                   toastr.success(response.info)
                } else {
                   toastr.warning(response.info)
                }
             },
             error: function() {
                $('div.dt-buttons').show();
                reset()
                toastr.error('Terjadi kesalahan sistem!');
             }
         });
      }
   });
   $('#formKKP').validate({
      rules: {
         nama_barang: {
            required: true,
         },
         kdper: {
            required: true,
         },
         kd_penyusutan: {
            required: true,
         },
         masa_manfaat: {
            required: true,
         },
         th_perolehan: {
            required: true,
         },
         label_inventaris: {
            required: true,
         },
         sumber: {
            required: true,
         },
         harga_satuan: {
            required: true
         },
         jumlah: {
            required: true,
            min: 1,
            max: 999
         }
      },
      messages: {
         nama_barang: {
            required: "Nama barang tidak boleh kosong"
         },
         kdper: {
            required: "Kode barang tidak boleh kosong"
         },
         kd_penyusutan: {
            required: "Kode masa manfaat tidak boleh kosong"
         },
         masa_manfaat: {
            required: "Masa manfaat setidaknya 1 tahun"
         },
         th_perolehan: {
            required: "Nomor inventaris tidak boleh kosong"
         },
         label_inventaris: {
            required: "Label inventaris tidak boleh kosong"
         },
         sumber: {
            required: "Asal-usul/Sumber dana tidak boleh kosong"
         },
         harga_satuan: {
            required: "Harga tidak boleh kosong"
         },
         jumlah: {
            required: "Jumlah tidak boleh kosong",
            min: "Jumlah minimal 1",
            max: "Jumlah maksimal 999"
         }
      },
      errorElement: 'span',
      errorPlacement: function(error, element) {
         error.addClass('invalid-feedback');
         element.closest('.form-group').append(error);
      },
      highlight: function(element, errorClass, validClass) {
         $(element).addClass('is-invalid');
      },
      unhighlight: function(element, errorClass, validClass) {
         $(element).removeClass('is-invalid');
      }
   });
});

function reset(){
   formKKPBehavior = "add"
   $('.control-jumlah').show()
   $('.control-kondisi').show()
   $('#formKKP')[0].reset()
   $("#kdper").empty().trigger('change')
   $("#kd_penyusutan").empty().trigger('change')
   $("#th_perolehan").empty().trigger('change')
   $("#label_inventaris").empty().trigger('change')
   $("#sumber").empty().trigger('change')
   $("#alokasi").empty().trigger('change')
}

$('#btnAddKKP').click(function() {
   
})

function btnCancel(){
   $('div.dt-buttons').show();
   reset()
   $('#formKKP').hide(300)
   $('#formKKP').validate().resetForm();
}

function btnReset(){
   reset()
   $('#formKKP').validate().resetForm();
}