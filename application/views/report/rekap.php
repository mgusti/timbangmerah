<div class="row">
   <div class="col-12">

      <div class="card">
         <div class="card-header">
            <h2 class="card-title font-weight-bold"><span id="rekap-tittle">TABEL REKAP ASET NOL TAHUN s/d </span><span id="rekap-tittle-thn"><?= date('Y') ?></span></h2>
            <div class="card-tools">
               <!-- Maximize Button -->
               <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>
            </div>
            <!-- /.card-tools -->
         </div>
         <!-- /.card-header -->
         <div class="card-body">
            <div class="col-md-5 mx-auto">
               <form id="fRekap" class="form-group row">
                  <input type="hidden" name="opt_rekap">
                  <button type="button" class="btn btn-outline-secondary mr-2" id="btn-rekap-opt">Rekap nol tahun</button>
                  <label class="col-form-label rekap-label">Sampai dengan tahun</label>
                  <div class="col">
                     <select class="form-control form-control-sm" name="rekap_th_perolehan" id="rekap-thn-perolehan" style="width: 100%;">
                        <option></option>
                     </select>
                  </div>
               </form>
            </div>
            <table id="tRekap" class="table table-sm table-bordered table-hover responsive nowrap" style="width: 100%;">
               <thead>
                  <tr>
                     <th>No</th>
                     <th>KDPER</th>
                     <th>Uraian</th>
                     <?php
                     foreach ($sumber as $smb) {
                        echo '<th>' . $smb['sumber'] . '</th>';
                     }
                     ?>
                     <th>Jumlah</span></th>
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