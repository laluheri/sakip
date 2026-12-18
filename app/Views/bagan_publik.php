<section id="bagan" class="shell section">
  <span class="kicker">PERENCANAAN KINERJA</span>
  <h2>Cascading dan Pohon Kinerja</h2>
  <div class="bagan-tabs" role="group" aria-label="Jenis bagan">
    <button type="button" data-chart="cascading" aria-pressed="true">Cascading</button>
    <button type="button" data-chart="pohon" aria-pressed="false">Pohon Kinerja</button>
  </div>
  <div class="bagan-tabs bagan-mode" role="group" aria-label="Tampilan">
    <span>Tampilan</span>
    <button type="button" data-view="list" aria-pressed="true">Daftar</button>
    <button type="button" data-view="graph" aria-pressed="false">Bagan</button>
  </div>
  <p id="bagan-info">Telusuri hubungan visi, misi, tujuan, sasaran, dan program beserta indikatornya.</p>
  <div class="bagan-filters">
    <label>Periode RPJMD
      <select id="bagan-periode">
        <?php foreach ($rankingPeriods as $period): ?>
        <option value="<?= esc($period->id_renstra, 'attr') ?>" <?= $period->id_renstra === $rankingPeriodId ? 'selected' : '' ?>><?= (int)$period->periode_mulai ?>–<?= (int)$period->periode_selesai ?></option>
        <?php endforeach ?>
      </select>
    </label>
    <div class="bagan-unit-field"><label for="bagan-unit">Perangkat daerah</label>
      <select id="bagan-unit">
        <?php foreach ($baganUnits as $unit): ?>
        <option value="<?= esc($unit->id_unit, 'attr') ?>" <?= $unit->kategori === 'pemda' ? 'selected' : '' ?>><?= esc($unit->unit) ?></option>
        <?php endforeach ?>
      </select>
    </div>
    <button id="bagan-toggle" type="button" disabled>Buka semua</button>
  </div>
  <p id="bagan-status" role="status"></p>
  <div id="bagan-tree"></div>
  <div id="bagan-graph" hidden>
    <div class="bagan-tools" role="group" aria-label="Kontrol bagan">
      <button type="button" data-tool="zoomIn" aria-label="Perbesar">+</button>
      <button type="button" data-tool="zoomOut" aria-label="Perkecil">−</button>
      <button type="button" data-tool="fit">Pas layar</button>
      <button type="button" data-tool="indicators" hidden aria-pressed="true">Indikator</button>
      <button type="button" data-tool="compact" aria-pressed="false">Compact</button>
      <button type="button" data-tool="swap">Swap</button>
      <button type="button" data-tool="expand">Expand</button>
      <button type="button" data-tool="collapse">Collapse</button>
      <button type="button" data-tool="export">Export PNG</button>
    </div>
    <div class="bagan-stage">
      <div id="bagan-canvas"></div>
      <aside id="bagan-detail" hidden aria-live="polite">
        <button type="button" id="bagan-close" aria-label="Tutup rincian">×</button>
        <div id="bagan-content"></div>
      </aside>
    </div>
  </div>
  <noscript>Aktifkan JavaScript untuk melihat bagan kinerja.</noscript>
</section>
<link rel="stylesheet" href="/assets/plugins/select2/css/select2.min.css">
<style>
#bagan{scroll-margin-top:24px;border-top:1px solid var(--line)}
#bagan h2{margin:6px 0 18px;font-size:clamp(25px,3vw,36px);line-height:1.2}
.bagan-tabs,.bagan-filters{display:flex;flex-wrap:wrap;gap:10px;align-items:end}
#bagan button,#bagan select{font:inherit;border-radius:8px;border:1px solid #b4cebe;background:white;color:var(--forest);padding:10px 16px;cursor:pointer;min-height:46px}
#bagan button{font-weight:700}
#bagan button[aria-pressed=true],#bagan button:hover:not(:disabled){background:var(--forest);color:white}
#bagan button:disabled{opacity:.55;cursor:default}
.bagan-filters{background:var(--paper);padding:17px;border-radius:14px}
.bagan-filters label{font-weight:600;min-width:0}
.bagan-unit-field{flex:1 1 300px;min-width:0}
.bagan-unit-field label{display:block;margin-bottom:5px}
.bagan-unit-field .select2-selection--single{height:46px;border:1px solid #b4cebe;border-radius:8px}
.bagan-unit-field .select2-selection--single .select2-selection__rendered{line-height:44px;padding:0 34px 0 16px;color:var(--forest);font-weight:600}
.bagan-unit-field .select2-selection--single .select2-selection__arrow{height:44px;right:8px}
.bagan-unit-field .select2-selection:focus{outline:2px solid var(--green)}
.bagan-unit-field .select2-dropdown{border-color:#b4cebe;overflow:hidden}
.bagan-unit-field .select2-search__field{font-size:16px;padding:9px;border-radius:5px}
.bagan-unit-field .select2-results__option{padding:9px 12px;font-size:14px;overflow-wrap:anywhere}
.bagan-unit-field .select2-selection--single:hover{border-color:var(--green);background:var(--paper)}
.bagan-unit-field .select2-results__option[aria-selected=true]{background:#e0f1e5;color:var(--forest);font-weight:600}
.bagan-unit-field .select2-results__option[aria-selected]:hover,
.bagan-unit-field .select2-results__option--highlighted[aria-selected]{background:#153e2b;color:#fff}
#bagan select{display:block;width:100%;margin-top:5px;font-weight:400;text-overflow:ellipsis}
#bagan-status:empty{display:none}
#bagan-status,#bagan-info{color:var(--muted);margin:14px 0}
#bagan-tree{max-height:65vh;overflow:auto;overscroll-behavior:contain}
#bagan-tree details,#bagan-tree article{margin:6px 0}
#bagan-tree details>details,#bagan-tree details>article{margin-left:24px;border-left:2px solid #b7d6c2;padding-left:12px}
#bagan-tree summary,#bagan-tree article>div{background:var(--paper);padding:12px 16px;border-radius:8px;overflow-wrap:anywhere}
#bagan-tree summary{cursor:pointer}
#bagan-tree summary:hover{background:#e0f1e5}
#bagan-tree strong{color:var(--green);font-size:13px}
#bagan-tree p{margin:3px 0;font-weight:600}
#bagan-tree ul{margin:5px 0;padding-left:20px;color:var(--muted)}
#bagan-tree>details>summary{background:var(--forest);color:white}
#bagan-tree>details>summary:hover{background:#153e2b}
#bagan-tree>details>summary p{color:white}#bagan-tree>details>summary :is(strong,ul){color:var(--sage)}
@media(max-width:760px){.bagan-filters label{width:100%}#bagan-tree details>details,#bagan-tree details>article{margin-left:4px;padding-left:4px}#bagan button{padding:9px 12px}}
#bagan [hidden]{display:none!important}
#bagan .bagan-tabs{display:inline-flex;vertical-align:middle;margin:4px 16px 4px 0;align-items:center}
#bagan .bagan-mode{gap:4px;background:var(--paper);border-radius:10px;padding:4px}
.bagan-mode span{padding:0 8px;font-weight:600}
#bagan .bagan-mode button,#bagan .bagan-tools button,#bagan-close{padding:6px 12px;min-height:36px;font-size:14px}
.bagan-tools{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:12px}
#bagan [data-tool=export]{margin-left:auto;background:var(--green);color:white}
.bagan-stage{position:relative;background:#ecf0f5;border-radius:12px;overflow:hidden}
#bagan-canvas{height:clamp(460px,70vh,820px);touch-action:none}
#bagan-canvas svg{display:block}
#bagan-detail{position:absolute;top:10px;right:10px;background:white;max-height:55%;width:min(520px,96%);padding:14px;overflow:auto;border:1px solid var(--line);border-radius:10px;box-shadow:0 4px 16px #16342320;overflow-wrap:anywhere}
#bagan #bagan-close{float:right;min-height:30px;padding:0 9px;font-size:20px;margin-left:8px}
#bagan-content table{width:100%;min-width:0;border-collapse:collapse;font-size:13px;margin-top:12px}
#bagan-content :is(td,th){padding:6px;text-align:left;border:1px solid var(--line);white-space:normal;min-width:62px}
#bagan-content :is(td,th):first-child{min-width:140px}
@media(max-width:640px){#bagan-detail{position:static;width:100%;max-height:285px}#bagan .bagan-tools button{padding:5px 9px}}
@media(min-width:901px){
 #bagan-graph{position:relative}
 #bagan .bagan-tools button[data-tool]:not([data-tool^=zoom]):not([data-tool=fit]){
   position:absolute;right:10px;z-index:2;width:100px;min-height:27px;
   padding:3px 8px;font-size:12px;border-radius:3px;background:#26a69a;border:0;color:white
 }
 #bagan .bagan-tools button[data-tool]:is(:hover,[aria-pressed=true]){filter:brightness(.8)}
 #bagan [data-tool=export]{bottom:10px}
 #bagan [data-tool=collapse]{bottom:42px}
 #bagan [data-tool=expand]{bottom:74px}
 #bagan [data-tool=swap]{bottom:106px}
 #bagan [data-tool=compact]{bottom:138px}
 #bagan [data-tool=indicators]{bottom:170px}
}
</style>
<script defer src="/assets/js/jquery.min.js"></script>
<script defer src="/assets/plugins/select2/js/select2.min.js"></script>
<script defer src="/assets/vendors/d3-orgchart/d3.v7.min.js"></script>
<script defer src="/assets/vendors/d3-orgchart/d3-org-chart@2.js"></script>
<script defer src="/assets/vendors/d3-orgchart/d3-flextree.js"></script>
<script defer src="/assets/landing/bagan-publik.js?v=6"></script>
