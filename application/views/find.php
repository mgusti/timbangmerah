<div class="row">
   <div class="col-12">
      <div class="row">
         <div class="col-md-8 offset-md-2">
            <div class="form-group mb-3">
               <div class="font-italic font-weight-bold mb-1">Tahun Perolehan</div>
               <select class="form-control" id="select2thn" multiple="multiple" style="width: 100%;">
                  <option value=""></option>
               </select>
            </div>
            <div class="form-group">
               <div class="font-italic font-weight-bold mb-1">Pencarian</div>
               <div class="d-flex mb-3">
                  <select id="kategori" class="form-control mr-3" style="max-width: 220px;">
                     <option value="kkp.kkp_nama_barang">Nama Barang</option>
                     <option value="liv.kode_label">No. Label Inventaris</option>
                     <option value="rgn.ruangan">Ruangan</option>
                  </select>
                  <input type="text" class="form-control" id="keyword" placeholder="Cari aset...">
               </div>
            </div>
         </div>
      </div>
      <div class="row">
         <div class="col-md-12">
            <div class="list-group d-none">
            </div>
         </div>
      </div>
   </div>
</div>

<div id="photoOverlay" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.85);z-index:9999;text-align:center;cursor:pointer;">
   <span id="photoOverlayClose" style="position:absolute;top:15px;right:25px;color:#fff;font-size:40px;font-weight:bold;cursor:pointer;z-index:10;">&times;</span>
   <img id="photoModalImg" src="" style="max-width:90%;max-height:90%;margin-top:2%;border-radius:8px;">
</div>
      </section>
   </div>