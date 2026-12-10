<!DOCTYPE html>
<html lang="id">
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title><?= htmlspecialchars($tittle) ?> - SIM Aset</title>
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="<?= base_url('assets/plugins/fontawesome-free/css/all.min.css') ?>">
   <link rel="stylesheet" href="<?= base_url('assets/temp/css/adminlte.css') ?>">
   <style>
      body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f4f6f9; color: #1f2937; }
      .kir-wrap { max-width: 1100px; margin: 0 auto; padding: 20px 14px 40px; }
      .kir-hero { background: linear-gradient(135deg, #1f6f4a 0%, #2f8f62 100%); color: #fff; border-radius: 14px; padding: 22px 22px; box-shadow: 0 8px 24px rgba(31,111,74,.18); margin-bottom: 18px; }
      .kir-hero .label { font-size: 12px; letter-spacing: .08em; text-transform: uppercase; opacity: .9; }
      .kir-hero h1 { font-size: 26px; font-weight: 700; margin: 4px 0 6px; }
      .kir-hero .meta { font-size: 14px; opacity: .95; }
      .kir-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,.04); }
      .kir-card .kir-card-header { padding: 14px 18px; border-bottom: 1px solid #e5e7eb; display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; }
      .kir-card .kir-card-header h2 { font-size: 15px; font-weight: 700; margin: 0; color: #111827; }
      .kir-badge { display:inline-block; background:#ecfdf5; color:#166534; border:1px solid #bbf7d0; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:600; }
      .table thead th { background:#f8fafc; font-size:12px; text-transform:uppercase; letter-spacing:.03em; color:#475569; border-bottom:2px solid #e5e7eb; white-space:nowrap; }
      .table td { vertical-align: middle; font-size: 13px; }
      .empty-state { padding: 40px 20px; text-align:center; color:#6b7280; }
      .empty-state i { font-size: 38px; color:#cbd5e1; margin-bottom:10px; display:block; }
      .kir-footer { text-align:center; color:#6b7280; font-size:12px; margin-top:16px; }
      @media (max-width: 576px) {
         .kir-hero h1 { font-size: 22px; }
         .kir-wrap { padding-top: 12px; }
      }
      @media print {
         body { background:#fff; }
         .kir-hero { box-shadow:none; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
         .no-print { display:none !important; }
      }
   </style>
</head>
<body>
   <div class="kir-wrap">
      <div class="kir-hero">
         <div class="label"><i class="fas fa-clipboard-list mr-1"></i> Kartu Inventaris Ruangan (KIR)</div>
         <h1><?= htmlspecialchars($ruangan->ruangan) ?></h1>
         <div class="meta">
            <?php if (!empty($ruangan->gedung)) : ?>
               <span class="mr-3"><i class="fas fa-building mr-1"></i> <?= htmlspecialchars($ruangan->gedung) ?></span>
            <?php endif; ?>
            <?php if (!empty($ruangan->karu)) : ?>
               <span><i class="fas fa-user mr-1"></i> Penanggung jawab: <?= htmlspecialchars($ruangan->karu) ?></span>
            <?php endif; ?>
         </div>
      </div>

      <div class="kir-card">
         <div class="kir-card-header">
            <h2><i class="fas fa-boxes mr-1 text-muted"></i> Daftar Barang Ruangan</h2>
            <div class="d-flex align-items-center" style="gap:8px;">
               <span class="kir-badge"><?= count($items) ?> item</span>
               <button onclick="window.print()" class="btn btn-sm btn-outline-secondary no-print"><i class="fas fa-print"></i> Cetak</button>
            </div>
         </div>
         <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
               <thead>
                  <tr>
                     <th style="width:50px;" class="text-center">No</th>
                     <th>Nama Barang</th>
                     <th>No. / Label Inventaris</th>
                     <th class="text-center">Tahun</th>
                     <th>Merk / Tipe</th>
                     <th>Kondisi</th>
                  </tr>
               </thead>
               <tbody>
                  <?php if (empty($items)) : ?>
                     <tr>
                        <td colspan="6">
                           <div class="empty-state">
                              <i class="fas fa-box-open"></i>
                              <div>Belum ada barang yang dialokasikan ke ruangan ini.</div>
                           </div>
                        </td>
                     </tr>
                  <?php else : ?>
                     <?php $no = 1; foreach ($items as $it) : ?>
                        <tr>
                           <td class="text-center"><?= $no++ ?></td>
                           <td class="font-weight-bold"><?= htmlspecialchars(ucwords($it->kkp_nama_barang)) ?></td>
                           <td>
                              <div><?= htmlspecialchars($it->no_inventaris) ?></div>
                              <div class="text-muted small"><?= htmlspecialchars($it->kode_label) ?>(<?= sprintf("%'.04d", $it->index_label) ?>)</div>
                           </td>
                           <td class="text-center"><?= htmlspecialchars($it->thn_perolehan) ?></td>
                           <td>
                              <?= htmlspecialchars($it->merk) ?>
                              <?php if (!empty($it->tipe)) : ?><div class="text-muted small"><?= htmlspecialchars($it->tipe) ?></div><?php endif; ?>
                           </td>
                           <td><?= htmlspecialchars($it->kondisi) ?></td>
                        </tr>
                     <?php endforeach; ?>
                  <?php endif; ?>
               </tbody>
            </table>
         </div>
      </div>

      <div class="kir-footer">
         SIM Aset &middot; Data inventaris ruangan ditampilkan secara read-only.
      </div>
   </div>
</body>
</html>
