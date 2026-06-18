<!-- <div class="container-fluid"> -->

<!-- Modal confirm -->
<div class="modal fade" id="modalConfirm" tabindex="-1">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header border-0 pt-2 pb-0">
            <h5 class="modal-title font-weight-bold w-100 text-center ml-3" id="exampleModalLabel">Hapus data</h5>
            <button type="button" class="close p-0 m-0" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body pl-4 pt-2 pb-2">
            <h6>Yakin untuk menghapus data ?</h6>
            <h6 id="data-id">

            </h6>
         </div>
         <div class="modal-footer border-0 pt-0 pb-2">
            <p class="blockquote-footer">Data yang telah dihapus <cite title="Source Title"><strong>tidak dapat dikembalikan</strong></cite></p>
            <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal" id="cancel">Batal & Tutup</button>
            <button type="button" class="btn btn-sm btn-danger" id="confirm">Hapus</button>
         </div>
      </div>
   </div>
</div>
<!-- ! Modal confirm -->


<div class="row">
   <div class="col-12">

      <!-- Card outline Kode Aset -->
      <div class="card card-outline card-secondary collapsed-card mt-2 mb-2">
         <div class="card-header">
            <h3 class="card-title font-italic">Tabel kode aset</h3>

            <div class="card-tools">
               <button type="button" class="btn btn-tool" data-card-widget="collapse">
                  <i class="fas fa-plus"></i>
               </button>
            </div>
            <!-- /.card-tools -->
         </div>
         <!-- /.card-header -->
         <div class="card-body pt-2">

            <div class="d-flex justify-content-end">
               <button type="button" class="btn btn-primary btn-sm mb-2" onclick="btnAdd()">
                  <i class="fas fa-plus pr-2"></i><strong>Tambah</strong>
               </button>
            </div>
            <!-- Modal -->
            <div class="modal fade" id="modalData" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
               <div class="modal-dialog" role="document">
                  <div class="modal-content">
                     <div class="modal-header">
                        <h5 class="modal-title" id="modalDataTittle"></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                           <span aria-hidden="true">&times;</span>
                        </button>
                     </div>
                     <div class="modal-body form">
                        <form action="#" id="formData">
                           <input type="hidden" id="id" name="id">
                           <div class="form-group">
                              <label for="kodeAset" class="font-italic">Kode Aset</label>
                              <input type="text" name="kdAset" class="form-control" id="kodeAset" placeholder="Kode Aset">
                           </div>
                           <div class="form-group">
                              <label for="uraian" class="font-italic">Uraian</label>
                              <input type="text" name="uraian" class="form-control" id="uraian" placeholder="Uraian">
                           </div>
                        </form>
                     </div>
                     <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tututp</button>
                        <button type="button" class="btn btn-primary" id="btnSave" onclick="save()">Simpan</button>
                     </div>
                  </div>
               </div>
            </div>
            <!-- modal end -->
            <table id="myTable" class="table table-sm table-hover display responsive nowrap " width="100%">
               <thead>
                  <tr>
                     <th>No</th>
                     <th>Kode Aset</th>
                     <th>Uraian</th>
                     <th>#</th>
                  </tr>
               </thead>
               <tbody>

               </tbody>
            </table>
            <footer class="blockquote-footer">Someone famous in <cite title="Source Title">Source
                  Title</cite></footer>
         </div>
         <!-- /.card-body -->
      </div>
      <!-- /.card -->

      <!-- Card outline Kode Penyusutan -->
      <div class="card card-outline card-secondary collapsed-card mt-2 mb-2">
         <div class="card-header">
            <h3 class="card-title font-italic">Tabel kode penyusutan</h3>

            <div class="card-tools">
               <button type="button" class="btn btn-tool" data-card-widget="collapse">
                  <i class="fas fa-plus"></i>
               </button>
            </div>
            <!-- /.card-tools -->
         </div>
         <!-- /.card-header -->
         <div class="card-body pt-2">
            <div class="d-flex justify-content-end mb-2">
               <button type="button" class="btn btn-sm btn-primary" onclick="btnAddPenyusutan()"><i class="fas fa-plus pr-2"></i>Tambah</button>
            </div>
            <!-- Modal      -->
            <div class="modal fade bd-example-modal-lg" id="modalPenyusutan" tabindex="-1" role="dialog">
               <div class="modal-dialog modal-lg">
                  <div class="modal-content">
                     <div class="modal-header">
                        <h5 class="modal-title" id="modalPenyusutanTittle"></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                           <span aria-hidden="true">&times;</span>
                        </button>
                     </div>

                     <div class="modal-body">
                        <form action="" id="formPenyusutan">
                           <input type="hidden" name="id_penyusutan" id="id_penyusutan">
                           <div class="form-group">
                              <div class="row">
                                 <div class="col-5">
                                    <label for="kdPenyusutan" class="m-0 font-italic">Kode Penyusutan</label>
                                    <input type="text" name="kode_penyusutan" class="form-control" placeholder="Kode Penyusutan" id="kdPenyusutan">
                                 </div>
                                 <div class="col-7">
                                    <label for="uraian_penyusutan" class="m-0 font-italic">Uraian</label>
                                    <input type="text" name="uraian_penyusutan" class="form-control" placeholder="Uraian" id="uraian">
                                 </div>
                              </div>
                           </div>
                           <div class="form-group">
                              <div class="row">
                                 <div class="col-8">
                                    <label for="kategori" class="m-0 font-italic">Kategori</label>
                                    <input type="text" name="kategori" class="form-control" placeholder="Kategori" id="kategori">
                                 </div>
                                 <div class="col-4">
                                    <label for="masa_manfaat" class="m-0 font-italic">Masa Manfaat</label>
                                    <input type="number" name="masa_manfaat" class="form-control" placeholder="Masa Manfaat" id="masa_manfaat">
                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>
                     <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal" id="btnClosePenyusutan">Close</button>
                        <button type="button" class="btn btn-sm btn-primary" id="btnSavePenyusutan">Save
                           changes</button>
                     </div>
                  </div>
               </div>
            </div>
            <!-- End Modal -->

            <table id="tablePenyusutan" class="table table-sm table-hover display responsive nowrap" width="100%">
               <thead>
                  <tr>
                     <th>No</th>
                     <th>Kode Penyusutan</th>
                     <th>Uraian</th>
                     <th>Kategori</th>
                     <th>Masa Manfaat</th>
                     <th> # </th>
                  </tr>
               </thead>
               <tbody>

               </tbody>
            </table>
            <footer class="blockquote-footer">Someone famous in <cite title="Source Title">Source
                  Title</cite></footer>
         </div>
         <!-- /.card-body -->
      </div>
      <!-- /.card -->

      <!-- Card outline sumber dana -->
      <div class="card card-outline card-secondary collapsed-card mt-2 mb-2">
         <div class="card-header">
            <h3 class="card-title font-italic">Table sumber dana</h3>

            <div class="card-tools">
               <button type="button" class="btn btn-tool" data-card-widget="collapse">
                  <i class="fas fa-plus"></i>
               </button>
            </div>
            <!-- /.card-tools -->
         </div>
         <!-- /.card-header -->
         <div class="card-body pt-2">
            <div class="row">
               <div class="col-md-4">
                  <div class="d-flex justify-content-end">
                     <button type="button" class="btn btn-primary btn-sm mb-2" onclick="btnAddSumber()" id="btnAddSumber">
                        <i class="fas fa-plus pr-2"></i>Tambah
                     </button>
                  </div>
                  <!-- Mini form -->
                  <form action="#" id="formAddSumber">
                     <div class="input-group">
                        <input type="text" name="sumber" id="sumber" class="form-control" placeholder="Sumber Dana" required>
                        <div class="input-group-append">
                           <button class="btn btn-outline-primary" type="button" onclick="btnSaveSumber()"><i class="fas fa-plus"></i></button>
                        </div>
                     </div>
                  </form>
                  <!-- End mini form -->

                  <?= $this->session->flashdata('pesan'); ?>
                  <!-- Modal -->
                  <table id="tableSumber" class="table table-sm table-hover display responsive nowrap " width="100%">
                     <thead>
                        <tr>
                           <th scope="col">No</th>
                           <th scope="col">Sumber Dana</th>
                           <th scope="col">#</th>
                        </tr>
                     </thead>
                     <tbody>

                     </tbody>
                  </table>
                  <footer class="blockquote-footer">Someone famous in <cite title="Source Title">Source Title</cite></footer>
               </div>
            </div>
         </div>
         <!-- /.card-body -->
      </div>
      <!-- /.card -->

      <!-- Card outline ruangan -->
      <div class="card card-outline card-secondary collapsed-card mt-2 mb-2">
         <div class="card-header">
            <h3 class="card-title font-italic">Table gedung & ruangan</h3>

            <div class="card-tools">
               <button type="button" class="btn btn-tool" data-card-widget="collapse">
                  <i class="fas fa-plus"></i>
               </button>
            </div>
            <!-- /.card-tools -->
         </div>
         <!-- /.card-header -->
         <div class="card-body pt-2">
            <div class="row">
               <div class="col-md-5">
                  <div class="d-flex justify-content-end mb-2">
                     <button type="button" class="btn btn-primary btn-sm" id="btnAddGedung">
                        <i class="fas fa-plus pr-2"></i>Tambah
                     </button>
                  </div>
                  <!-- Mini form -->
                  <form id="formGedung">
                     <div class="input-group">
                        <input type="text" name="gedung" id="gedung" class="form-control" placeholder="Gedung" required>
                        <div class="input-group-append">
                           <button class="btn btn-outline-primary" type="button" onclick="bSaveGedung()"></button>
                        </div>
                     </div>
                  </form>

                  <!-- End mini form -->

                  <table id="tbGedung" class="table table-sm table-hover display responsive nowrap " width="100%">
                     <thead>
                        <th>No</th>
                        <th>Gedung</th>
                        <th>#</th>
                     </thead>
                     <tbody>

                     </tbody>
                  </table>
                  <footer class="blockquote-footer mb-4">Someone famous in <cite title="Source Title">Source Title</cite></footer>
               </div>
               <!-- !Gedung -->
               <div class="col-1"></div>
               <div class="col-md-6">
                  <div class="d-flex justify-content-end mb-2">
                     <button type="button" class="btn btn-primary btn-sm" onclick="btnAddRuangan()" id="btnAddRuangan">
                        <i class="fas fa-plus pr-2"></i>Tambah
                     </button>
                  </div>
                  <!-- Mini form -->
                  <form action="#" id="formAddRuangan">
                     <input type="hidden" name="id_ruangan" id="id_ruangan">
                     <div class="form-group p-0 m-0">
                        <small class="font-italic">Nama Ruangan</small>
                        <input type="text" name="nama_ruangan" class="form-control" id="nama_ruangan">
                     </div>
                     <div class="form-group m-0">
                        <small class="font-italic">Gedung</small>
                        <select class="form-control" name="id_gedung" id="id_gedung">
                           <option></option>
                        </select>
                     </div>
                     <div class="form-group">
                        <small class="font-italic">Kepala Ruangan</small>
                        <input type="text" name="kepala_ruangan" class="form-control" id="kepala_ruangan">
                     </div>
                     <div class="text-right">
                        <button type="button" class="btn btn-sm btn-secondary" onclick="btnBatal()">Batal</button>
                        <button type="button" class="btn btn-sm btn-primary" onclick="btnSaveRuangan()">Simpan</button>
                     </div>
                  </form>

                  <!-- End mini form -->

                  <table id="tableRuangan" class="table table-sm table-hover display responsive nowrap " width="100%">
                     <thead>
                        <!-- <th>No</th> -->
                        <th>Ruangan</th>
                        <th>Gedung</th>
                        <th>Kepala Ruangan</th>
                        <th>#</th>
                     </thead>
                     <tbody>

                     </tbody>
                  </table>
                  <footer class="blockquote-footer">Someone famous in <cite title="Source Title">Source Title</cite></footer>
               </div>
            </div>
         </div>
         <!-- /.card-body -->
      </div>
      <!-- /.card -->

      <!-- Card outline label barang -->
      <div class="card card-outline card-secondary collapsed-card mt-2 mb-2">
         <div class="card-header">
            <h3 class="card-title font-italic">Table label inventaris barang</h3>

            <div class="card-tools">
               <button type="button" class="btn btn-tool" data-card-widget="collapse">
                  <i class="fas fa-plus"></i>
               </button>
            </div>
            <!-- /.card-tools -->
         </div>
         <!-- /.card-header -->
         <div class="card-body pt-2">
            <div class="row">
               <div class="col-md-8">
                  <div class="d-flex justify-content-end">
                     <button type="button" class="btn btn-primary btn-sm mb-2" id="btnAddLabelBarang">
                        <i class="fas fa-plus pr-2"></i>Tambah
                     </button>
                  </div>
                  <!-- Mini form -->
                  <form action="#" id="formLabelBarang" class="mb-2 mt-2">
                     <input type="hidden" name="id_label_barang" id="id_label_barang">
                     <div class="form-group p-0 m-0">
                        <div class="row">
                           <div class="col-md-4">
                              <small class="font-italic"><b>Nomor Label Barang</b></small>
                              <input type="text" name="kode_label" class="form-control" id="kode_label">
                           </div>
                           <div class="col-md-8">
                              <small class="font-italic"><b>Nama Barang</b></small>
                              <input type="text" name="nama_barang" class="form-control" id="nama_barang">
                           </div>
                        </div>
                     </div>
                     <div class="form-group">
                        <small class="font-italic"><b>Kategori</b></small>
                        <input type="text" name="kategori_barang" class="form-control" id="kategori_barang">
                     </div>
                     <div class="text-right">
                        <button type="button" class="btn btn-sm btn-secondary" onclick="btnBatalLabelBarang()">Batal</button>
                        <button type="button" class="btn btn-sm btn-primary" onclick="btnSaveLabelBarang()">Simpan</button>
                     </div>
                  </form>

                  <!-- End mini form -->

                  <table id="tbLabelBarang" class="table table-sm table-hover display responsive nowrap mt-2" width="100%">
                     <thead>
                        <th>No</th>
                        <th>Kode Label</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>#</th>
                     </thead>
                     <tbody>

                     </tbody>
                  </table>
                  <footer class="blockquote-footer">Someone famous in <cite title="Source Title">Source Title</cite></footer>
               </div>
            </div>
         </div>


         <!-- /.card-body -->
      </div>
      <!-- /.card -->

      <!-- Card outline nomor inventaris barang & tahun perolehan -->
      <div class="card card-outline card-secondary collapsed-card mt-2 mb-2">
         <div class="card-header">
            <h3 class="card-title font-italic">Table nomor inventaris barang & tahun perolehan</h3>

            <div class="card-tools">
               <button type="button" class="btn btn-tool" data-card-widget="collapse">
                  <i class="fas fa-plus"></i>
               </button>
            </div>
            <!-- /.card-tools -->
         </div>
         <!-- /.card-header -->
         <div class="card-body pt-2">
            <div class="row">
               <div class="col-md-6">
                  <div class="d-flex justify-content-end">
                     <button type="button" class="btn btn-primary btn-sm mb-2" onclick="btnAddNoInventaris()" id="btnAddNoInventaris">
                        <i class="fas fa-plus pr-2"></i>Tambah
                     </button>
                  </div>
                  <!-- Mini form -->
                  <form action="#" id="formAddNoInventaris">
                     <div class="input-group">
                        <input type="text" name="th_perolehan" id="th_perolehan" class="form-control" placeholder="Masukan Tahun Perolehan">
                        <div class="input-group-append">
                           <button class="btn btn-outline-primary" type="button" onclick="btnSaveNoInventaris()"><i class="fas fa-plus"></i></button>
                        </div>
                     </div>
                  </form>
                  <!-- End mini form -->
                  <!-- Modal -->
                  <table id="tbNoInventaris" class="table table-sm table-hover display responsive nowrap " width="100%">
                     <thead>
                        <tr>
                           <th scope="col">No</th>
                           <th scope="col">Tahun Perolehan</th>
                           <th scope="col">Nomor Inventaris</th>
                           <th scope="col">#</th>
                        </tr>
                     </thead>
                     <tbody>

                     </tbody>
                  </table>
                  <footer class="blockquote-footer">Someone famous in <cite title="Source Title">Source Title</cite></footer>
               </div>
            </div>
         </div>
         <!-- /.card-body -->
      </div>


   </div>

   </section>
   <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<footer class="main-footer text-center">
   <div class="float-right d-none d-sm-block">
      <b>Version</b> 1.1.0
   </div>
   <strong>Copyright &copy; 2014-2021 </strong>SIMRS | <a href="https://simanap.com"><strong>simanap.com</strong></a>.
   All
   rights
   reserved.
</footer>

</div>
<!-- ./wrapper -->
<script src="<?= base_url('assets/plugins/jquery/jquery.min.js') ?>"></script>
<!-- Bootstrap 4 -->
<script src="<?= base_url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<!-- overlayScrollbars -->
<script src="<?= base_url('assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') ?>"></script>
<!-- AdminLTE App -->
<script src="<?= base_url('assets/temp/js/adminlte.min.js') ?>"></script>
<!-- jQuery -->
<!-- DataTables  & Plugins -->
<script src="<?= base_url() ?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/jszip/jszip.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/pdfmake/pdfmake.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/pdfmake/vfs_fonts.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- AdminLTE App -->

<!-- Select2 -->
<script src="<?= base_url('') ?>assets/plugins/select2/js/select2.js"></script>
<script src="<?= base_url('') ?>assets/plugins/select2/js/id.js"></script>

<!-- Toastr -->
<script src="<?= base_url() ?>assets/plugins/toastr/toastr.min.js"></script>

<script src="<?= base_url('src/js/myTemp.js') ?>"></script>

<script>
   var saveData;
   var modal = $("#modalData");
   var tableData = $('#myTable');
   var formData = $('#formData');
   var modalTittle = $('#modalDataTittle');
   var btnSave = $('#btnSave');
   $(document).ready(function() {

      $('#formAddSumber').hide();
      $('#formAddRuangan').hide();
      $('#formLabelBarang').hide();
      $('#formAddNoInventaris').hide();
      $('#formAddThPerolehan').hide();
      $('#formGedung').hide();


      // Table Kode aset
      tableData.DataTable({
         "processing": true,
         "serverSide": true,
         "order": [],
         "ajax": {
            "url": "<?= base_url('dash/getKodeAset') ?>",
            "type": "POST"
         },
         "pagingType": "simple",
         "columnDefs": [{
            "target": [-1],
            "orderable": false
         }]
      });


      // Table Sumber Dana
      $('#tableSumber').DataTable({
         "processing": true,
         "responsive": true,
         "paging": false,
         "info": false,
         "searching": false,
         "ordering": false,
         "ajax": "<?= site_url('dash/getAllSumber') ?>",
      })

      // Table Ruangan
      $('#tableRuangan').DataTable({
         "ajax": "<?= site_url('dash/getAllRuangan') ?>",
         "processing": true,
         "responsive": true,
         "paging": false,
         "info": false,
         "searching": false,
         "ordering": false,
      })

      // Table Penyusutan
      const table = new DataTable('#tablePenyusutan', {
         "ajax": "<?= site_url('dash/getAllPenyusutan') ?>",
         "processing": true,
         "responsive": true,
         "scrollCollapse": true,
         "lengthChange": false,
         "info": false,
         "paging": true,
         "pagingType": "simple",
         "columnDefs": [{
            searchable: false,
            orderable: false,
            targets: 0
         }],
         "order": [
            [0, 'desc']
         ],
      });
      // Number Index Table Penyusutan
      table.on('order.dt search.dt', function() {
            let i = 1;

            table.cells(null, 0, {
                  search: 'applied',
                  order: 'applied'
               })
               .every(function(cell) {
                  this.data(i++);
               });
         })
         .draw();


      // Table Label Barang
      $("#tbLabelBarang").DataTable({
         "processing": true,
         "serverSide": true,
         "order": [],
         "ajax": {
            "url": "<?= base_url('dash/getAllLabelBarang') ?>",
            "type": "POST"
         },
         "pagingType": "simple",
         "columnDefs": [{
            "targets": [-1],
            "orderable": false
         }]
      });


      // Table Gedung
      var tbGedung = $('#tbGedung').DataTable({
         ajax: base_url + "dash/getAllGedung",
         processing: true,
         responsive: true,
         searching: false,
         paging: false,
         info: false,
         order: [],
         // lengthChange: true,
         columns: [{
               data: null,
               className: 'text-center'
            },
            {
               data: 'gedung',
               className: 'text-center'
            },
            {
               data: 'act',
               className: 'text-center'
            },
         ],
         columnDefs: [{
            targets: [0, 2],
            orderable: false
         }]
      })
      tbGedung.on('draw.dt', function() {
         var info = tbGedung.page.info();
         tbGedung.column(0, {
            search: 'applied',
            order: 'applied',
            page: 'applied'
         }).nodes().each(function(cell, i) {
            cell.innerHTML = i + 1 + info.start;
         });
      });
      // !Table Gedung


   });

   function reloadTable() {
      tableData.DataTable().ajax.reload();
   }

   function btnAdd() {
      saveData = 'tambah';
      modal.modal('show');
      formData[0].reset();
      modal.on('shown.bs.modal', function() {
         $('#kodeAset').focus();
      });
      modalTittle.text('Tambah Data');
   }

   function save() {
      btnSave.text('Mohon Tunggu....');
      btnSave.attr('disabled', true);

      if (saveData == 'tambah') {
         url = "<?= base_url('dash/addKodeAset') ?>"
      } else {
         url = "<?= base_url('dash/updateKodeAset') ?>"
      }

      $.ajax({
         type: "POST",
         url: url,
         data: formData.serialize(),
         dataType: "json",
         success: function(response) {
            if (response.status == 'success') {
               modal.modal('hide');
               reloadTable();
               btnSave.text('Simpan');
               btnSave.attr('disabled', false);
            }
         },
         error: function() {
            console.log('error database');
         }
      });
   }

   function byid(id, type) {
      if (type == 'edit') {
         saveData = 'edit';
         formData[0].reset();
      }

      $.ajax({
         type: "GET",
         url: "<?= site_url('dash/byid/') ?>" + id,
         dataType: "JSON",
         success: function(response) {
            if (type == 'edit') {
               if (response) {
                  modalTittle.text('Ubah Data');
                  saveData = 'ubah';
                  $('[name="id"]').val(response.id);
                  $('[name="kdAset"]').val(response.kd_aset);
                  $('[name="uraian"]').val(response.uraian);
                  modal.modal('show');
               }
            } else {
               var result = confirm('yakah mau hapus kode aset ' + response.kd_aset + '???');
               if (result) {
                  deleteData(response.id);
               }
            }
         }
      });
   }

   function deleteData(id) {
      $.ajax({
         type: "POST",
         url: "<?= site_url('dash/delete/') ?>" + id,
         dataType: "JSON",
         success: function(response) {
            reloadTable();
         }
      });
   }

   function btnAddSumber() {
      $('#btnAddSumber').hide(200);
      $('#formAddSumber').show(500);
      $('#sumber').val('');
   }

   function btnSaveSumber() {
      $.ajax({
         type: "POST",
         url: "<?= site_url('dash/addSumberDana') ?>",
         data: $('#formAddSumber').serialize(),
         dataType: "json",
         success: function(response) {
            if (response.status == 'success') {
               $('#sumber').val('');
               $('#tableSumber').DataTable().ajax.reload()
            }
         }
      });
   }

   function delSumber(id) {
      $.ajax({
         type: "GET",
         url: "<?= site_url('dash/delSumber/') ?>" + id,
         dataType: "json",
         success: function(response) {
            if (response.status == 'success') {
               $('#tableSumber').DataTable().ajax.reload()
               $('#formAddSumber').hide(300);
               $('#btnAddSumber').show(500);
            }
         }
      });
   }

   // RUANGAN
   var savaDataRuangan;

   $('#id_gedung').select2({
      ajax: {
         url: base_url + "dash/remoteGedung",
         dataType: "json",
         type: "post",
         delay: 250,
         data: function(params) {
            return {
               search: params.term,
            }
         },
         processResults: function(data) {
            return {
               results: data
            };
         },
         cache: true
      },
      placeholder: 'Pilih',
      theme: 'bootstrap4',
      dropdownAutoWidth: true,
      language: "id",
   })

   function btnAddRuangan() {
      savaDataRuangan = 'add';
      $('#btnAddRuangan').hide(200);
      $('#formAddRuangan').show(500);
      $('[name="nama_ruangan"]').focus()
   }

   function btnBatal() {
      $('#formAddRuangan')[0].reset();
      $("#id_gedung").empty().trigger('change')
      $('#formAddRuangan').hide(300);
      $('#btnAddRuangan').show(500);
   }

   function btnSaveRuangan() {
      if (savaDataRuangan == 'add') {
         urlRuangan = "<?= site_url('dash/addRuangan') ?>";
      } else {
         urlRuangan = "<?= site_url('dash/editRuangan') ?>";
      }
      $.ajax({
         type: "POST",
         url: urlRuangan,
         data: $('#formAddRuangan').serialize(),
         dataType: "json",
         success: function(response) {
            if (response.status == 'success') {
               toastr.success(response.info)
               $('#tableRuangan').DataTable().ajax.reload();
               btnBatal();
            } else {
               toastr.warning('Terjadi kesalahan, gagal tambah data')
            }
         },
         error: function() {
            toastr.error('terjadi kesalahan sistem, periksa koneksi internet dan muat ulang halaman')
         }
      });
   }

   function actRuangan(id, type) {
      if (type == 'edit') {
         savaDataRuangan = 'edit';
         $('#formAddRuangan')[0].reset();
         $('#formAddRuangan').show(500);
         $('#btnAddRuangan').hide(200);
         $.ajax({
            type: "GET",
            url: "<?= site_url('dash/getIdRuangan/') ?>" + id,
            dataType: "JSON",
            success: function(response) {
               if (type == 'edit') {
                  if (response) {
                     $('[name="id_ruangan"]').val(response.id);
                     $('[name="nama_ruangan"]').val(response.ruangan);
                     $('[name="kepala_ruangan"]').val(response.karu);
                     $.getJSON(base_url + "dash/getGedungToUpdate/" + response.id_gedung, function(data) {
                        var optValue = new Option(data.text, data.id, true, true);
                        $('#id_gedung').append(optValue).trigger('change');
                     })
                  }
               }
            }
         });
      }
      if (type == 'hapus') {
         var result = confirm('yakah mau hapus data ???');
         if (result)
            $.ajax({
               type: "POST",
               url: "<?= site_url('dash/delRuangan/') ?>" + id,
               dataType: "JSON",
               success: function(response) {
                  if (response.status == 'success') {
                     $('#tableRuangan').DataTable().ajax.reload();
                  } else {
                     console.log('error database');
                  }
               }
            });
      }
   }

   // Penyusutan

   var modalBehavior;

   function btnAddPenyusutan() {
      $('#modalPenyusutan').modal('show');
      $('#modalPenyusutanTittle').text('Tambah Data');
      $('#formPenyusutan')[0].reset();
      $('#modalPenyusutan').on('shown.bs.modal', function() {
         $('#formPenyusutan input[name=kode_penyusutan]').focus();
      });
      modalBehavior = 'addPenyusutan';
   }

   $('#btnClosePenyusutan').click(function() {
      modalBehavior = '';
   })

   $('#btnSavePenyusutan').click(function() {
      if (modalBehavior == 'addPenyusutan') {
         url = "<?= site_url('dash/addPenyusutan') ?>"
      } else {
         url = "<?= site_url('dash/editPenyusutan') ?>"
      }
      $('#btnSavePenyusutan').text('Mohon tunggu....');
      $('#btnSavePenyusutan').attr('disabled', true);
      $.ajax({
         type: "POST",
         url: url,
         data: $('#formPenyusutan').serialize(),
         dataType: "JSON",
         success: function(response) {
            if (response.status == 'success') {
               if (modalBehavior == 'addPenyusutan') {
                  toastr.success('Input data baru berhasil')
               } else {
                  toastr.success('Update data berhasil')
               }
               $('#modalPenyusutan').modal('hide')
               $('#tablePenyusutan').DataTable().ajax.reload()
               $('#formPenyusutan')[0].reset()
               $('#btnSavePenyusutan').text('Simpan')
               $('#btnSavePenyusutan').attr('disabled', false)
            }
         }
      });
   })

   function actPenyusutan(id, type) {
      if (type == 'edit') {
         $('#modalPenyusutan').modal('show')
         $('#formPenyusutan')[0].reset()
         modalBehavior = 'editPenyusutan'
         $.ajax({
            type: "GET",
            url: "<?= site_url('dash/getIdPenyusutan/') ?>" + id,
            dataType: "JSON",
            success: function(response) {
               if (response.status == 'success') {
                  $('[name="id_penyusutan"]').val(response.data.id);
                  $('[name="kode_penyusutan"]').val(response.data.kode_penyusutan);
                  $('[name="uraian_penyusutan"]').val(response.data.uraian);
                  $('[name="kategori"]').val(response.data.kategori);
                  $('[name="masa_manfaat"]').val(response.data.masa_manfaat);
               }
            }
         });
      } else {
         var result = confirm('yakah mau hapus data ???');
         if (result)
            $.ajax({
               type: "POST",
               url: "<?= site_url('dash/delPenyusutan/') ?>" + id,
               dataType: "JSON",
               success: function(response) {
                  if (response.status == 'success') {
                     toastr.info('Data berhasil dihapus')
                     $('#tablePenyusutan').DataTable().ajax.reload()
                  } else {
                     console.log('error database');
                  }
               }
            });
      }
   }

   // Label barang
   $('#btnAddLabelBarang').click(function() {
      formLabelBehavior = 'add';
      $('#btnAddLabelBarang').hide(200)
      $('#formLabelBarang').show(500)
      $('#kode_label').focus()
   })

   function btnBatalLabelBarang() {
      $('#formLabelBarang')[0].reset()
      $('#formLabelBarang').hide(300)
      $('#btnAddLabelBarang').show(500)
   }

   function btnSaveLabelBarang() {
      if (formLabelBehavior == 'add') {
         url = "<?= base_url('dash/addLabelBarang') ?>"
      } else {
         url = "<?= base_url('dash/editLabelBarang') ?>"
      }
      $.ajax({
         type: "POST",
         url: url,
         data: $('#formLabelBarang').serialize(),
         dataType: "JSON",
         success: function(response) {
            if (response.status == 'success') {
               if (formLabelBehavior == 'add') {
                  toastr.success('Input data baru berhasil')
               } else if (formLabelBehavior == 'edit') {
                  toastr.success('Update data berhasil')
               } else {
                  toastr.error('Error database!')
               }
               $('#tbLabelBarang').DataTable().ajax.reload();
               $('#formLabelBarang')[0].reset()
               $('#formLabelBarang').hide(300)
               $('#btnAddLabelBarang').show(500)
            }
         }
      });
   }

   function actLabelBarang(id, type) {
      if (type == 'edit') {
         $('#btnAddLabelBarang').hide(200)
         $('#formLabelBarang').show(500)
         $('#formPenyusutan')[0].reset()
         formLabelBehavior = 'edit'
         $.ajax({
            type: "GET",
            url: "<?= site_url('dash/getIdLabelBarang/') ?>" + id,
            dataType: "JSON",
            success: function(response) {
               if (response.status == 'success') {
                  $('[name="id_label_barang"]').val(response.data.id);
                  $('[name="kode_label"]').val(response.data.kode_label);
                  $('[name="nama_barang"]').val(response.data.nama_barang);
                  $('[name="kategori_barang"]').val(response.data.kategori);
               }
            }
         });
      } else {
         var result = confirm('yakah mau hapus data ???');
         if (result)
            $.ajax({
               type: "POST",
               url: "<?= site_url('dash/delLabelBarang/') ?>" + id,
               dataType: "JSON",
               success: function(response) {
                  if (response.status == 'success') {
                     toastr.info('Data berhasil dihapus')
                     $('#tbLabelBarang').DataTable().ajax.reload();
                  } else {
                     toastr.error('Error database!')
                  }
               }
            });
      }
   }

   // Tabel th perolehan/nomor inventaris
   var tbNoInventaris = $('#tbNoInventaris').DataTable({
      ajax: "<?= site_url('dash/getAllNoInventaris') ?>",
      processing: true,
      responsive: true,
      paging: false,
      info: false,
      searching: false,
      order: [],
      columns: [{
            data: null,
            orderable: false,
            className: "text-center"
         },
         {
            data: 'th_perolehan',
            className: "text-center"
         },
         {
            data: 'no_inventaris',
            className: "text-center"
         },
         {
            data: 'act',
            orderable: false,
            className: "text-center"
         }
      ]
   })
   tbNoInventaris.on('draw.dt', function() {
      var info = tbNoInventaris.page.info();
      tbNoInventaris.column(0, {

         search: 'applied',
         order: 'applied',
         page: 'applied'
      }).nodes().each(function(cell, i) {
         cell.innerHTML = i + 1 + info.start;
      });
   });

   function btnAddNoInventaris() {
      $('#formAddNoInventaris')[0].reset()
      $('#formAddNoInventaris').show(500)
      $('#btnAddNoInventaris').hide(300)
   }

   function btnSaveNoInventaris() {
      $.ajax({
         type: "POST",
         url: "<?= site_url('dash/addNoInventaris') ?>",
         data: $('#formAddNoInventaris').serialize(),
         dataType: "json",
         success: function(response) {
            if (response.status == 'success') {
               toastr.success('Input data baru berhasil')
               $('#tbNoInventaris').DataTable().ajax.reload()
               $('#formAddNoInventaris')[0].reset()
               $('#formAddNoInventaris').hide(300)
               $('#btnAddNoInventaris').show(500)
            } else {
               toastr.error('Error database!')
            }
         }
      });
   }

   function delNoInventaris(id) {
      $.ajax({
         type: "GET",
         url: "<?= site_url('dash/delNoInventaris/') ?>" + id,
         dataType: "json",
         success: function(response) {
            if (response.status == 'success') {
               toastr.info('Data berhasil dihapus')
               $('#tbNoInventaris').DataTable().ajax.reload()
               $('#formAddNoInventaris').hide(300);
               $('#btnAddNoInventaris').show(500);
            }
         }
      });
   }

   // Gedung
   $('#btnAddGedung').click(function() {
      $(this).hide(300)
      $('#formGedung').show(500)
      $('[name="gedung"]').focus()
      $('#formGedung').find('button').html('<i class="fas fa-minus"></i>')
   })

   $('[name="gedung"]').bind('keyup', function() {
      if ($.trim($(this).val()).length >= 1) {
         $('#formGedung').find('button').html('<i class="fas fa-plus"></i>')
      } else {
         $('#formGedung').find('button').html('<i class="fas fa-minus"></i>')
      }
   })

   function bSaveGedung() {
      var iGedung = $.trim($('[name="gedung"]').val())
      if (iGedung.length >= 1) {
         $.ajax({
            type: "POST",
            url: base_url + "dash/addGedung",
            data: {
               gedung: iGedung
            },
            dataType: "JSON",
            beforeSend: function() {
               $('#formGedung').find('button').html('<i class="fas fa-spinner fa-spin"></i>')
            },
            success: function(response) {
               if (response.status == "success") {
                  $('#formGedung').find('button').html('<i class="fas fa-minus"></i>')
                  $('#formGedung')[0].reset()
                  $('#tbGedung').DataTable().ajax.reload()
                  toastr.success(response.info)
               }
            }
         });
      } else {
         $('#btnAddGedung').show(500)
         $('#formGedung').hide(300)
      }
   }


   function delGedung(id) {
      var result = confirm('yakfsdfsdfsdfah mau hapus data ???');
      if (result)
         $.ajax({
            type: "POST",
            url: base_url + 'dash/delGedung',
            data: {
               id: id
            },
            dataType: "JSON",
            success: function(response) {
               if (response.status == 'success') {
                  toastr.info(response.info)
                  $('#tbGedung').DataTable().ajax.reload()
               } else {
                  toastr.warning('error database');
               }
            },
            error: function() {
               toastr.error('terjadi kesalahan sistem, periksa koneksi internet dan muat ulang halaman');
            }
         });
   }
   // GAWAT!
   // function mConfirm(confirm) {
   //    $('#modalConfirm').modal('show')
   //    $('#modalConfirm').on('shown.bs.modal', function() {
   //       if (confirm == 'confirmed') {
   //          $("#confirm").on("click", function() {
   //             $('#modalConfirm').modal('hide')
   //          })
   //       }
   //    })
   //    return
   // }
</script>

</body>

</html>