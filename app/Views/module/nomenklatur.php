<?php
[$label, , $parentLabel] = $types[$tag];
$path = '/module/master/nomenklatur';
$link = static function ($params = []) use ($path,$tag,$q,$page) {
    return esc($path.'?'.http_build_query($params + compact('tag','q','page')), 'attr');
};
?>
<div id="page-head">
    <div id="page-title"><h1 class="page-header">Master Nomenklatur</h1></div>
    <ol class="breadcrumb"><li>Master</li><li class="active">Nomenklatur</li></ol>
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
                                    data-gap="<?= esc($p->suggestions['gap'],'attr') ?>"
                                    <?= ($old['parent'] ?? '') === $p->kode_unsur ? 'selected' : '' ?>><?= esc($p->kode_unsur.' - '.$p->unsur) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="nom-code">Kode unsur lengkap</label>
                    <input class="form-control" type="text" required id="nom-code" name="kode_unsur" maxlength="36"
                           value="<?= esc($old['kode_unsur'] ?? '', 'attr') ?>" aria-describedby="nom-example">
                    <small class="help-block" id="nom-example" aria-live="polite">Pilih induk untuk mendapatkan kode otomatis.</small>
                    <div id="nom-choices">
                        <button type="button" class="btn btn-sm btn-default" data-kind="next" hidden>Nomor berikutnya</button>
                        <button type="button" class="btn btn-sm btn-default" data-kind="gap" hidden>Nomor kosong</button>
                    </div>
                </div>
                <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const select = document.getElementById('nom-parent');
                    const input = document.getElementById('nom-code');
                    const hint = document.getElementById('nom-example');
                    const buttons = document.querySelectorAll('#nom-choices button');
                    function suggest(keepInput) {
                        const codes = select.selectedOptions[0]?.dataset || {};
                        const suggested = codes.next || codes.gap || '';
                        if (!keepInput) input.value = suggested;
                        hint.textContent = !select.value ? 'Pilih induk untuk mendapatkan kode otomatis.'
                            : (codes.last ? 'Kode terakhir ' + codes.last + '. ' : 'Belum ada kode. ') +
                              (suggested ? 'Kode dapat diubah sebelum disimpan.' : 'Tidak ada nomor tersedia dalam kelompok ini.');
                        buttons.forEach(button => {
                            const kind = button.dataset.kind;
                            button.hidden = !codes[kind];
                            button.textContent = (kind === 'next' ? 'Nomor berikutnya ' : 'Nomor kosong ') + (codes[kind] || '');
                            button.onclick = () => { input.value = codes[kind]; input.focus(); };
                        });
                    }
                    suggest(input.value !== '');
                    if (window.jQuery && jQuery.fn.select2) jQuery(select).select2({width:'100%'}).on('change', () => suggest(false));
                    else select.addEventListener('change', () => suggest(false));
                });
                </script>
            <?php endif ?>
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
