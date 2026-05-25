var tbAlokasi = $("#tbAlokasi").DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        // stateSave: true,
        order: [],
        ajax: {
            url: base_url + "report/getAllAlokasi",
            type: "POST"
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
            // {data: "index", orderable:false},
            {data: null},
            {data: "kkp_nama_barang"},
            {
                data: "no_inventaris",
                    render: function ( data, type, row ) {
                    return row.no_inventaris.inv + '<br/>' + '<span class="border-top border-dark">' + row.no_inventaris.lbl + '(' + row.no_inventaris.idx + ')</span>';
                }, 
                className: "text-center"
            },
            {data: "thn_perolehan", className: "thn"},
            {data: "merk"},
            {data: "tipe", visible: false},
            {data: "ukuran_cc", visible: false},
            {data: "bahan", visible: false},
            {data: "pabrik", visible: false},
            {data: "rangka", visible: false},
            {data: "mesin", visible: false},
            {data: "nopol", visible: false},
            {data: "bpkb", visible: false},
            {data: "alokasi"},
            {data: "kondisi"},
            {data: "act"}
        ],
        columnDefs: [{
            targets: [-1],
            orderable: false
        }],
        buttons:
        [
            {
                extend:    'excelHtml5',
                text:      '<i class="fas fa-file-excel fa-lg"></i>',
                titleAttr: 'Excel',
                title: 'Data Alokasi Barang',
                className: "btn-dataTable"
            },
            {
                text: '<i class="fas fa-sync-alt fa-lg"></i>',
                titleAttr: 'Refresh',
                action: function ( e, dt, node, config ) {
                    $('#tbAlokasi').DataTable().ajax.reload()
                },
                className: "btn-dataTable",
            },
            {
                extend: 'colvis',
                text: 'Visibilitas Kolom',
                postfixButtons: ['colvisRestore']
            },
            {
                extend: 'pageLength',
            }
        ],
        dom: "<'row'<'col-md-7'B><'col-md-5'f>>" +
            "<'row'<'col-md-12'tr>>" +
            "<'row'<'col-md-6 mt-0'i><'col-md-6'p>>",
});
tbAlokasi.buttons().container().appendTo('#tbKKP_wrapper .col-md-6:eq(0)');
tbAlokasi.on('draw.dt', function () {
    var info = tbAlokasi.page.info();
    tbAlokasi.column(0, { search: 'applied', order: 'applied', page: 'applied' }).nodes().each(function (cell, i) {
        cell.innerHTML = i + 1 + info.start;
    });
});


$('#ruangan').select2({
    ajax: {
        url: base_url + "report/remoteRuangan",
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
            }
        },
        cache: true
    },
    placeholder: 'Pilih',
    theme: 'bootstrap4',
    dropdownAutoWidth : true,
    language: "id"
})

//Open select2 when focus
$(document).on('focus', '.select2-selection.select2-selection--single', function (e) {
    $(this).closest(".select2-container").siblings('select:enabled').select2('open');
});
// steal focus during close - only capture once and stop propogation
$('select.select2').on('select2:closing', function (e) {
    $(e.target).data("select2").$selection.one('focus focusin', function (e) {
      e.stopPropagation()
    })
})

function actAlokasi(id, type) {
    $('html, body').animate({scrollTop:0}, '300');
    if (type == "edit") {
        $.ajax({
            type: "GET",
            url: base_url + "report/getIdEdit/" + id,
            dataType: "JSON",
            success: function (response) {
                if (response.status == 'success') {
                    $('[name="rowId"]').val(response.data.id);
                    $('#modal_update_ruangan').appendTo("body").modal('show')
                    $.getJSON(base_url + "report/getRuanganToUpdate/" + response.data.id_ruangan, function (data) {
                        var optValue = new Option(data.text, data.id, true, true);
                        $('#ruangan').append(optValue).trigger('change');
                    })
                    $('[name="label_index"]').val(response.data.index_label);
                    $('[name="kondisi"]').val(response.data.kondisi);
                }
                else {
                    toastr.warning(response.info)
                }
            },
            error: function() {
                toastr.error('Terjadi kesalahan sistem!');
             }
        });
    } else if (type == "hapus") {
        var result = confirm('Yakin untuk menghapus data ?');
        if (result)
            $.ajax({
               type: "POST",
               url: base_url + "report/delKkpAlokasi/" + id,
               dataType: "JSON",
               success: function(response) {
                  if (response.status == 'success') {
                     toastr.info(response.info)
                     $('#tbAlokasi').DataTable().ajax.reload()
                  } else {
                     console.log(response.info);
                  }
               }
            });
    }
}

// $("#tbAlokasi").on("click", "tr", function() {          
//     console.log($(this).children().eq(3).text())
// });

function resetModalEditAlokasi() { // Reset form
    $("#ruangan").empty().trigger('change')
    $('#formEditAlokasi')[0].reset()
    $('#modal_update_ruangan').appendTo("body").modal('hide')
}

// $('#modal_update_ruangan').on('shown.bs.modal', function () {   //Auto focus modal
//     $('#ruangan').trigger('focus')
// })

$('#formEditAlokasi').on('submit', function (e) {
    e.preventDefault()
    $.ajax({
        type: "POST",
        url: base_url + "report/editAlokasi",
        data: $('#formEditAlokasi').serialize(),
        dataType: "JSON",
        success: function (response) {
            if (response.status == 'success') {
                toastr.success(response.info)
                $('#tbAlokasi').DataTable().ajax.reload()
                resetModalEditAlokasi()
            }
            else {
                toastr.warning(response.info)
                resetModalEditAlokasi()
            }
        },
        error: function() {
            toastr.error('Terjadi kesalahan sistem!');
        }
    });
});

