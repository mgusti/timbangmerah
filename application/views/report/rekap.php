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
             <div class="col-lg-8 col-md-10 mx-auto mb-4">
                <form id="fRekap" class="d-flex align-items-center justify-content-center flex-wrap">
                   <input type="hidden" name="opt_rekap">
                   <button type="button" class="btn btn-outline-secondary m-2" id="btn-rekap-opt">Rekap nol tahun</button>
                   <label class="rekap-label mb-0 mx-3 my-2 font-weight-bold" style="font-size: 0.85rem; color: #475569;">Sampai dengan tahun</label>
                   <div class="m-2" style="width: 160px;">
                      <select class="form-control" name="rekap_th_perolehan" id="rekap-thn-perolehan" style="width: 100%;">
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