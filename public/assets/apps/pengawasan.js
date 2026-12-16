// Presentational only. Authorization is enforced by AksesInspektorat.
(() => {
    const root = document.querySelector('#content-container');
    const action = /(^|[\s_-])(tambah|hapus|ubah|edit|simpan|upload|unggah|ajukan|setujui|tolak|delete|add|save|remove|sinkronisasi|kembalikan|reset password|import|impor)([\s_-]|$)/i;
    function inspect(node) {
        if (node.nodeType !== 1) return;
        const selector = 'button,a,input,textarea,select,[onclick]';
        const controls = [...node.querySelectorAll(selector)];
        if (node.matches(selector)) controls.push(node);
        for (const el of controls) {
            if (el.matches('textarea,input[type=file],input[type=checkbox],input[type=radio]') ||
                el.matches('form[method="post" i] input:not([type=hidden],[type=submit],[type=button],[type=search],[name=tahun])') ||
                el.matches('.modal input:not([type=hidden]),.modal select,td input:not([type=hidden]),td select')) {
                el.disabled = true;
            }
            if (!el.matches('button,a,input[type=submit],input[type=button],[onclick]')) continue;
            const text = el.textContent.trim();
            const meta = [el.className,el.id,el.title,el.getAttribute('aria-label'),el.getAttribute('onclick'),el.value].join(' ');
            if (el.matches('a.btn-edit') && text && !action.test(text)) {
                el.removeAttribute('href');
                el.classList.remove('btn-edit');
                continue;
            }
            if (action.test(meta) || action.test(text.split(' ')[0]) ||
                el.querySelector('.fa-trash,.fa-trash-o,.fa-pencil,.demo-pli-trash,.demo-pli-pencil')) {
                el.style.setProperty('display','none','important');
                el.disabled = true;
            }
        }
    }
    inspect(root);
    new MutationObserver(records => records.forEach(r => r.addedNodes.forEach(inspect)))
        .observe(root, {childList:true,subtree:true});
})();
