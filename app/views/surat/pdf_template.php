<?php
/**
 * Template Resmi Dokumen HR/GA Yayasan Am Badar (Print & Dompdf)
 * Variabel: $surat (array), $isPdfMode (bool)
 */
$d          = $surat['data'] ?? [];
$items      = $surat['items'] ?? [];
$lampiran   = $surat['lampiran'] ?? [];
$approvals  = $surat['approvals'] ?? [];
$jenis      = $surat['jenis_surat'];
$isPdf      = !empty($isPdfMode);

$imgSrc = function (?string $relPath) use ($isPdf): string {
    if (!$relPath) return '';
    if ($isPdf) {
        $full = PUBLIC_PATH . '/uploads/' . ltrim($relPath, '/');
        if (!file_exists($full)) return '';
        $ext  = strtolower(pathinfo($full, PATHINFO_EXTENSION));
        $mime = $ext === 'png' ? 'image/png' : ($ext === 'webp' ? 'image/webp' : 'image/jpeg');
        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($full));
    }
    return Helper::uploadUrl($relPath);
};

$apUtama    = array_values(array_filter($approvals, fn($a) => ($a['posisi_section'] ?? 'utama') === 'utama'));
$apLampiran = array_values(array_filter($approvals, fn($a) => ($a['posisi_section'] ?? 'utama') === 'lampiran'));
$hasMapsLampiran = ($jenis === 'rfp_perjalanan') && !empty($items);
$hasLampiranPage = $hasMapsLampiran || !empty($lampiran);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?= Helper::e($surat['perihal']) ?></title>
<style>
  @page { margin: 16mm 15mm; }
  body {
    font-family: "DejaVu Sans", Arial, sans-serif;
    font-size: 11px;
    color: #111;
    line-height: 1.45;
    margin: 0;
  }
  .no-print-bar {
    background: #1a5c38; color: #fff; padding: 10px 16px;
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 16px;
  }
  .btn-print {
    background: #fff; color: #1a5c38; border: none; padding: 6px 14px;
    border-radius: 6px; font-weight: bold; cursor: pointer; text-decoration: none; font-size: 12px;
  }
  .doc-title {
    font-size: 16px; font-weight: bold; text-align: center;
    letter-spacing: 0.5px; margin-bottom: 14px; text-transform: uppercase;
  }
  table.meta-tbl { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
  table.meta-tbl td { padding: 3px 4px; vertical-align: top; }
  table.grid-tbl { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
  table.grid-tbl th, table.grid-tbl td {
    border: 1px solid #333; padding: 6px 7px; vertical-align: middle; word-break: break-word;
  }
  table.grid-tbl th { background: #f2f4f7; font-weight: bold; text-align: center; }
  .text-right { text-align: right; }
  .text-center { text-align: center; }
  .fw-bold { font-weight: bold; }
  .sig-table { width: 100%; border-collapse: collapse; margin-top: 22px; }
  .sig-table td { text-align: center; vertical-align: bottom; padding: 6px 8px; }
  .sig-img { max-height: 62px; max-width: 150px; display: block; margin: 4px auto; }
  .sig-space { height: 64px; }
  .page-break { page-break-before: always; }
  .lampiran-box {
    border: 1px solid #ccc; padding: 8px; margin-bottom: 12px; text-align: center;
    page-break-inside: avoid;
  }
  .lampiran-img { max-width: 100%; max-height: 320px; margin-top: 6px; }
  .maps-img { max-width: 135px; max-height: 150px; display: block; margin: 0 auto; }
  @media print { .no-print-bar { display: none !important; } }
</style>
</head>
<body>

<?php if (!$isPdf): ?>
<div class="no-print-bar">
  <span>Preview Dokumen: <strong><?= Helper::e($surat['perihal']) ?></strong></span>
  <div>
    <button class="btn-print" onclick="window.print()">Cetak / Print</button>
    <a class="btn-print" href="<?= Helper::baseUrl('surat/pdf/' . $surat['id']) ?>" style="margin-left:6px">Download PDF</a>
  </div>
</div>
<?php endif; ?>

<?php if ($jenis === 'rfp_perjalanan' || $jenis === 'rfp_operasional'): ?>
  <!-- =========================================================
       TEMPLATE 1 & 3: REQUEST FOR PAYMENT (RFP)
       ========================================================= -->
  <div class="doc-title">REQUEST FOR PAYMENT</div>

  <table class="meta-tbl">
    <tr>
      <td style="width:120px" class="fw-bold">Tanggal</td>
      <td style="width:12px">:</td>
      <td><?= Helper::dateId($surat['tanggal_surat']) ?></td>
    </tr>
    <tr>
      <td class="fw-bold">Unit</td>
      <td>:</td>
      <td><?= Helper::e($surat['unit']) ?></td>
    </tr>
    <tr>
      <td class="fw-bold">Jenis Transaksi</td>
      <td>:</td>
      <td><?= Helper::e($surat['perihal']) ?></td>
    </tr>
    <?php if (!empty($surat['nomor_surat'])): ?>
    <tr>
      <td class="fw-bold">Nomor</td>
      <td>:</td>
      <td><?= Helper::e($surat['nomor_surat']) ?></td>
    </tr>
    <?php endif; ?>
  </table>

  <table class="grid-tbl">
    <thead>
      <tr>
        <th style="width:30px">No</th>
        <th>Description</th>
        <th style="width:105px">Amount</th>
        <th style="width:140px">No Rekening Tujuan</th>
        <th style="width:155px">Dasar Pengajuan</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1; foreach ($items as $it): ?>
      <tr>
        <td class="text-center"><?= $no++ ?>.</td>
        <td><?= nl2br(Helper::e($it['deskripsi'])) ?></td>
        <td class="text-right">Rp <?= number_format((float)$it['nominal'], 0, ',', '.') ?></td>
        <td><?= Helper::e($it['rekening_tujuan'] ?: '-') ?></td>
        <td style="font-size:9px"><?= Helper::e($it['dasar_url'] ?: '') ?></td>
      </tr>
      <?php endforeach; ?>
      <tr>
        <td colspan="2" class="text-right fw-bold">Total Request For Payment</td>
        <td class="text-right fw-bold">Rp <?= number_format((float)$surat['total_nominal'], 0, ',', '.') ?></td>
        <td colspan="2"></td>
      </tr>
    </tbody>
  </table>

  <?php if ($hasLampiranPage): ?>
    <p style="font-style:italic; font-size:10.5px;">Lampiran ada di halaman berikutnya.</p>
  <?php endif; ?>

  <?php if (!empty($apUtama)): ?>
  <table class="sig-table">
    <tr>
      <?php foreach ($apUtama as $ap):
        $ttdFile = $ap['ttd_image'] ?: ($ap['user_ttd_image'] ?? '');
        $ttdSrc  = $ttdFile ? $imgSrc('ttd/' . $ttdFile) : '';
      ?>
      <td>
        <div><?= Helper::e($ap['peran_label']) ?>,</div>
        <?php if ($ttdSrc): ?>
          <img src="<?= $ttdSrc ?>" class="sig-img" alt="TTD">
        <?php else: ?>
          <div class="sig-space"></div>
        <?php endif; ?>
        <div class="fw-bold" style="text-decoration:underline"><?= Helper::e($ap['nama_pejabat']) ?></div>
        <div><?= Helper::e($ap['jabatan_pejabat']) ?></div>
      </td>
      <?php endforeach; ?>
    </tr>
  </table>
  <?php endif; ?>

<?php elseif ($jenis === 'tugas_lembur'): ?>
  <!-- =========================================================
       TEMPLATE 2: SURAT TUGAS LEMBUR
       ========================================================= -->
  <div style="text-align:right; margin-bottom:10px;">
    <?= Helper::e($d['kota_surat'] ?? 'Bogor') ?>, <?= Helper::dateId($surat['tanggal_surat']) ?>
  </div>

  <table class="meta-tbl">
    <tr>
      <td style="width:75px">Nomor</td>
      <td style="width:12px">:</td>
      <td><?= Helper::e($surat['nomor_surat'] ?: '-') ?></td>
    </tr>
    <tr>
      <td>Hal</td>
      <td>:</td>
      <td class="fw-bold"><?= Helper::e($surat['perihal']) ?></td>
    </tr>
  </table>

  <p>Yang bertandatangan di bawah ini:</p>
  <table class="meta-tbl" style="margin-left:18px;">
    <tr>
      <td style="width:130px">Nama Lengkap</td>
      <td style="width:12px">:</td>
      <td><?= Helper::e($d['pemberi_nama'] ?? '') ?></td>
    </tr>
    <tr>
      <td>Jabatan</td>
      <td>:</td>
      <td><?= Helper::e($d['pemberi_jabatan'] ?? '') ?></td>
    </tr>
  </table>

  <p>menugaskan kepada:</p>
  <table class="meta-tbl" style="margin-left:18px;">
    <tr>
      <td style="width:130px">Nama Lengkap</td>
      <td style="width:12px">:</td>
      <td class="fw-bold"><?= Helper::e($d['penerima_nama'] ?? '') ?></td>
    </tr>
    <tr>
      <td>Jabatan</td>
      <td>:</td>
      <td><?= Helper::e($d['penerima_jabatan'] ?? '') ?></td>
    </tr>
  </table>

  <p>untuk melaksanakan tugas lembur pada:</p>
  <table class="meta-tbl" style="margin-left:18px;">
    <tr>
      <td style="width:130px">Hari, tanggal</td>
      <td style="width:12px">:</td>
      <td><?= Helper::e($d['hari_tanggal_lembur'] ?? Helper::dateId($surat['tanggal_surat'])) ?></td>
    </tr>
    <tr>
      <td>Durasi</td>
      <td>:</td>
      <td><?= Helper::e($d['durasi_lembur'] ?? 'sesuai presensi') ?></td>
    </tr>
    <tr>
      <td>Lokasi</td>
      <td>:</td>
      <td><?= Helper::e($d['lokasi_lembur'] ?? '') ?></td>
    </tr>
  </table>

  <p style="text-align:justify;">
    dengan alasan <?= Helper::e($d['alasan_lembur'] ?? '') ?>
    <?php if (!empty($d['hasil_diharapkan'])): ?>
      dan hasil yang diharapkan adalah <?= Helper::e($d['hasil_diharapkan']) ?>.
    <?php endif; ?>
  </p>

  <?php if (!empty($d['nb_lembur'])): ?>
    <p class="fw-bold"><?= Helper::e($d['nb_lembur']) ?></p>
  <?php endif; ?>

  <p>Demikian surat tugas ini dibuat untuk dipergunakan sebagaimana mestinya dan dilaksanakan dengan penuh tanggung jawab.</p>
  <p><em>Wassalamualaikum warahmatullahi wabarakatuh.</em></p>

  <table class="sig-table">
    <tr>
      <td style="width:55%"></td>
      <td>
        <?php $ap = $apUtama[0] ?? null;
          $ttdFile = $ap ? ($ap['ttd_image'] ?: ($ap['user_ttd_image'] ?? '')) : '';
          $ttdSrc  = $ttdFile ? $imgSrc('ttd/' . $ttdFile) : '';
        ?>
        <div><?= Helper::e($ap['peran_label'] ?? 'Pemberi Tugas') ?>,</div>
        <?php if ($ttdSrc): ?>
          <img src="<?= $ttdSrc ?>" class="sig-img" alt="TTD">
        <?php else: ?>
          <div class="sig-space"></div>
        <?php endif; ?>
        <div class="fw-bold"><?= Helper::e($ap['nama_pejabat'] ?? ($d['pemberi_nama'] ?? '')) ?></div>
        <div><?= Helper::e($ap['jabatan_pejabat'] ?? ($d['pemberi_jabatan'] ?? '')) ?></div>
      </td>
    </tr>
  </table>

<?php else: ?>
  <!-- =========================================================
       AGENDA SURAT MASUK / KELUAR UMUM
       ========================================================= -->
  <div class="doc-title"><?= Helper::e(SuratModel::JENIS_LIST[$jenis] ?? 'Dokumen Surat') ?></div>
  <table class="grid-tbl">
    <tr><th style="width:150px; text-align:left">Nomor Surat</th><td><?= Helper::e($surat['nomor_surat'] ?: '-') ?></td></tr>
    <tr><th style="text-align:left">Tanggal</th><td><?= Helper::dateId($surat['tanggal_surat']) ?></td></tr>
    <tr><th style="text-align:left">Unit</th><td><?= Helper::e($surat['unit']) ?></td></tr>
    <tr><th style="text-align:left">Perihal</th><td class="fw-bold"><?= Helper::e($surat['perihal']) ?></td></tr>
    <tr><th style="text-align:left">Pengirim / Tujuan</th><td><?= Helper::e($d['pihak_terkait'] ?? '-') ?></td></tr>
    <tr><th style="text-align:left">Ringkasan Isi</th><td><?= nl2br(Helper::e($d['ringkasan_isi'] ?? '-')) ?></td></tr>
  </table>
<?php endif; ?>

<?php if ($hasMapsLampiran): ?>
  <!-- =========================================================
       LAMPIRAN HALAMAN BERIKUTNYA: LAPORAN BEBAN PERJALANAN DINAS
       ========================================================= -->
  <div class="page-break"></div>
  <div class="doc-title" style="font-size:13px; margin-bottom:4px;">
    <?= Helper::e($d['judul_lampiran_perjalanan'] ?? 'LAPORAN BEBAN PERJALANAN DINAS') ?>
  </div>
  <?php if (!empty($d['subjudul_lampiran'])): ?>
    <div style="margin-bottom:8px; font-weight:bold;"><?= Helper::e($d['subjudul_lampiran']) ?></div>
  <?php endif; ?>

  <table class="grid-tbl" style="font-size:10px;">
    <thead>
      <tr>
        <th style="width:24px">No</th>
        <th>Nama Guru / Pegawai</th>
        <th>Tujuan</th>
        <th style="width:55px">Jarak Tempuh</th>
        <th style="width:95px">Jumlah km</th>
        <th style="width:80px">Biaya Transport</th>
        <th style="width:145px">Bukti Jarak</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $tarif = (int)($d['tarif_per_km'] ?? 2000);
        $no = 1;
        foreach ($items as $it):
          $km1 = (float)$it['jarak_km'];
          $km2 = $km1 * 2;
          $mapsSrc = !empty($it['foto_bukti']) ? $imgSrc("surat/{$surat['id']}/{$it['foto_bukti']}") : '';
      ?>
      <tr>
        <td class="text-center"><?= $no++ ?></td>
        <td class="fw-bold"><?= Helper::e($it['deskripsi']) ?></td>
        <td>
          <div><?= Helper::e($it['rute_pergi'] ?: '-') ?></div>
          <hr style="border:none;border-top:1px solid #999;margin:4px 0">
          <div><?= Helper::e($it['rute_pulang'] ?: '-') ?></div>
        </td>
        <td class="text-center">
          <div><?= $km1 ?> km</div>
          <hr style="border:none;border-top:1px solid #999;margin:4px 0">
          <div><?= $km1 ?> km</div>
        </td>
        <td class="text-center"><?= $km2 ?> km x Rp <?= number_format($tarif, 0, ',', '.') ?></td>
        <td class="text-right fw-bold">Rp <?= number_format((float)$it['nominal'], 0, ',', '.') ?></td>
        <td class="text-center">
          <?php if ($mapsSrc): ?>
            <img src="<?= $mapsSrc ?>" class="maps-img" alt="Bukti Jarak">
          <?php else: ?>
            <span style="color:#888">-</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <?php if (!empty($apLampiran)): ?>
  <table class="sig-table">
    <tr>
      <?php foreach ($apLampiran as $ap):
        $ttdFile = $ap['ttd_image'] ?: ($ap['user_ttd_image'] ?? '');
        $ttdSrc  = $ttdFile ? $imgSrc('ttd/' . $ttdFile) : '';
      ?>
      <td>
        <div><?= Helper::e($ap['peran_label']) ?>,</div>
        <?php if ($ttdSrc): ?>
          <img src="<?= $ttdSrc ?>" class="sig-img" alt="TTD">
        <?php else: ?>
          <div class="sig-space"></div>
        <?php endif; ?>
        <div class="fw-bold" style="text-decoration:underline"><?= Helper::e($ap['nama_pejabat']) ?></div>
        <div><?= Helper::e($ap['jabatan_pejabat']) ?></div>
      </td>
      <?php endforeach; ?>
    </tr>
  </table>
  <?php endif; ?>
<?php endif; ?>

<?php if (!empty($lampiran)): ?>
  <!-- =========================================================
       LAMPIRAN FOTO DOKUMENTASI / BUKTI TAGIHAN
       ========================================================= -->
  <div class="page-break"></div>
  <div class="doc-title" style="font-size:13px;">LAMPIRAN DOKUMENTASI / BUKTI</div>
  <?php foreach ($lampiran as $lp):
    $src = $imgSrc("surat/{$surat['id']}/{$lp['file_path']}");
    if (!$src) continue;
  ?>
  <div class="lampiran-box">
    <?php if (!empty($lp['judul'])): ?>
      <div class="fw-bold" style="margin-bottom:4px;"><?= Helper::e($lp['judul']) ?></div>
    <?php endif; ?>
    <img src="<?= $src ?>" class="lampiran-img" alt="Lampiran">
  </div>
  <?php endforeach; ?>
<?php endif; ?>

</body>
</html>
