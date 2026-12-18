<?php
$units = array_values(array_filter($rangking ?? [], static function ($row) { return is_object($row) && isset($row->unit); }));
usort($units, static function ($a, $b) { return (float)str_replace(',', '', $b->total_rata ?? 0) <=> (float)str_replace(',', '', $a->total_rata ?? 0); });
$active = $periode[0] ?? null;
$periodLabel = $active ? $active->periode_mulai . '–' . $active->periode_selesai : 'Belum ditetapkan';
$visionText = trim(strip_tags($visi[0]->uraian ?? ''));
$missionList = $misi ?? [];
$fmt = static function ($n) { return number_format((float)str_replace(',', '', (string)$n), 2, ',', '.'); };
$asset = static function ($p) { return esc(base_url($p), 'attr'); };
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="description" content="Portal Sistem Akuntabilitas Kinerja Instansi Pemerintah Kabupaten Lombok Utara.">
<title>PORTAL SAKIP LOTARA</title>
<link rel="icon" href="<?= $asset('favicon.ico') ?>?v=lotara">
<link rel="stylesheet" href="<?= $asset('assets/landing/css/lotara-home.css') ?>">
<link rel="stylesheet" href="/assets/landing/css/lotara-font.css">
<style>#document-filters label,#document-filters select{min-width:0;max-width:100%}
#document-filters select[data-field="year"]{height:46px;border-color:#b4cebe;color:var(--forest)}
.lhe-ranking{margin:24px 0}
.lhe-ranking h3{margin:0 0 12px;color:var(--forest);font-size:20px}
.lhe-ranking ol{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px;padding:0;margin:0;list-style:none}
.lhe-ranking li{display:grid;grid-template-columns:auto 1fr;grid-template-rows:32px 1fr auto;align-items:center;gap:12px 8px;padding:16px;border:1px solid var(--line);border-radius:14px;color:var(--forest);background:white}
.lhe-position{display:grid;place-items:center;width:32px;height:32px;border-radius:50%;background:var(--paper);color:var(--forest);font-weight:700}
.lhe-ranking strong{grid-column:2;grid-row:1;justify-self:end;font-size:24px;font-variant-numeric:tabular-nums;line-height:1}
.lhe-name{grid-column:1/-1;grid-row:2;align-self:start;font-size:14px;font-weight:600;line-height:1.45;overflow-wrap:anywhere}
.lhe-grade{grid-column:1/-1;grid-row:3;display:flex;align-items:center;gap:8px;font-size:13px;line-height:1.3;border-top:1px solid var(--line);padding-top:10px}
.lhe-grade b{flex:0 0 34px;text-align:center;padding:5px 0;border-radius:6px;background:var(--paper);color:var(--forest)}
.lhe-ranking li:first-child .lhe-grade{border-color:rgba(255,255,255,.25)}
.lhe-ranking li:first-child .lhe-grade b{background:#ffdc62}
.lhe-ranking li:first-child{background:var(--forest);color:white}
.lhe-ranking li:first-child .lhe-position{background:transparent;width:auto;display:flex;gap:5px;color:#ffdc62}
@media(max-width:960px){
 .lhe-ranking ol{grid-template-columns:1fr}
 .lhe-ranking li{grid-template-columns:44px minmax(0,1fr) auto;grid-template-rows:auto auto;gap:6px 10px;padding:12px}
 .lhe-position{grid-column:1;grid-row:1/3;justify-self:center}
 .lhe-name{grid-column:2;grid-row:1}
 .lhe-grade{grid-column:2/-1;grid-row:2;border:0;padding:0}
 .lhe-ranking strong{grid-column:3;font-size:20px}
}
.brand .brand-version{display:inline-block;vertical-align:middle;padding:3px 6px;border-radius:5px;background:#ffe68a;color:#183e2c;font-size:8px;font-weight:700;letter-spacing:.2px;line-height:1.15;white-space:nowrap}
@media(max-width:480px){.navigation .brand .brand-version{font-size:8px;padding:2px 4px}}
</style></head>
<body>
<header class="topbar">
 <div class="shell navigation">
  <a class="brand" href="#beranda"><img src="<?= $asset('assets/img/logo_lotara.png') ?>" alt="Lambang Lombok Utara"><span><strong>SAKIP <em>LOTARA</em> <span class="brand-version">Versi 2</span></strong><small>Pemerintah Kabupaten Lombok Utara</small></span></a>
  <nav aria-label="Navigasi utama"><a href="#beranda">Beranda</a><a href="#kinerja">Kinerja OPD</a><a href="#bagan">Bagan Kinerja</a><a href="#perencanaan">RPJMD</a><a href="#dokumen-publik">Unduhan</a><a href="#layanan">Layanan</a></nav>
  <a class="button nav-login" href="/auth">Masuk <span aria-hidden="true">↗</span></a>
 </div>
</header>
<main>
<section id="beranda" class="hero">
 <div class="mountains" aria-hidden="true"><svg viewBox="0 0 960 440" preserveAspectRatio="xMidYMax slice"><path fill="#316744" d="M0 355L175 205 280 275 435 65 620 294 742 120 960 300V440H0Z"/><path fill="#4c8a5f" d="M0 390L220 290 345 335 505 212 675 346 825 244 960 310V440H0Z"/><path fill="#63a477" d="M0 410Q220 345 405 390T790 363T960 400V440H0Z"/></svg></div>
 <div class="shell hero-content">
  <div class="hero-copy">
   <span class="eyebrow"><span class="status-dot"></span> PORTAL KINERJA PEMERINTAH DAERAH</span>
   <h1>Akuntabilitas kinerja,<br><span>untuk Lombok Utara.</span></h1>
   <p>Sistem Akuntabilitas Kinerja Instansi Pemerintah yang mengintegrasikan perencanaan, pengukuran, pemantauan, dan evaluasi kinerja perangkat daerah.</p>
   <div class="hero-actions"><a class="button primary" href="#kinerja">Kinerja Perangkat Daerah</a><a class="button primary" href="#bagan">Cascading dan Pohon Kinerja</a></div>
  </div>
  <aside class="hero-panel"><div class="panel-label">RPJMD · PERIODE AKTIF</div><div class="period"><?= esc($periodLabel) ?></div><div class="panel-rule"></div><span class="panel-label">VISI DAERAH</span><p><?= esc($visionText ?: 'Visi belum tersedia') ?></p><a href="#perencanaan">Lihat visi dan misi →</a></aside>
 </div>
</section>
<section class="shell stat-strip" aria-label="Ringkasan data">
 <div><span class="stat-icon">01</span><div><strong><?= count($units) ?></strong><small>Perangkat daerah / unit terdaftar</small></div></div>
 <div><span class="stat-icon">02</span><div><strong><?= count($missionList) ?></strong><small>Misi periode aktif</small></div></div>
 <div><span class="stat-icon">03</span><div><strong><?= esc(date('Y')) ?></strong><small>Tahun pemantauan kinerja</small></div></div>
</section>
<section id="kinerja" class="shell section">
 <div class="section-head"><div><span class="kicker">TRANSPARANSI KINERJA</span><h2>Ringkasan kinerja perangkat daerah</h2><p>Data peringkat berdasarkan penghitungan Portal SAKIP tahun <?= esc($rankingYear) ?>.</p></div><div class="controls"><button type="button" id="prev-report" aria-label="Laporan sebelumnya">←</button><button type="button" id="next-report" aria-label="Laporan berikutnya">→</button></div></div>
 <?php if ($rankingPeriods): ?>
 <form id="ranking-filter" class="ranking-filter" method="get" action="<?= $asset('') ?>#kinerja">
  <label>Periode RPJMD
   <select name="periode" id="ranking-period">
    <?php foreach ($rankingPeriods as $period): ?>
    <option value="<?= esc((string) $period->id_renstra, 'attr') ?>" data-start="<?= (int) $period->periode_mulai ?>" data-end="<?= (int) $period->periode_selesai ?>"<?= $period->id_renstra === $rankingPeriodId ? ' selected' : '' ?>><?= (int) $period->periode_mulai ?>–<?= (int) $period->periode_selesai ?></option>
    <?php endforeach; ?>
   </select>
  </label>
  <label>Tahun
   <select name="tahun" id="ranking-year">
    <?php foreach ($rankingYears as $year): ?>
    <option value="<?= $year ?>"<?= $year === $rankingYear ? ' selected' : '' ?>><?= $year ?></option>
    <?php endforeach; ?>
   </select>
  </label>
 </form>
 <?php endif; ?>
 <section class="lhe-ranking" aria-labelledby="lhe-heading">
  <h3 id="lhe-heading">Predikat LHE AKIP &middot; <?= (int) $rankingYear ?></h3>
  <?php if (!empty($lheRanking)): ?>
  <ol>
   <?php foreach ($lheRanking as $index => $entry): ?>
   <li>
    <span class="lhe-position" aria-label="Peringkat <?= $index + 1 ?>"><?php if ($index === 0): ?><svg width="24" height="30" viewBox="0 0 24 30" aria-hidden="true"><path fill="#ef6656" d="M1 1h7l7 12H8z"/><path fill="#8ccef8" d="M16 1h7l-7 12H9z"/><circle cx="12" cy="19" r="10" fill="#ffd24a" stroke="#fff0a3"/><circle cx="12" cy="19" r="7.5" fill="none" stroke="#c38112"/><path fill="#995b04" d="m12 13.5 1.6 3.5 3.9.4-2.9 2.7.8 3.8-3.4-2-3.4 2 .8-3.8-2.9-2.7 3.9-.4z"/></svg><?php endif; ?><?= $index + 1 ?></span>
    <strong><?= number_format((float) $entry->nilai, 2, ',', '.') ?></strong>
    <span class="lhe-name"><?= esc($entry->unit) ?></span>
    <?php $grade = \App\Models\LkeAkipModel::finalGrade($entry->nilai); ?>
    <?php if ($grade !== null): ?>
    <span class="lhe-grade"><b><?= esc($grade) ?></b> <?= esc(\App\Models\LkeAkipModel::FINAL_GRADES[$grade][1]) ?></span>
    <?php endif; ?>
   </li>
   <?php endforeach; ?>
  </ol>
  <?php else: ?>
  <p class="empty">Belum ada nilai LHE untuk tahun <?= (int) $rankingYear ?>.</p>
  <?php endif; ?>
 </section>
 <?php if ($units): ?>
 <?php
 $chartUnits = array_slice($units, 0, 10);
 $chartScores = array_map(static function ($unit): float {
     return (float) str_replace(',', '', $unit->total_rata ?? 0);
 }, $chartUnits);
 $chartMin = min(0, ...$chartScores);
 $chartMax = max(100, ...$chartScores);
 $chartRange = $chartMax - $chartMin;
 ?>
 <figure class="ranking-chart">
  <figcaption>
   <strong>Grafik Peringkat OPD</strong>
   <span><?= count($chartUnits) === count($units) ? 'Skor rata-rata kinerja' : '10 OPD teratas berdasarkan skor rata-rata kinerja' ?></span>
  </figcaption>
  <ol class="ranking-chart-list">
   <?php foreach ($chartUnits as $index => $unit): ?>
    <?php
    $score = $chartScores[$index];
    $barStart = (min(0, $score) - $chartMin) / $chartRange * 100;
    $barWidth = abs($score) / $chartRange * 100;
    ?>
    <li class="ranking-chart-row">
     <span class="ranking-chart-unit"><?= esc($unit->unit) ?></span>
     <span class="ranking-chart-track" aria-hidden="true">
      <span style="left:<?= number_format($barStart, 4, '.', '') ?>%;width:<?= number_format($barWidth, 4, '.', '') ?>%"></span>
     </span>
     <strong class="ranking-chart-score"><?= $fmt($score) ?></strong>
    </li>
   <?php endforeach; ?>
  </ol>
 </figure>
 <div class="reports" id="reports" tabindex="0" aria-label="Kartu kinerja perangkat daerah">
 <?php foreach ($units as $i => $u): ?>
 <article class="report"><div class="report-top"><span>PERANGKAT DAERAH</span><b><?= str_pad((string)($i+1),2,'0',STR_PAD_LEFT) ?></b></div><h3><?= esc($u->unit) ?></h3><div class="report-score"><span>Skor rata-rata kinerja</span><strong><?= $fmt($u->total_rata ?? 0) ?></strong></div><div class="bar" aria-hidden="true"><i style="width:<?= max(0,min(100,(float)str_replace(',','',$u->total_rata ?? 0))) ?>%"></i></div><div class="report-breakdown"><div><span>Program</span><b><?= $fmt($u->rata_inter ?? 0) ?></b></div><div><span>Kegiatan</span><b><?= $fmt($u->rata_immediate ?? 0) ?></b></div><div><span>Subkegiatan</span><b><?= $fmt($u->rata_kinerja ?? 0) ?></b></div></div></article>
 <?php endforeach; ?>
 </div>
 <details class="all-data" open><summary>Peringkat OPD (<?= count($units) ?>)</summary><div class="table-scroll"><table><thead><tr><th scope="col">Peringkat</th><th scope="col">Perangkat daerah</th><th>Skor rata-rata</th><th>Program</th><th>Kegiatan</th><th>Subkegiatan</th></tr></thead><tbody><?php foreach($units as $i=>$u): ?><tr><td><?= $i+1 ?></td><td><?= esc($u->unit) ?></td><td><?= $fmt($u->total_rata ?? 0) ?></td><td><?= $fmt($u->rata_inter ?? 0) ?></td><td><?= $fmt($u->rata_immediate ?? 0) ?></td><td><?= $fmt($u->rata_kinerja ?? 0) ?></td></tr><?php endforeach; ?></tbody></table></div></details>
 <?php else: ?><p class="empty">Belum ada data kinerja perangkat daerah untuk ditampilkan.</p><?php endif; ?>
</section>
<?php include __DIR__ . '/bagan_publik.php'; ?>
<section id="dokumen-publik" class="shell section">
 <h2>Unduh Dokumen</h2>
 <p>Pilih perangkat daerah, jenis dokumen, atau tahun untuk menemukan berkas yang Anda perlukan.</p>
 <?php if (!empty($publicDocuments) || !empty($documentTypes)): ?>
 <?php
 $documentUnits = array_column($publicDocuments, 'unit', 'id_unit');
 natcasesort($documentUnits);
 $documentYears = array_unique(array_column($publicDocuments, 'tahun'));
 rsort($documentYears, SORT_NUMERIC);
 ?>
 <div class="ranking-filter" id="document-filters" role="group" aria-label="Filter dokumen">
  <div class="bagan-unit-field">
   <label for="document-unit">Perangkat Daerah</label>
   <select id="document-unit" data-field="unit">
    <option value="">Semua perangkat daerah</option>
    <?php foreach ($documentUnits as $key => $option): ?>
    <option value="<?= esc((string) $key, 'attr') ?>"><?= esc($option) ?></option>
    <?php endforeach; ?>
   </select>
  </div>
  <div class="bagan-unit-field">
   <label for="document-type">Jenis Dokumen</label>
   <select id="document-type" data-field="type">
    <option value="">Semua jenis dokumen</option>
    <?php foreach ($documentTypes as $key => $option): ?>
    <option value="<?= esc((string) $key, 'attr') ?>"><?= esc($option) ?></option>
    <?php endforeach; ?>
   </select>
  </div>
  <label>Tahun
   <select data-field="year">
    <option value="">Semua tahun</option>
    <?php foreach ($documentYears as $year): ?>
    <option value="<?= (int) $year ?>"><?= (int) $year ?></option>
    <?php endforeach; ?>
   </select>
  </label>
 </div>
 <p id="document-empty" class="empty" role="status" hidden>Belum ada dokumen yang sesuai dengan filter.</p>
 <div class="table-scroll">
  <table id="document-table" aria-label="Dokumen kinerja perangkat daerah">
   <thead><tr><th scope="col">Perangkat Daerah</th><th scope="col">Judul Dokumen</th><th scope="col">Jenis Dokumen</th><th scope="col">Tahun</th><th scope="col">Unduhan</th></tr></thead>
   <tbody>
   <?php foreach ($publicDocuments as $document): ?>
    <?php $type = $document->category; $title = trim($document->judul_dokumen ?? '') ?: $type; ?>
    <tr data-unit="<?= esc((string) $document->id_unit, 'attr') ?>" data-type="<?= esc($document->jenis, 'attr') ?>" data-year="<?= (int) $document->tahun ?>">
     <th scope="row"><?= esc($document->unit) ?></th>
     <td><?= esc($title) ?></td><td><?= esc($type) ?></td><td><?= (int) $document->tahun ?></td>
     <td><a class="button primary" href="<?= esc('/' . $document->download, 'attr') ?>" aria-label="<?= esc('Unduh ' . $title . ' ' . $document->unit . ' ' . $document->tahun, 'attr') ?>">Unduh <?= esc($document->format) ?></a></td>
    </tr>
   <?php endforeach; ?>
   </tbody>
  </table>
 </div>
 <?php else: ?>
 <p class="empty">Belum ada dokumen yang diterbitkan.</p>
 <?php endif; ?>
</section>
<section id="layanan" class="service-bg"><div class="shell section"><span class="kicker">LAYANAN DIGITAL</span><h2>Satu portal, berbagai layanan kinerja</h2><div class="services">
 <a class="service" href="#perencanaan"><div class="service-symbol">⌘</div><h3>Perencanaan RPJMD</h3><p>Visi, misi, tujuan dan sasaran pembangunan daerah.</p><span>Lihat perencanaan →</span></a>
 <a class="service" href="#kinerja"><div class="service-symbol">▥</div><h3>Kinerja Perangkat Daerah</h3><p>Ringkasan capaian program, kegiatan dan subkegiatan.</p><span>Lihat capaian →</span></a>
 <a class="service" href="/auth"><div class="service-symbol">✓</div><h3>Renstra &amp; Rencana Aksi</h3><p>Pengelolaan perencanaan dan indikator oleh operator.</p><span>Masuk untuk mengelola →</span></a>
 <a class="service" href="/auth"><div class="service-symbol">↗</div><h3>Monitoring &amp; Evaluasi</h3><p>Pemantauan pelaksanaan dan evaluasi kinerja.</p><span>Masuk untuk mengelola →</span></a>
</div></div></section>
<section id="perencanaan" class="shell section planning"><div><span class="kicker">ARAH PEMBANGUNAN</span><h2>Visi &amp; Misi RPJMD</h2><p>Periode <?= esc($periodLabel) ?></p><div class="vision"><?= esc($visionText ?: 'Visi belum tersedia') ?></div></div><div class="missions"><h3>Misi pembangunan</h3><?php if ($missionList): ?><ol><?php foreach($missionList as $item): ?><li><?= esc(trim(strip_tags($item->uraian ?? ''))) ?></li><?php endforeach; ?></ol><?php else: ?><p>Data misi belum tersedia.</p><?php endif; ?></div></section>
<section id="login-form" class="login-section"><div class="shell login-layout"><div><span class="eyebrow">RUANG KERJA OPERATOR</span><h2>Kelola kinerja secara terintegrasi.</h2><p>Masuk menggunakan akun SAKIP perangkat daerah yang telah terdaftar.</p></div><div><a class="button login-cta" href="/auth">Masuk ke Portal SAKIP &rarr;</a></div></div></section>
</main>
<footer id="kontak">
 <div class="shell footer-main"><div><a class="brand" href="#beranda"><img src="<?= $asset('assets/img/logo_lotara.png') ?>" alt="Lambang Lombok Utara"><span><strong>SAKIP LOTARA <span class="brand-version">Versi 2</span></strong><small>Pemerintah Kabupaten Lombok Utara</small></span></a><p>Sistem Akuntabilitas Kinerja Instansi Pemerintah.</p></div><div><h3>Kontak</h3><p>Jl. Lapangan Supersemar, Tanjung, Kabupaten Lombok Utara, Nusa Tenggara Barat</p><a href="mailto:bagianorganisasi@lombokutarakab.go.id">bagianorganisasi@lombokutarakab.go.id</a></div><div><h3>Tautan</h3><a href="https://lombokutarakab.go.id">Website Pemerintah Daerah ↗</a><a href="/auth">Login SAKIP</a></div></div>
 <div class="shell copyright footer-bottom">
 <span>© <?= esc(date('Y')) ?> Pemerintah Kabupaten Lombok Utara.</span>
 <?php if (isset($visitorStats)): ?>
 <section class="visitor-stats" aria-label="Statistik pengunjung">
 <dl class="visitor-stats-grid">
  <div title="Pengunjung hari ini">
   <dt><span class="visitor-label">Pengunjung hari ini</span><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5"/></svg></dt>
   <dd><?= number_format($visitorStats['hari_ini'], 0, ',', '.') ?></dd>
  </div>
  <div title="Pengunjung bulan ini">
   <dt><span class="visitor-label">Pengunjung bulan ini</span><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18M8 15h2m4 0h2"/></svg></dt>
   <dd><?= number_format($visitorStats['bulan_ini'], 0, ',', '.') ?></dd>
  </div>
  <div title="Total kunjungan">
   <dt><span class="visitor-label">Total kunjungan</span><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="7" r="3"/><path d="M3 20v-2a5 5 0 0 1 5-5h2a5 5 0 0 1 5 5v2M16 4a3 3 0 0 1 0 6m5 10v-2a5 5 0 0 0-4-5"/></svg></dt>
   <dd><?= number_format($visitorStats['total'], 0, ',', '.') ?></dd>
  </div>
 </dl>
 </section>
 <?php endif; ?>
 </div>
</footer>
<script>
(function(){
 const documentFilters = document.getElementById('document-filters');
 if (documentFilters) {
   const fields = [...documentFilters.querySelectorAll('[data-field]')];
   const documents = [...document.querySelectorAll('#document-table tbody tr')];
   const empty = document.getElementById('document-empty');
   const filterDocuments = function () {
     const filters = fields.map(field => [field.dataset.field, field.value]);
     let matches = 0;
     for (const row of documents) {
       const visible = filters.every(([key, value]) => !value || row.dataset[key] === value);
       row.hidden = !visible;
       if (visible) matches++;
     }
     empty.hidden = matches > 0;
   };
   document.addEventListener('DOMContentLoaded', () => {
     if (!window.jQuery?.fn.select2) return;
     for (const select of documentFilters.querySelectorAll('.bagan-unit-field select')) {
       const field = jQuery(select.parentElement);
       const name = select.dataset.field === 'unit' ? 'nama perangkat daerah' : 'jenis dokumen';
       jQuery(select).select2({
         width: '100%', dropdownParent: field, minimumResultsForSearch: 0,
         language: {noResults: () => 'Tidak ditemukan ' + name + ' yang sesuai.'}
       }).on('change', filterDocuments).on('select2:open', () => {
         field.find('.select2-search__field').attr({
           placeholder: 'Cari ' + name + '…', 'aria-label': 'Cari ' + name
         }).trigger('focus');
       });
     }
   });
   documentFilters.addEventListener('change', filterDocuments);
   filterDocuments();
 }
 const period = document.getElementById('ranking-period');
 const year = document.getElementById('ranking-year');
 const filters = document.getElementById('ranking-filter');
 if (filters) {
   period.addEventListener('change', function () {
     const {start, end} = period.selectedOptions[0].dataset;
     const selectedYear = Number(year.value);
     const currentYear = <?= (int) date('Y') ?>;
     const defaultYear = Math.max(Number(start), Math.min(currentYear, Number(end)));
     const nextYear = selectedYear >= Number(start) && selectedYear <= Number(end) ? selectedYear : defaultYear;
     year.options.length = 0;
     for (let optionYear = Number(end); optionYear >= Number(start); optionYear--) {
       year.add(new Option(optionYear, optionYear, false, optionYear === nextYear));
     }
   });
   filters.addEventListener('change', function (event) {
     if (event.target === period || event.target === year) {
       filters.requestSubmit();
     }
   });
 }
 const reports=document.getElementById('reports');
 function slide(direction){if(reports) reports.scrollBy({left:direction*Math.max(240,reports.clientWidth*.75),behavior:'smooth'});}
 document.getElementById('prev-report').addEventListener('click',()=>slide(-1));
 document.getElementById('next-report').addEventListener('click',()=>slide(1));
 if(!reports){document.getElementById('prev-report').disabled=true;document.getElementById('next-report').disabled=true;}
})();
</script>
</body>
</html>
