(() => {
 const byId = id => document.getElementById('bagan-'+id);
 const period = byId('periode'), unit = byId('unit'), tree = byId('tree');
 const status = byId('status'), toggle = byId('toggle');
 const tabs = document.querySelectorAll('#bagan [data-chart]');
 const intro = byId('info').textContent;
 let chart = 'cascading', request;
 let showIndicators = true;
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
       label: 'Indikator', indicatorLeaf: true, title, parent, unit: '', indicators: []
     }));
   });
   return result;
 }
 const graph = byId('graph'), canvas = byId('canvas'), detail = byId('detail');
 const views = document.querySelectorAll('#bagan [data-view]');
 let graphMode = false, diagram, records = [], direction = 0;
 const colors = {VS:'#e33ac1',MS:'#e33a9f',TJ:'#e33a61',SS:'#3a56e3',PR:'#1ea166',KG:'#0f9fa4',SK:'#9fa40f'};
 const escape = value => String(value ?? '').replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;');
 function resetGraph() {
   if (diagram) {
     d3.select(window).on('resize.'+diagram.getChartState().id,null);
     d3.select(canvas).selectAll('*').interrupt();
   }
   diagram = null;
   canvas.replaceChildren();
   detail.hidden = graph.hidden = true;
 }
 // D3 requires a single root. Break malformed parent cycles and group separate roots.
 function graphData(nodes) {
   const data = nodes.map((n,i) => ({...n,id:String(i),parentId:n.parent == null ? null : String(n.parent)}));
   const visited = new Set();
   for (const row of data) {
     const path = new Set();
     let curr = row;
     while (curr && !visited.has(curr.id)) {
       path.add(curr.id);
       if (path.has(curr.parentId) || !data[curr.parentId]) curr.parentId = null;
       curr = data[curr.parentId];
     }
     path.forEach(id => visited.add(id));
   }
   const groups = new Map();
   for (const row of data) {
     if (!groups.has(row.parentId)) groups.set(row.parentId,[]);
     groups.get(row.parentId).push(row);
   }
   function number(parent, prefix) {
     (groups.get(parent)||[]).forEach((n,i) => {
       n.number = prefix+(i+1);
       number(n.id,n.number+'.');
     });
   }
   number(null,'');
   const roots = groups.get(null);
   if (roots.length > 1) {
     roots.forEach(row => row.parentId = 'root');
     data.unshift({id:'root',parentId:null,title:unit.selectedOptions[0].textContent,
       label:'Cascading',number:'Pohon Kinerja',indicators:[]});
   }
   return data;
 }
 function card(n,draft) {
   const isIndicator = draft && (n.category === 'INDIKATOR' || n.indicatorLeaf);
   const label = draft ? (n.label === 'Indikator' ? 'Indikator · ' : '') + n.number : n.label+(n.category !== 'VS' && n.code ? ' - '+n.code : '');
   const unitName = n.unit && n.unit.trim().toUpperCase() !== unit.selectedOptions[0].textContent.trim().toUpperCase() ? n.unit : '';
   const caption = `<div style="color:#404040;font-size:16px;margin-top:4px">${escape(label)}</div>`;
   const title = `<div style="color:${isIndicator ? '#134e4a' : '#111672'};font-size:16px;font-weight:bold">${escape(n.title)}</div>`;
   const indicator = draft && showIndicators && n.indicators.length ?
     `<div style="height:190px;margin-top:10px;padding:5px;background:#e9fdff;border:1px solid #cdcdcd;border-radius:5px;overflow:auto;white-space:pre-line">${escape(n.indicators.join('\n'))}</div>` : '';
   return `<div style="margin-left:1px;font:14px/1.4 Arial;color:#333;overflow-wrap:anywhere">
     <div style="height:175px;box-sizing:border-box;background:${isIndicator ? '#e0f7f3' : 'white'};border:1px solid lightgray">
       <div style="background:${isIndicator ? '#0f766e' : draft ? '#5e5e5e' : colors[n.category] || '#5e5e5e'};height:10px"></div>
       <div style="padding:20px;text-align:center;max-height:162px;box-sizing:border-box;overflow:auto">
         <div>${escape(unitName)}</div>${draft ? caption+title : title+caption}
       </div>
     </div>${indicator}</div>`;
 }
 function showDetail(n) {
   const body = byId('content');
   body.replaceChildren();
   add(body,'strong',n.title);
   if (n.metrics?.length) {
     const years = [...new Set(n.metrics.flatMap(m=>Object.keys(m.targets)))].sort();
     const table = add(body,'table');
     const head = add(add(table,'thead'),'tr');
     ['Indikator','Satuan',...years.map(y=>'Target '+y)].forEach(t=>add(head,'th',t));
     const rows = add(table,'tbody');
     n.metrics.forEach(m => {
       const tr = add(rows,'tr');
       [m.title,m.unit || '–',...years.map(y=>m.targets[y] ?? '–')].forEach(t=>add(tr,'td',String(t)));
     });
   } else if (n.indicators.length) {
     n.indicators.forEach(v=>add(body,'p','Indikator: '+v));
   } else {
     add(body,'p',n.label === 'Indikator' ? 'Indikator kinerja' : 'Tidak ada indikator langsung pada simpul ini.');
   }
   detail.hidden = false;
   detail.scrollTo(0,0);
 }
 byId('close').onclick = () => detail.hidden = true;
 function draw() {
   const draft = chart === 'pohon';
   const data = graphData(records);
   const indicatorButton = graph.querySelector('[data-tool=indicators]');
   indicatorButton.hidden = !draft;
   function visibleData() {
     indicatorButton.textContent = showIndicators ? 'Indikator: On' : 'Indikator: Off';
     indicatorButton.setAttribute('aria-pressed', String(showIndicators));
     if (!draft || showIndicators) return data;
     const byId = new Map(data.map(n => [n.id, n]));
     const hidden = n => n && n.parentId != null && (n.indicatorLeaf || n.category === 'INDIKATOR');
     return data.filter(n => !hidden(n)).map(n => {
       let parent = byId.get(n.parentId);
       while (hidden(parent)) parent = byId.get(parent.parentId);
       return {...n, parentId: parent?.id ?? null};
     });
   }
   indicatorButton.onclick = () => {
     showIndicators = !showIndicators;
     detail.hidden = true;
     diagram.data(visibleData()).render().fit();
   };
   graph.hidden = false;
   direction = 0;
   graph.querySelector('[data-tool=compact]').setAttribute('aria-pressed','false');
   diagram = new d3.OrgChart().container('#bagan-canvas').data(visibleData())
     .svgHeight(canvas.clientHeight).initialZoom(draft ? 0.5 : 0.7)
     .nodeWidth(()=>300).nodeHeight(d=> draft && showIndicators && d.data.indicators.length ? 375 : 175)
     .childrenMargin(()=>40).compactMarginBetween(()=>15).compactMarginPair(()=>80)
     .layout('top').compact(false)
     .buttonContent(({node})=>`<div style="text-align:center;color:#222;border-radius:5px;padding:3px;font-size:14px;background:#eee;border:1px solid #ccc">${node.children ? '−' : '+'} ${node.data._directSubordinates}</div>`)
     .nodeContent(d=>card(d.data,draft))
     .onNodeClick(id=>{
       diagram.clearHighlighting();
       if (draft) diagram.setExpanded(id,true);
       diagram.setCentered(id).setUpToTheRootHighlighted(id).render();
       showDetail(data.find(n=>n.id===id));
     });
   diagram.render();
   if (draft && data.length <= 40) diagram.expandAll();
   diagram.fit();
 }
 graph.querySelector('.bagan-tools').onclick = event => {
   if (!diagram) return;
   const btn=event.target;
   switch(btn.dataset.tool) {
     case 'zoomIn': diagram.zoomIn(); break;
     case 'zoomOut': diagram.zoomOut(); break;
     case 'fit': diagram.svgHeight(canvas.clientHeight).render().fit(); break;
     case 'expand': diagram.expandAll().fit(); break;
     case 'collapse': diagram.collapseAll().fit(); break;
     case 'compact':
       diagram.compact(!diagram.compact()).render().fit();
       btn.setAttribute('aria-pressed',String(diagram.compact()));
       break;
     case 'swap': diagram.layout(['right','bottom','top','left'][direction++%4]).render().fit(); break;
     case 'export': diagram.exportImg({full:true}); break;
   }
 };
 function display() {
   const isGraph = graphMode && !!window.d3?.OrgChart && !!window.d3?.flextree;
   views.forEach(btn=>btn.setAttribute('aria-pressed',String((btn.dataset.view==='graph')===isGraph)));
   tree.hidden = toggle.hidden = isGraph;
   if (!records.length) return;
   if (isGraph) {
     graph.hidden = false;
     if (!diagram) draw();
     else diagram.svgHeight(canvas.clientHeight).render().fit();
   } else {
     graph.hidden = true;
     if (!tree.children.length) render(records);
   }
   status.textContent = isGraph
     ? 'Geser atau perbesar bagan. Pilih kartu untuk melihat rincian indikator.'
     : graphMode ? 'Bagan tidak dapat dimuat. Tampilan daftar tetap tersedia.' : '';
 }
 views.forEach(btn=>btn.onclick=()=>{
   graphMode = btn.dataset.view === 'graph';
   display();
 });
 async function load() {
   if (request) request.abort();
   request = new AbortController();
   records = [];
   resetGraph();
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
     records = nodes;
     display();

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
 if (window.jQuery?.fn.select2) {
   const field = jQuery(unit.parentElement);
   jQuery(unit).select2({
     width: '100%',
     dropdownParent: field,
     minimumResultsForSearch: 0,
     language: {noResults: () => 'Nama perangkat daerah tidak ditemukan.'}
   }).on('select2:open', () => {
     const search = field.find('.select2-search__field');
     search.attr({placeholder: 'Cari nama perangkat daerah…', 'aria-label': 'Cari nama perangkat daerah'});
     search.trigger('focus');
   });
 }
 load();
})();
