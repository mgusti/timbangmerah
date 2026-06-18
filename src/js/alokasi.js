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
                text:      '<i class="fas fa-file-excel"></i> Excel',
                titleAttr: 'Export Excel',
                title: 'Data Alokasi Barang',
                className: "btn btn-sm btn-outline-success"
            },
            {
                text: '<i class="fas fa-sync-alt"></i>',
                titleAttr: 'Refresh',
                action: function ( e, dt, node, config ) {
                    $('#tbAlokasi').DataTable().ajax.reload()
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
});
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
    language: "id",
    minimumInputLength: 0
})

$('#ruangan').on('select2:open', function () {
    var searchField = $(this).data('select2').dropdown.$search;
    if (searchField.length) {
        var searchVal = searchField.val();
        if (!searchVal) {
            searchField.trigger('input');
        }
    }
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
                    if (response.data.photo) {
                        $('#previewPhoto').attr('src', base_url + 'src/img/aset/' + response.data.photo).show();
                    } else {
                        $('#previewPhoto').hide();
                    }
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
    $('#previewPhoto').hide()
    $('.custom-file-label').text('Pilih foto...')
    $('#modal_update_ruangan').appendTo("body").modal('hide')
}

$('#inputPhoto').on('change', function () {
    var fileName = $(this).val().split('\\').pop();
    $(this).next('.custom-file-label').html(fileName);
    var reader = new FileReader();
    reader.onload = function (e) {
        $('#previewPhoto').attr('src', e.target.result).show();
    }
    if (this.files && this.files[0]) {
        reader.readAsDataURL(this.files[0]);
    }
});

// $('#modal_update_ruangan').on('shown.bs.modal', function () {   //Auto focus modal
//     $('#ruangan').trigger('focus')
// })

$('#formEditAlokasi').on('submit', function (e) {
    e.preventDefault()
    var formData = new FormData(this);
    $.ajax({
        type: "POST",
        url: base_url + "report/editAlokasi",
        data: formData,
        dataType: "JSON",
        processData: false,
        contentType: false,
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

