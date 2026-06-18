<div class="row">
   <div class="col-12">

      <div class="card text-sm">
         <div class="card-header">
            <span class="card-title">Tabel Alokasi Aset</span>
            <div class="card-tools">
               <!-- Maximize Button -->
               <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>
            </div>
            <!-- /.card-tools -->
         </div>
         <!-- /.card-header -->
         <div class="card-body">

            <div class="modal fade" data-backdrop="static" id="modal_update_ruangan">
               <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                     <div class="modal-header border-0 pt-2 pb-0">
                        <h5 class="modal-title w-100 text-center" id="exampleModalLongTitle">Alokasi Aset</h5>
                     </div>
                     <div class="modal-body">
                        <form class="text-xs" id="formEditAlokasi">
                           <input type="hidden" name="rowId">
                           <div class="form-row">
                              <div class="form-group col-8">
                                 <div class="font-italic font-weight-bold">Ruangan</div>
                                 <select class="form-control form-control-sm" name="ruangan" id="ruangan">
                                    <option></option>
                                 </select>
                              </div>
                              <div class="form-group col-4 text-nowrap">
                                 <div class="font-italic font-weight-bold">No. Label</div>
                                 <input type="text" class="form-control form-control-sm" name="label_index">
                              </div>
                           </div>
                            <div class="form-group form-row">
                               <div class="col-12">
                                  <div class="font-italic font-weight-bold">Kondisi</div>
                                  <input type="text" class="form-control form-control-sm" name="kondisi">
                               </div>
                            </div>
                            <div class="form-group form-row">
                               <div class="col-12">
                                  <div class="font-italic font-weight-bold">Foto</div>
                                  <div class="mb-2">
                                     <img id="previewPhoto" src="" class="img-fluid border rounded" style="max-height:150px;display:none">
                                  </div>
                                  <div class="custom-file">
                                     <input type="file" class="custom-file-input" name="photo" accept="image/*" capture="environment" id="inputPhoto">
                                     <label class="custom-file-label" for="inputPhoto">Pilih foto...</label>
                                  </div>
                                  <small class="form-text text-muted">Ambil foto atau pilih dari galeri (maks. 2MB)</small>
                               </div>
                            </div>
                     </div>
                     <div class="modal-footer pt-1 pb-2">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan perubahan</button>
                     </div>
                     </form>
                  </div>
               </div>
            </div>

            <!-- Modal confirm -->
            <div class="modal fade" id="mConfirm">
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
            <table id="tbAlokasi" class="table table-sm table-hover display responsive nowrap" style="width: 100%;">
               <thead>
                  <tr>
                     <th>No.</th>
                     <th>Nama Barang</th>
                     <th>No./Label Inventaris</th>
                     <th>Tahun</th>
                     <th>Merk</th>
                     <th>Type</th>
                     <th>Ukuran/CC(Kendaraan)</th>
                     <th>bahan</th>
                     <th>Pabrik</th>
                     <th>Rangka</th>
                     <th>Mesin</th>
                     <th>Nopol</th>
                     <th>BPKB</th>
                     <th>Alokasi</th>
                     <th>Kondisi</th>
                     <th>Aksi</th>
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