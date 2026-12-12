$(function () {
    $('.select2').each(function () {
        if (!$(this).data('select2')) $(this).select2();
    });
    const form = $('#formFilter'), container = $('#doc_container'), button = $('#lkjip-generate');
    let activeUrl = null;
    function syncYears() {
        const opt = $('#lkjip_renstra option:selected'), year = $('#tahun'), old = Number(year.val());
        const start = Number(opt.data('start')), end = Number(opt.data('end')), current = new Date().getFullYear();
        if (!start || !end || start > end) return;
        const selected = old >= start && old <= end ? old : (current >= start && current <= end ? current : start);
        year.empty();
        for (let y = start; y <= end; y++) year.append(new Option(y, y, false, y === selected));
    }
    $('#lkjip_renstra').off('change.lkjip').on('change.lkjip', syncYears);
    syncYears();
    function createViewer(blob, filename) {
        if (activeUrl) URL.revokeObjectURL(activeUrl);
        activeUrl = URL.createObjectURL(blob);
        const viewer = $('<section/>', {class:'lkjip-viewer','aria-label':'Pratinjau dokumen Word'}).appendTo(container);
        const toolbar = $('<div/>', {class:'lkjip-viewer-toolbar'}).appendTo(viewer);
        const fileInfo = $('<div/>', {class:'lkjip-file-info'}).appendTo(toolbar);
        $('<span/>', {class:'lkjip-word-icon',text:'W','aria-hidden':'true'}).appendTo(fileInfo);
        const fileText = $('<div/>').appendTo(fileInfo);
        $('<strong/>', {class:'lkjip-viewer-filename',text:filename}).appendTo(fileText);
        $('<small/>', {text:'Dokumen Word · Mode baca'}).appendTo(fileText);
        const actions = $('<div/>', {class:'lkjip-viewer-actions'}).appendTo(toolbar);
        $('<a/>', {class:'btn btn-default btn-sm',href:activeUrl,download:filename,text:'Unduh Word'}).appendTo(actions);
        const expand = $('<button/>', {type:'button',class:'btn btn-default btn-sm',text:'Layar penuh',title:'Tampilkan dokumen dalam layar penuh'}).appendTo(actions);
        expand.on('click', async function(){
            try {
                if (document.fullscreenElement) await document.exitFullscreen();
                else if (viewer[0].requestFullscreen) await viewer[0].requestFullscreen();
                else viewer.toggleClass('lkjip-expanded');
            } catch(e) { viewer.toggleClass('lkjip-expanded'); }
            expand.text(document.fullscreenElement || viewer.hasClass('lkjip-expanded') ? 'Tutup layar penuh' : 'Layar penuh');
        });
        const preview = $('<div/>', {class:'lkjip-preview','aria-label':'Halaman dokumen Word',tabindex:0}).appendTo(viewer);
        const bottom = $('<div/>', {class:'lkjip-viewer-footer'}).appendTo(viewer);
        const previous = $('<button/>', {type:'button',class:'btn btn-default btn-xs',text:'‹',title:'Halaman sebelumnya',disabled:true}).appendTo(bottom);
        const pageLabel = $('<span/>', {class:'lkjip-page-label',text:'Memuat halaman...'}).appendTo(bottom);
        const next = $('<button/>', {type:'button',class:'btn btn-default btn-xs',text:'›',title:'Halaman berikutnya',disabled:true}).appendTo(bottom);
        $('<span/>',{class:'lkjip-footer-spacer'}).appendTo(bottom);
        const zoomOut = $('<button/>',{type:'button',class:'btn btn-default btn-xs',text:'−',title:'Perkecil'}).appendTo(bottom);
        const zoomLabel = $('<span/>',{text:'100%',class:'lkjip-zoom-label'}).appendTo(bottom);
        const zoomIn = $('<button/>',{type:'button',class:'btn btn-default btn-xs',text:'+',title:'Perbesar'}).appendTo(bottom);
        const fit = $('<button/>',{type:'button',class:'btn btn-default btn-xs',text:'Sesuaikan',title:'Sesuaikan lebar halaman'}).appendTo(bottom);
        let pages = [], page = 0, zoom = 1;
        function setZoom(value){ zoom=Math.max(.3,Math.min(2,value)); preview.find('.lkjip-docx-wrapper').css('zoom',zoom); zoomLabel.text(Math.round(zoom*100)+'%'); }
        function fitWidth(){ if(pages.length) setZoom(Math.min(1,Math.max(.3,(preview[0].clientWidth-42)/pages[0].offsetWidth))); }
        function updatePage(){pageLabel.text(pages.length?'Halaman '+(page+1)+' dari '+pages.length:'Pratinjau dokumen');previous.prop('disabled',page<=0);next.prop('disabled',page>=pages.length-1);}
        function goPage(index){if(!pages.length)return;page=Math.max(0,Math.min(pages.length-1,index));pages[page].scrollIntoView({block:'start',behavior:'smooth'});updatePage();}
        previous.on('click',()=>goPage(page-1));next.on('click',()=>goPage(page+1));
        zoomOut.on('click',()=>setZoom(zoom-.1));zoomIn.on('click',()=>setZoom(zoom+.1));fit.on('click',fitWidth);
        preview.on('scroll',function(){if(!pages.length)return;const top=preview[0].getBoundingClientRect().top;let closest=0;pages.forEach((p,i)=>{if(p.getBoundingClientRect().top<=top+100)closest=i;});page=closest;updatePage();});
        return {preview, finish:function(){pages=preview.find('section.lkjip-docx').toArray();updatePage();fitWidth();}, viewer};
    }
    form.off('submit.lkjip').on('submit.lkjip',async function(e){
        e.preventDefault();
        if(form.data('lkjipBusy'))return;
        form.data('lkjipBusy',true).attr('aria-busy','true');
        if(activeUrl){URL.revokeObjectURL(activeUrl);activeUrl=null;}
        container.empty();button.prop('disabled',true).text('Generating...');
        $('#lkjip-loading').prop('hidden',false);
        $('#lkjip-loading-label').text('Sedang generate laporan...');
        const started=Date.now();
        const tick=()=>{const seconds=Math.floor((Date.now()-started)/1000);$('#lkjip-elapsed').text('('+Math.floor(seconds/60)+'m '+seconds%60+'d)');};
        tick();const timer=setInterval(tick,1000);
        const status=$('<div/>',{class:'alert alert-info',role:'status',text:'Sedang membuat laporan LKjIP...'}).appendTo(container);
        let report;
        try{
            const data=new FormData(form[0]);data.append('preview','inline');
            const res=await fetch('/sakip/laporan/lkjip_generate',{method:'POST',body:data,credentials:'same-origin',cache:'no-store',headers:{'X-Requested-With':'XMLHttpRequest'}});
            const type=res.headers.get('Content-Type')||'';
            if(!res.ok || !type.includes('wordprocessingml.document')){
                let msg='Generate gagal. Periksa sesi login dan data laporan.';
                if(type.includes('json')){const json=await res.json();msg=json.message||msg;}
                throw new Error(msg);
            }
            const blob=await res.blob();
            if(!blob.size)throw new Error('Dokumen Word kosong.');
            const filename=(res.headers.get('Content-Disposition')||'').match(/filename="([^"]+)"/)?.[1]||'LKjIP.docx';
            status.remove();
            if(res.headers.get('X-LKJIP-No-Data')==='1') $('<div/>',{class:'alert alert-warning',text:'Data tujuan/sasaran dan indikator tahun terpilih belum tersedia. Periksa isi laporan.'}).appendTo(container);
            report=createViewer(blob,filename);
            button.text('Memuat preview...');
            $('#lkjip-loading-label').text('Sedang memuat pratinjau Word...');
            if(!window.docx || !window.JSZip)throw new Error('Komponen pratinjau belum dimuat.');
            await window.docx.renderAsync(blob,report.preview[0],null,{className:'lkjip-docx',inWrapper:true,breakPages:true,ignoreLastRenderedPageBreak:false,renderAltChunks:false});
            report.finish();
            if($.toast)$.toast({text:'Generate Berhasil',icon:'success'});
        }catch(error){
            if(report)report.preview.text('Pratinjau gagal dimuat. Dokumen dapat dibuka melalui tombol Unduh Word.');
            else status.attr('class','alert alert-danger').text(error.message||'Generate gagal.');
        }finally{
            clearInterval(timer);$('#lkjip-loading').prop('hidden',true);button.prop('disabled',false).text('Generate');form.data('lkjipBusy',false).removeAttr('aria-busy');
        }
    });
    window.addEventListener('pagehide',()=>{if(activeUrl)URL.revokeObjectURL(activeUrl);});
});
