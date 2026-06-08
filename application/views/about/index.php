<section class="content">
   <div class="container-fluid">
      <div class="row">
         <div class="col-12">
            <div class="card card-outline card-primary">
               <div class="card-header">
                  <h3 class="card-title">Tentang Kami</h3>
               </div>
               <div class="card-body">
                  <?php if (!empty($readme_content)) : ?>
                     <pre class="mb-0" style="white-space: pre-wrap; word-wrap: break-word;"><?= htmlspecialchars($readme_content) ?></pre>
                  <?php else : ?>
                     <div class="alert alert-warning">README.md tidak ditemukan atau kosong.</div>
                  <?php endif; ?>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->
