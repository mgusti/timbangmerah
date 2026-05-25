<div class="row">
   <div class="col-12">

      <div class="card text-sm">
         <div class="card-header">
            <h2 class="card-title font-weight-bold">TABEL REKAP PENYUSUTAN ASET s/d TAHUN <span id="penyusutan-tittle-thn"><?= date('Y') ?></span></h2>
            <div class="card-tools">
               <!-- Maximize Button -->
               <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>
            </div>
            <!-- /.card-tools -->
         </div>
         <!-- /.card-header -->
         <div class="card-body">
            <form class="form-inline mb-2">
               <div class="form-group">
                  <label for="thn">Nilai aset s/d tahun</label>
                  <select class="custom-select custom-select-sm text-sm ml-2" name="thn_selected" id="thn" style="min-width: 200px;">
                     <?php foreach ($tahun as $thn) { ?>
                        <option value="<?= $thn['thn_perolehan'] ?>"><?= $thn['thn_perolehan'] ?></option>
                     <?php } ?>
                  </select>
               </div>
            </form>
            <table id="tPenyusutan" class="table table-sm table-bordered table-hover responsive nowrap" style="width: 100%;">
               <thead>
                  <tr>
                     <th>No</th>
                     <th>Nama Barang</th>
                     <th>KDPER</th>
                     <th>Uraian</th>
                     <th>Kode Penyusutan</th>
                     <th>Masa Manfaat</th>
                     <th>Thn Perolehan</th>
                     <th>Sumber</th>
                     <th>Harga Satuan</th>
                     <th>Penyusutan /Tahun</th>
                     <th>Nilai Aset s/d T hn <span><?= date('Y') ?></span></th>
                  </tr>
               </thead>
               <tbody></tbody>
            </table>


         </div>
         <!-- /.card-body -->
      </div>
      <!-- /.card -->

   </div>

   </section>
   <!-- /.content -->
</div>
<!-- /.content-wrapper -->