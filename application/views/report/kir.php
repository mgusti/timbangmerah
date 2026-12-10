<div class="row">
   <div class="col-12">
      <div class="card text-sm">
         <div class="card-header">
            <h2 class="card-title font-weight-bold">Kartu Inventaris Ruangan (KIR)</h2>
            <div class="card-tools">
               <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>
            </div>
         </div>
         <div class="card-body">
            <div class="row mb-3">
               <div class="col-md-5">
                  <label class="font-italic font-weight-bold mb-1">Pilih Ruangan</label>
                  <select class="form-control form-control-sm" id="kir_ruangan" style="width:100%;"><option></option></select>
                  <small class="text-muted">Pilih ruangan untuk menampilkan daftar barang yang dialokasikan di ruangan tersebut.</small>
               </div>
               <div class="col-md-7">
                  <div id="kir-info" class="border rounded p-3 bg-light" style="display:none;">
                     <div class="d-flex justify-content-between align-items-start flex-wrap">
                        <div>
                           <div class="text-muted small">Ruangan terpilih</div>
                           <h5 class="mb-0 font-weight-bold" id="kir-nama-ruangan">-</h5>
                           <div class="small text-muted" id="kir-detail-ruangan"></div>
                        </div>
                        <div class="text-right mt-2 mt-md-0">
                           <div class="small text-muted mb-1">QR Ruangan (scan via HP)</div>
                           <div id="kir-qrcode" class="bg-white border rounded p-2 d-inline-block"></div>
                           <div class="mt-2">
                              <button type="button" class="btn btn-sm btn-outline-primary" id="btn-download-qr"><i class="fas fa-download"></i> Download QR</button>
                              <a id="btn-open-link" href="#" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fas fa-external-link-alt"></i> Buka Link</a>
                           </div>
                           <div class="small text-muted mt-1" style="max-width:260px; word-break:break-all;" id="kir-link-text"></div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>

            <div class="table-responsive">
               <table id="tbKir" class="table table-sm table-hover display responsive nowrap" style="width: 100%;">
                  <thead>
                     <tr>
                        <th>No.</th>
                        <th>Nama Barang</th>
                        <th>No./Label Inventaris</th>
                        <th>Tahun</th>
                        <th>Merk</th>
                        <th>Type</th>
                        <th>Ukuran/CC</th>
                        <th>Bahan</th>
                        <th>Kondisi</th>
                     </tr>
                  </thead>
                  <tbody></tbody>
               </table>
            </div>
            <div class="small text-muted mt-2"><i class="fas fa-info-circle"></i> QR di atas berisi link halaman inventaris ruangan. Saat di-scan dengan HP, akan terbuka halaman daftar barang untuk ruangan terpilih.</div>
         </div>
      </div>
   </div>

   </section>
   <!-- /.content -->
</div>
<!-- /.content-wrapper -->
