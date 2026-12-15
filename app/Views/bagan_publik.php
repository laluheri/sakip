<section id="bagan" class="shell section">
  <span class="kicker">PERENCANAAN KINERJA</span>
  <h2>Cascading dan Pohon Kinerja</h2>
  <div class="bagan-tabs" role="group" aria-label="Jenis bagan">
    <button type="button" data-chart="cascading" aria-pressed="true">Cascading</button>
    <button type="button" data-chart="pohon" aria-pressed="false">Pohon Kinerja</button>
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
    <label>Perangkat daerah
      <select id="bagan-unit">
        <?php foreach ($baganUnits as $unit): ?>
        <option value="<?= esc($unit->id_unit, 'attr') ?>" <?= $unit->kategori === 'pemda' ? 'selected' : '' ?>><?= esc($unit->unit) ?></option>
        <?php endforeach ?>
      </select>
    </label>
    <button id="bagan-toggle" type="button" disabled>Buka semua</button>
  </div>
  <p id="bagan-status" role="status"></p>
  <div id="bagan-tree"></div>
  <noscript>Aktifkan JavaScript untuk melihat bagan kinerja.</noscript>
</section>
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
.bagan-filters label:nth-child(2){flex:1 1 300px}
#bagan select{display:block;width:100%;margin-top:5px;font-weight:400;text-overflow:ellipsis}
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
</style>
<script>
(() => {
 const byId = id => document.getElementById('bagan-'+id);
 const period = byId('periode'), unit = byId('unit'), tree = byId('tree');
 const status = byId('status'), toggle = byId('toggle');
 const tabs = document.querySelectorAll('#bagan [data-chart]');
 const intro = byId('info').textContent;
 let chart = 'cascading', request;
 function add(parent, tag, text) {
   const el = document.createElement(tag);
   if (text) el.textContent = text;
   parent.append(el);
   return el;
 }
 function render(nodes) {
   const children = new Map();
   nodes.forEach((node, i) => {
     if (!children.has(node.parent)) children.set(node.parent, []);
     children.get(node.parent).push(i);
   });
   const seen = new Set();
   function branch(parent, i, depth) {
     if (seen.has(i)) return;
     seen.add(i);
     const n = nodes[i], sub = children.get(i);
     const box = add(parent, sub ? 'details' : 'article');
     if (sub) box.open = depth < (chart === 'pohon' ? 3 : 2);
     const head = add(box, sub ? 'summary' : 'div');
     add(head, 'strong', [n.label,n.unit].filter(Boolean).join(' — '));
     add(head, 'p', n.title || 'Tanpa uraian');
     if (n.indicators.length) {
       const list = add(head, 'ul');
       n.indicators.forEach(v => add(list, 'li', 'Indikator: '+v));
     }
     if (sub) sub.forEach(j => branch(box,j,depth+1));
   }
   (children.get(null)||[]).forEach(i => branch(tree,i,0));
   nodes.forEach((_,i) => { if (!seen.has(i)) branch(tree,i,0); });
   toggle.disabled = !tree.querySelector('details');
   updateToggle();
 }
 function updateToggle() {
   toggle.textContent = tree.querySelector('details:not([open])') ? 'Buka semua' : 'Ringkas semua';
 }
 tree.addEventListener('toggle', updateToggle, true);
 toggle.onclick = () => {
   const open = !!tree.querySelector('details:not([open])');
   tree.querySelectorAll('details').forEach(el => el.open = open);
   updateToggle();
 };
 // Without a manually authored tree, show indicators as leaves under their results.
 function indicatorTree(nodes) {
   const result = nodes.map(node => ({...node, indicators: []}));
   nodes.forEach((node, parent) => {
     node.indicators.forEach(title => result.push({
       label: 'Indikator', title, parent, unit: '', indicators: []
     }));
   });
   return result;
 }
 async function load() {
   if (request) request.abort();
   request = new AbortController();
   tree.replaceChildren();
   toggle.disabled = true;
   toggle.textContent = 'Buka semua';
   byId('info').textContent = chart === 'pohon' ? 'Pohon Kinerja perangkat daerah.' : intro;
   const name = chart === 'pohon' ? 'Pohon Kinerja' : 'Cascading';
   if (!period.value || !unit.value) { status.textContent = 'Periode atau perangkat daerah belum tersedia.'; return; }
   status.textContent = 'Memuat '+name+'…';
   try {
     const params = new URLSearchParams({bagan:chart, periode:period.value, unit:unit.value});
     const signal = request.signal;
     const read = async () => {
       const res = await fetch('?'+params,{signal});
       if (!res.ok) throw new Error();
       return res.json();
     };
     let nodes = await read();
     if (chart === 'pohon') {
       if (nodes.length) {
         byId('info').textContent = 'Rancangan Pohon Kinerja yang disusun perangkat daerah.';
       } else {
         params.set('bagan','cascading');
         nodes = indicatorTree(await read());
         byId('info').textContent = 'Rancangan belum tersedia. Pohon ini disusun otomatis dari data Cascading dan indikator perencanaan aktif.';
       }
     }
     if (!nodes.length) {
       status.textContent = 'Belum ada data '+name+' untuk periode dan perangkat daerah ini.';
       return;
     }
     render(nodes);
     status.textContent = nodes.length+' simpul'+(toggle.disabled ? '.' : '. Pilih cabang untuk membuka atau menutup rinciannya.');
   } catch (e) {
     if (e.name !== 'AbortError') {
       status.textContent = 'Bagan belum dapat dimuat. ';
       add(status,'button','Coba lagi').onclick = load;
     }
   }
 }
 tabs.forEach(btn => btn.onclick = () => {
   chart = btn.dataset.chart;
   tabs.forEach(t => t.setAttribute('aria-pressed', String(t===btn)));

   load();
 });
 period.onchange = unit.onchange = load;
 load();
})();
</script>
