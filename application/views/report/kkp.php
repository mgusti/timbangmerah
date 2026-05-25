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

            <!-- Mini form -->
            <form id="formKKP" class="text-xs m-2 ">
               <input type="hidden" name="id" id="id">
               <!-- Row 1 -->
               <div class="form-row">
                  <div class="form-group col-md-4">
                     <div class="font-italic"><b>Nama/Jenis Barang</b></div>
                     <input type="text" name="nama_barang" class="form-control form-control-sm" id="nama_barang" autocapitalize="on" autocomplete="off">
                  </div>
                  <div class="form-group col-md-3">
                     <div class="font-italic"><b>Kode Barang/KDPER</b></div>
                     <select class="form-control form-control-sm" name="kdper" id="kdper" style="width: 100%;">
                        <option></option>
                     </select>
                  </div>
                  <div class="form-group col-md-3">
                     <div class="font-italic"><b>Kode Masa Manfaat</b></div>
                     <select class="form-control form-control-sm" name="kd_penyusutan" id="kd_penyusutan" style="width: 100%;">
                        <option></option>
                     </select>
                  </div>
                  <div class="form-group col-md-2 text-nowrap">
                     <div class="font-italic"><b>Masa Manfaat (Tahun)</b></div>
                     <input type="text" name="masa_manfaat" class="form-control form-control-sm" id="masa_manfaat" readonly>
                  </div>
               </div>
               <!-- End row 1 -->
               <!-- Row 2 -->
               <div class="form-row">
                  <div class="form-group col-md-3">
                     <div class="font-italic"><b>Tahun Perolehan</b></div>
                     <select class="form-control form-control-sm" name="th_perolehan" id="th_perolehan" style="width: 100%;">
                        <option></option>
                     </select>
                  </div>
                  <div class="form-group col-md-3">
                     <div class="font-italic"><b>Label Inventaris</b></div>
                     <select class="form-control form-control-sm" name="label_inventaris" id="label_inventaris" style="width: 100%;">
                        <option></option>
                     </select>
                  </div>
                  <div class="form-group col-md-2 text-nowrap">
                     <div class="font-italic"><b>Asal-Usul/Sumber Dana</b></div>
                     <select class="form-control form-control-sm" name="sumber" id="sumber" style="width: 100%;">
                        <option></option>
                     </select>
                  </div>
                  <div class="form-group col-md-2">
                     <div class="font-italic"><b>Harga Satuan</b></div>
                     <input type="text" name="harga_satuan" class="form-control form-control-sm" id="harga_satuan" autocomplete="off">
                  </div>
                  <div class="form-group col-md-2">
                     <div class="font-italic"><b>Jumlah</b></div>
                     <input type="text" name="jumlah" class="form-control form-control-sm" id="jumlah" autocomplete="off">
                  </div>
               </div>
               <!-- End row 2 -->
               <div id="optional_form"> <!-- DISPALAY OPTIONAL FORM --> 
                  <!-- Row 3 -->
                  <div class="form-row">
                     <div class="form-group col-md-2">
                        <div class="font-italic"><b>Merk</b></div>
                        <input type="text" name="merk" class="form-control form-control-sm" id="merk">
                     </div>
                     <div class="form-group col-md-2">
                        <div class="font-italic"><b>Type</b></div>
                        <input type="text" name="tipe" class="form-control form-control-sm" id="tipe">
                     </div>
                     <div class="form-group col-md-2">
                        <div class="font-italic"><b>Pabrik</b></div>
                        <input type="text" name="pabrik" class="form-control form-control-sm" id="pabrik">
                     </div>
                     <div class="form-group col-md-2">
                        <div class="font-italic"><b>Bahan</b></div>
                        <input type="text" name="bahan" class="form-control form-control-sm" id="bahan">
                     </div>
                     <div class="form-group col-md-2">
                        <div class="font-italic"><b>Rangka</b></div>
                        <input type="text" name="rangka" class="form-control form-control-sm" id="rangka">
                     </div>
                     <div class="form-group col-md-2">
                        <div class="font-italic"><b>Mesin</b></div>
                        <input type="text" name="mesin" class="form-control form-control-sm" id="mesin">
                     </div>
                  </div>
                  <!-- End row 3-->
                  <!-- Row 4 -->
                  <div class="form-row">
                     <div class="form-group col-md-2 text-nowrap">
                        <div class="font-italic"><b>Nomor Polisi</b></div>
                        <input type="text" name="nopol" class="form-control form-control-sm" id="nopol">
                     </div>
                     <div class="form-group col-md-2">
                        <div class="font-italic"><b>BPKB</b></div>
                        <input type="text" name="bpkb" class="form-control form-control-sm" id="bpkb">
                     </div>
                     <div class="form-group col-md-2 text-nowrap">
                        <div class="font-italic"><b>Ukuran/CC</b></div>
                        <input type="text" name="ukuran_cc" class="form-control form-control-sm" id="ukuran_cc">
                     </div>
                     <div class="form-group col-md-2">
                        <input type="hidden" name="jumlah_distinct">
                        <input type="hidden" name="get_date_created_for_update">
                        <div class="control-jumlah">

                        </div>
                     </div>
                  </div>
                  <!-- End row 4 -->
               </div>
               <!-- Row 5 -->
               <div class="form-row">
                  <div class="form-group col-md-4">
                     <a href="#" class="text-link" id="lebihBanyak"><span>Lebih banyak...</span></a>
                  </div>
                  <div class="form-group col-md-2">

                  </div>
                  <div class="form-group col-md-6 text-right align-self-end">
                     <button type="button" class="btn btn-sm btn-secondary" onclick="btnCancel()">Tutup & Reset</button>
                     <button type="button" class="btn btn-sm btn-light border mr-2" onclick="btnReset()">Reset</button>
                     <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                  </div>
               </div>
               <!-- End row 5 -->
               <!-- button -->
               <div class="text-right">
               </div>
               <!-- /!button -->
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