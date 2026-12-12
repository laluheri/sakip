<div id="page-head">
    <div id="page-title"><h1 class="page-header">Dokumen LHE AKIP</h1></div>
</div>
<div id="page-content">
    <section class="panel">
        <div class="panel-heading"><h2 class="panel-title">Laporan Hasil Evaluasi AKIP</h2></div>
        <div class="panel-body table-responsive">
            <p><a class="btn btn-primary" href="<?= esc(base_url('sakip/laporan/dokumen'), 'attr') ?>">Kelola dokumen</a></p>
            <?php if (!$documents): ?>
                <p>Belum ada dokumen LHE AKIP yang aktif.</p>
            <?php else: ?>
                <table class="table table-bordered table-striped">
                    <thead><tr><th>Perangkat Daerah</th><th>Tahun</th><th>Judul</th><th>Berkas</th></tr></thead>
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
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </section>
</div>
