<?php
[$label, , $parentLabel] = $types[$tag];
$path = '/module/master/nomenklatur';
$link = static function ($params = []) use ($path,$tag,$q,$page) {
    return esc($path.'?'.http_build_query($params + compact('tag','q','page')), 'attr');
};
?>
<div id="page-head">
    <div id="page-title"><h1 class="page-header">Tambahan Klasifikasi</h1></div>
    <ol class="breadcrumb"><li>Master</li><li class="active">Tambahan Klasifikasi</li></ol>
</div>
<div id="page-content">
<section class="panel">
<div class="panel-body">
    <ul class="nav nav-tabs">
    <?php foreach ($types as $key => $type): ?>
        <li class="<?= $tag === $key ? 'active' : '' ?>"><a href="<?= $path ?>?tag=<?= $key ?>"><?= $type[0] ?></a></li>
    <?php endforeach ?>
    </ul>
    <br>
    <?php if ($notice): ?>
        <div class="alert alert-<?= esc($notice[0]) ?>" role="status"><?= esc($notice[1]) ?></div>
    <?php endif ?>
    <?php if ($form): ?>
        <form method="post" action="/module/master/simpan_nomenklatur" class="well">
            <h3 class="mar-top"><?= $edit ? 'Ubah' : 'Tambah' ?> <?= $label ?></h3>
            <?php foreach (['tag'=>$tag,'token'=>$token,'code'=>$edit->kode_unsur ?? '','page'=>$page,'q'=>$q] as $key=>$value): ?>
                <input type="hidden" name="<?= $key ?>" value="<?= esc((string)$value,'attr') ?>">
            <?php endforeach ?>
            <?php if ($edit): ?>
                <p>Kode <strong><?= esc($edit->kode_unsur) ?></strong> &middot; Induk <?= esc($edit->id_parent) ?></p>
            <?php else: ?>
                <div class="form-group">
                    <label for="nom-parent"><?= $parentLabel ?> induk</label>
                    <select id="nom-parent" name="parent" class="form-control" required>
                        <option value="">Pilih <?= $parentLabel ?></option>
                        <?php foreach ($parents as $p): ?>
                            <option value="<?= esc($p->kode_unsur,'attr') ?>"
                                    data-last="<?= esc($p->suggestions['last'],'attr') ?>"
                                    data-next="<?= esc($p->suggestions['next'],'attr') ?>"
                                    data-used="<?= esc(implode(',',$p->usedCodes),'attr') ?>"
                                    <?= ($old['parent'] ?? '') === $p->kode_unsur ? 'selected' : '' ?>><?= esc($p->kode_unsur.' - '.$p->unsur) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <p class="help-block" id="nom-hint" aria-live="polite">Pilih induk untuk mengisi kode otomatis.</p>
                <div id="nom-rows">
                <?php foreach (($old['rows'] ?? [[]]) as $index => $entry): ?>
                    <fieldset class="row nom-row" style="border-bottom:1px solid #ddd;margin-bottom:12px">
                        <div class="col-sm-4 form-group">
                            <label>Kode unsur <span class="nom-number"><?= $index+1 ?></span></label>
                            <input class="form-control" required maxlength="36" data-field="kode_unsur"
                                   name="rows[<?= $index ?>][kode_unsur]" value="<?= esc($entry['kode_unsur'] ?? '', 'attr') ?>">
                            <button type="button" class="btn btn-link btn-xs" data-action="next">Nomor berikutnya</button>
                            <button type="button" class="btn btn-link btn-xs" data-action="gap">Nomor kosong</button>
                        </div>
                        <div class="col-sm-4 form-group">
                            <label>Nama <?= $label ?></label>
                            <textarea required class="form-control" rows="2" data-field="name" name="rows[<?= $index ?>][name]"><?= esc($entry['name'] ?? '') ?></textarea>
                        </div>
                        <div class="col-sm-2 form-group">
                            <label>Status</label>
                            <select class="form-control" data-field="active" name="rows[<?= $index ?>][active]">
                                <option value="1">Aktif</option>
                                <option value="0" <?= ($entry['active'] ?? '1')==='0'?'selected':'' ?>>Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-sm-2 form-group">
                            <button type="button" class="btn btn-danger btn-sm mar-top" data-action="remove">Hapus</button>
                        </div>
                    </fieldset>
                <?php endforeach ?>
                </div>
                <input type="hidden" name="row_count" id="nom-count" value="<?= count($old['rows'] ?? [[]]) ?>">
                <button type="button" id="nom-add" class="btn btn-primary">+ Tambah Baris</button>
                <button class="btn btn-success" type="submit">Simpan Semua</button>
                <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const parent = document.getElementById('nom-parent');
                    const container = document.getElementById('nom-rows');
                    const add = document.getElementById('nom-add');
                    const hint = document.getElementById('nom-hint');
                    const rows = () => Array.from(container.children);
                    const code = row => row.querySelector('[data-field=kode_unsur]');
                    const activity = <?= $tag === 'KG' ? 'true' : 'false' ?>;
                    let used, prefix, width, last, previous;
                    function candidate(row, gap) {
                        if (!parent.value) return '';
                        const taken = new Set(used);
                        for (const other of rows()) {
                            const value = code(other).value;
                            if (other !== row && value.startsWith(prefix)) taken.add(Number(value.slice(prefix.length)));
                        }
                        let n = gap ? 1 : last + 1;
                        while (taken.has(n)) n++;
                        if (n > (activity ? 99 : 99999) || (gap && n >= last)) return '';
                        return prefix + String(n).padStart(width,'0');
                    }
                    function refresh() {
                        const all = rows();
                        document.getElementById('nom-count').value = all.length;
                        const seen = new Set();
                        all.forEach((row,i) => {
                            row.querySelector('.nom-number').textContent = i+1;
                            row.querySelectorAll('[data-field]').forEach(field => {
                                field.name = 'rows['+i+']['+field.dataset.field+']';
                                field.id = 'nom-'+field.dataset.field+'-'+i;
                                field.parentElement.querySelector('label').htmlFor = field.id;
                            });
                            row.querySelector('[data-action=remove]').disabled = all.length === 1;
                            const input = code(row);
                            input.setCustomValidity(seen.has(input.value) ? 'Kode sudah dipakai pada baris lain.' : '');
                            seen.add(input.value);
                            for (const action of ['gap','next']) {
                                const button = row.querySelector('[data-action='+action+']');
                                const value = candidate(row,action==='gap');
                                button.disabled = !value;
                                button.title = value;
                            }
                        });
                    }
                    function changeParent(initial) {
                        if (!initial && previous === parent.value) return;
                        previous = parent.value;
                        const data = parent.selectedOptions[0]?.dataset || {};
                        const sample = data.next || data.last || '';
                        prefix = sample.slice(0,sample.lastIndexOf('.')+1);
                        width = sample.length-prefix.length;
                        last = Number((data.last || '').slice(prefix.length));
                        used = new Set((data.used || '').split(',').filter(v => v.startsWith(prefix)).map(v => Number(v.slice(prefix.length))));
                        hint.textContent = !parent.value ? 'Pilih induk untuk mengisi kode otomatis.' :
                            (data.last ? 'Kode terakhir '+data.last+'. ' : 'Belum ada kode. ') + 'Kode dapat diubah sebelum disimpan.';
                        add.disabled = !parent.value;
                        if (!initial) rows().forEach(row => code(row).value = '');
                        rows().forEach(row => {
                            if (!code(row).value) code(row).value = candidate(row,false) || candidate(row,true);
                        });
                        refresh();
                    }
                    add.onclick = () => {
                        const row = container.firstElementChild.cloneNode(true);
                        row.querySelector('textarea').value = '';
                        row.querySelector('select').value = '1';
                        code(row).value = candidate(row,false) || candidate(row,true);
                        container.append(row);
                        refresh();
                        row.querySelector('textarea').focus();
                    };
                    container.addEventListener('click', e => {
                        const action = e.target.dataset.action;
                        if (!action) return;
                        const row = e.target.closest('.nom-row');
                        if (action === 'remove') row.remove();
                        else code(row).value = candidate(row,action==='gap');
                        refresh();
                    });
                    container.addEventListener('input', e => {
                        if (e.target.dataset.field === 'kode_unsur') refresh();
                    });
                    changeParent(true);
                    if (window.jQuery && jQuery.fn.select2) jQuery(parent).select2({width:'100%'}).on('change',()=>changeParent(false));
                    else parent.addEventListener('change',()=>changeParent(false));
                });
                </script>
            <?php endif ?>
            <?php if ($edit): ?>
            <div class="form-group">
                <label for="nom-name">Nama <?= $label ?></label>
                <textarea class="form-control" id="nom-name" name="name" rows="2" required><?= esc($old['name'] ?? $edit->unsur ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label for="nom-active">Status</label>
                <select id="nom-active" class="form-control" name="active">
                    <option value="1">Aktif</option>
                    <option value="0" <?= (int)($old['active'] ?? $edit->is_aktif ?? 1) === 0 ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
            <button class="btn btn-success" type="submit">Simpan</button>
            <?php endif ?>
            <a class="btn btn-default" href="<?= $link() ?>">Batal</a>
        </form>
    <?php endif ?>
    <form class="form-inline" method="get" action="<?= $path ?>">
        <input type="hidden" name="tag" value="<?= $tag ?>">
        <input class="form-control" name="q" type="search" aria-label="Cari kode atau nama" placeholder="Cari kode atau nama" value="<?= esc($q,'attr') ?>">
        <button class="btn btn-primary">Cari</button>
        <?php if ($q !== ''): ?><a class="btn btn-default" href="<?= $path ?>?tag=<?= $tag ?>">Reset</a><?php endif ?>
        <?php if ($admin && !$form): ?><a class="btn btn-success pull-right" href="<?= $link(['form'=>'']) ?>">+ Tambah <?= $label ?></a><?php endif ?>
    </form>
    <p class="mar-top"><?= number_format($total,0,',','.') ?> data &middot; Halaman <?= $page ?> dari <?= $pages ?></p>
    <div class="table-responsive">
    <table class="table table-striped table-bordered">
        <thead><tr><th>Kode</th><th>Nama <?= $label ?></th><th><?= $parentLabel ?> induk</th><th>Status</th><?php if ($admin): ?><th>Aksi</th><?php endif ?></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td class="text-nowrap"><?= esc($row->kode_unsur) ?></td>
                <td><?= esc((string)$row->unsur) ?></td>
                <td><?= esc($row->id_parent.' - '.$row->induk) ?></td>
                <td><span class="label label-<?= $row->is_aktif?'success':'default' ?>"><?= $row->is_aktif?'Aktif':'Nonaktif' ?></span></td>
                <?php if ($admin): ?><td><a class="btn btn-sm btn-primary" href="<?= $link(['form'=>$row->kode_unsur]) ?>">Ubah</a></td><?php endif ?>
            </tr>
        <?php endforeach ?>
        <?php if (!$rows): ?><tr><td colspan="<?= $admin?5:4 ?>">Tidak ada data yang sesuai.</td></tr><?php endif ?>
        </tbody>
    </table>
    </div>
    <?php if ($page>1): ?><a class="btn btn-default" href="<?= $link(['page'=>$page-1]) ?>">Sebelumnya</a><?php endif ?>
    <?php if ($page<$pages): ?><a class="btn btn-default" href="<?= $link(['page'=>$page+1]) ?>">Berikutnya</a><?php endif ?>
</div>
</section>
</div>
