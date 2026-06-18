<div class="row">
   <div class="col-12">

      <div class="card">
         <div class="card-header">
            <h2 class="card-title">Tabel KKP</h2>
            <div class="card-tools">
               <!-- Maximize Button -->
               <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>
            </div>
            <!-- /.card-tools -->
         </div>
         <!-- /.card-header -->
         <div class="card-body">

            <form id="formKKP" class="text-sm px-3 py-2 border rounded bg-light">
               <input type="hidden" name="id" id="id">
               <input type="hidden" name="jumlah_distinct">
               <input type="hidden" name="get_date_created_for_update">
               <div class="form-row">
                  <div class="form-group col-md-5 mb-2">
                     <label class="small font-weight-bold mb-1">Nama/Jenis Barang</label>
                     <input type="text" name="nama_barang" class="form-control form-control-sm" id="nama_barang" autocapitalize="on" autocomplete="off">
                  </div>
                  <div class="form-group col-md-4 mb-2">
                     <label class="small font-weight-bold mb-1">Kode Barang/KDPER</label>
                     <select class="form-control form-control-sm" name="kdper" id="kdper" style="width: 100%;"><option></option></select>
                  </div>
                  <div class="form-group col-md-3 mb-2">
                     <label class="small font-weight-bold mb-1">Kode Masa Manfaat</label>
                     <select class="form-control form-control-sm" name="kd_penyusutan" id="kd_penyusutan" style="width: 100%;"><option></option></select>
                  </div>
               </div>
               <div class="form-row">
                  <div class="form-group col-md-2 mb-2">
                     <label class="small font-weight-bold mb-1">Masa Manfaat</label>
                     <input type="text" name="masa_manfaat" class="form-control form-control-sm" id="masa_manfaat" readonly>
                  </div>
                  <div class="form-group col-md-3 mb-2">
                     <label class="small font-weight-bold mb-1">Tahun Perolehan</label>
                     <select class="form-control form-control-sm" name="th_perolehan" id="th_perolehan" style="width: 100%;"><option></option></select>
                  </div>
                  <div class="form-group col-md-3 mb-2">
                     <label class="small font-weight-bold mb-1">Label Inventaris</label>
                     <select class="form-control form-control-sm" name="label_inventaris" id="label_inventaris" style="width: 100%;"><option></option></select>
                  </div>
                  <div class="form-group col-md-2 mb-2">
                     <label class="small font-weight-bold mb-1">Sumber Dana</label>
                     <select class="form-control form-control-sm" name="sumber" id="sumber" style="width: 100%;"><option></option></select>
                  </div>
                  <div class="form-group col-md-2 mb-2">
                     <label class="small font-weight-bold mb-1">Jumlah</label>
                     <input type="text" name="jumlah" class="form-control form-control-sm" id="jumlah" autocomplete="off">
                  </div>
               </div>
               <div class="form-row mb-2">
                  <div class="form-group col-md-4 mb-0">
                     <label class="small font-weight-bold mb-1">Harga Satuan</label>
                     <input type="text" name="harga_satuan" class="form-control form-control-sm" id="harga_satuan" autocomplete="off">
                  </div>
               </div>
               <hr class="my-2">
               <div class="form-row">
                  <div class="form-group col-md-2 mb-2">
                     <label class="small font-weight-bold mb-1">Merk</label>
                     <input type="text" name="merk" class="form-control form-control-sm" id="merk">
                  </div>
                  <div class="form-group col-md-2 mb-2">
                     <label class="small font-weight-bold mb-1">Type</label>
                     <input type="text" name="tipe" class="form-control form-control-sm" id="tipe">
                  </div>
                  <div class="form-group col-md-2 mb-2">
                     <label class="small font-weight-bold mb-1">Pabrik</label>
                     <input type="text" name="pabrik" class="form-control form-control-sm" id="pabrik">
                  </div>
                  <div class="form-group col-md-2 mb-2">
                     <label class="small font-weight-bold mb-1">Bahan</label>
                     <input type="text" name="bahan" class="form-control form-control-sm" id="bahan">
                  </div>
                  <div class="form-group col-md-2 mb-2">
                     <label class="small font-weight-bold mb-1">Rangka</label>
                     <input type="text" name="rangka" class="form-control form-control-sm" id="rangka">
                  </div>
                  <div class="form-group col-md-2 mb-2">
                     <label class="small font-weight-bold mb-1">Mesin</label>
                     <input type="text" name="mesin" class="form-control form-control-sm" id="mesin">
                  </div>
               </div>
               <div class="form-row">
                  <div class="form-group col-md-2 mb-2">
                     <label class="small font-weight-bold mb-1">Nomor Polisi</label>
                     <input type="text" name="nopol" class="form-control form-control-sm" id="nopol">
                  </div>
                  <div class="form-group col-md-2 mb-2">
                     <label class="small font-weight-bold mb-1">BPKB</label>
                     <input type="text" name="bpkb" class="form-control form-control-sm" id="bpkb">
                  </div>
                  <div class="form-group col-md-2 mb-2">
                     <label class="small font-weight-bold mb-1">Ukuran/CC</label>
                     <input type="text" name="ukuran_cc" class="form-control form-control-sm" id="ukuran_cc">
                  </div>
                  <div class="form-group col-md-6 mb-0 d-flex align-items-end justify-content-end">
                     <div class="control-jumlah"></div>
                  </div>
               </div>
               <div class="form-row mt-2">
                  <div class="col-12 text-right">
                     <button type="button" class="btn btn-sm btn-outline-secondary mr-1" onclick="btnReset()">Reset</button>
                     <button type="submit" class="btn btn-sm btn-primary mr-1">Simpan</button>
                     <button type="button" class="btn btn-sm btn-secondary" onclick="btnCancel()">Tutup & Reset</button>
                  </div>
               </div>
            </form>
            <div>
               <table id="tbKKP" class="table table-sm table-hover display responsive nowrap" style="width: 100%;">
                  <thead>
                     <tr>
                        <th>No.</th>
                        <th>Nama Barang <span class="badge badge-warning">jumlah</span></th>
                        <th>KDPER</th>
                        <th>Kode Penyusutan</th>
                        <th>Masa Manfaat</th>
                        <th>Tahun Perolehan</th>
                        <th>Label Inventaris</th>
                        <th>Asal-Usul</th>
                        <th>Merk</th>
                        <th>Type</th>
                        <th>Ukuran/CC</th>
                        <th>bahan</th>
                        <th>Pabrik</th>
                        <th>Rangka</th>
                        <th>Mesin</th>
                        <th>Nopol</th>
                        <th>BPKB</th>
                        <th>Harga Satuan</th>
                        <th>Penyusutan /Thn</th>
                        <th>Tgl Ditambahkan</th>
                        <th>Aksi</th>
                     </tr>
                  </thead>
                  <tbody></tbody>
               </table>
            </div>
            <!-- End mini form -->
         </div>
         <!-- /.card-body -->
      </div>
      <!-- /.card -->

   </div>

   </section>
   <!-- /.content -->
</div>
<!-- /.content-wrapper -->