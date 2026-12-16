<div id="page-head">
    <div id="page-title"><h1 class="page-header">Dokumen LHE AKIP</h1></div>
</div>
<div id="page-content">
    <section class="panel">
        <div class="panel-heading"><h2 class="panel-title">Laporan Hasil Evaluasi AKIP</h2></div>
        <div class="panel-body table-responsive">
            <?php if ($msg = session()->getFlashdata('doc_error')): ?><p class="alert alert-danger"><?= esc($msg) ?></p><?php endif; ?>
            <?php if ($msg = session()->getFlashdata('doc_ok')): ?><p class="alert alert-success"><?= esc($msg) ?></p><?php endif; ?>
            <?php $form = static function ($item = null) use ($units, $token) { ?>
            <details class="mar-btm">
                <summary class="btn btn-primary"><?= $item ? 'Ubah' : 'Unggah LHE' ?></summary>
                <form class="panel-body" method="post" enctype="multipart/form-data" action="<?= esc(base_url('sakip/inspektorat/dokumen/simpan'), 'attr') ?>">
                    <input type="hidden" name="token" value="<?= esc($token) ?>">
                    <input type="hidden" name="id" value="<?= esc($item->id_dokumen ?? '', 'attr') ?>">
                    <label>Perangkat Daerah
                        <select class="form-control" name="unit" required>
                            <option value="">Pilih perangkat daerah</option>
                            <?php foreach ($units as $opd): ?>
                                <option value="<?= esc($opd->id_unit, 'attr') ?>" <?= ($item->id_unit ?? null) === $opd->id_unit ? 'selected' : '' ?>><?= esc($opd->unit) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Tahun<input class="form-control" type="number" name="tahun" min="2000" max="<?= date('Y') ?>" value="<?= (int) ($item->tahun ?? date('Y')) ?>" required></label>
                    <label>Judul<input class="form-control" name="judul" maxlength="100" value="<?= esc($item->judul_dokumen ?? '', 'attr') ?>" required></label>
                    <label>PDF <?= $item ? '(opsional jika berkas tetap)' : '' ?><input type="file" name="berkas" accept="application/pdf" <?= $item ? '' : 'required' ?>></label>
                    <button type="submit" class="btn btn-success" name="aksi" value="simpan">Simpan</button>
                    <?php if ($item): ?>
                        <button type="submit" name="aksi" value="hapus" class="btn btn-danger" formnovalidate onclick="return confirm('Hapus dokumen LHE ini?')">Hapus</button>
                    <?php endif; ?>
                </form>
            </details>
            <?php }; $form(); ?>
            <?php if (!$documents): ?>
                <p>Belum ada dokumen LHE AKIP yang aktif.</p>
            <?php else: ?>
                <table class="table table-bordered table-striped">
                    <thead><tr><th>Perangkat Daerah</th><th>Tahun</th><th>Judul</th><th>Berkas</th><th>Kelola</th></tr></thead>
                    <tbody>
                        <?php foreach ($documents as $document): ?>
                            <tr>
                                <td><?= esc($document->unit) ?></td>
                                <td><?= esc($document->tahun) ?></td>
                                <td><?= esc($document->judul_dokumen) ?></td>
                                <td>
                                    <?php if (preg_match('~^uploads/dokumen/(?:[a-zA-Z0-9_-]+/)*[a-zA-Z0-9_.-]+$~D', $document->path_dokumen ?? '')): ?>
                                        <a href="<?= esc(base_url($document->path_dokumen), 'attr') ?>">Buka berkas</a>
                                    <?php else: ?>
                                        –
                                    <?php endif; ?>
                                </td>
                                <td><?php $form($document); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </section>
</div>
