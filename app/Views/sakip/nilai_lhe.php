<div id="page-head">
    <div id="page-title"><h1 class="page-header">Nilai LHE</h1></div>
</div>
<div id="page-content">
    <section class="panel">
        <div class="panel-body">
            <form class="form-inline" method="get">
                <label for="lhe-year">Tahun evaluasi</label>
                <select class="form-control" name="tahun" id="lhe-year">
                    <?php for ($y = (int) date('Y'); $y >= 2000; $y--): ?>
                        <option <?= $y === $year ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
                <button class="btn btn-primary">Tampilkan</button>
            </form>
            <h3>Rekap NILAI LHE Perangkat Daerah</h3>
            <?php if (!$ready): ?><div class="alert alert-warning">Penyimpanan nilai belum tersedia. Jalankan migrasi Nilai LHE.</div><?php endif; ?>
            <?php if ($message = session()->getFlashdata('lhe_success')): ?><div class="alert alert-success"><?= esc($message) ?></div><?php endif; ?>
            <?php if ($message = session()->getFlashdata('lhe_error')): ?><div class="alert alert-danger"><?= esc($message) ?></div><?php endif; ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead><tr><th>Perangkat Daerah</th><th>Nilai</th></tr></thead>
                    <tbody>
                    <?php foreach ($units as $opd): ?>
                        <?php $result = $scores[$opd->id_unit] ?? null; ?>
                        <tr>
                            <th scope="row"><?= esc($opd->unit) ?></th>
                            <td>
                                <?php $saved = $nilai[$opd->id_unit] ?? null; ?>
                                <strong><?= $saved ? number_format($saved->nilai, 2, ',', '.') : 'Belum diisi' ?></strong>
                                <?php if (!$saved && isset($result['total'])): ?>
                                    <small class="text-muted">Referensi LKE <?= number_format($result['total'], 2, ',', '.') ?></small>
                                <?php endif; ?>
                                <?php if ($ready): ?>
                                    <details>
                                        <summary class="btn btn-sm btn-primary"><?= $saved ? 'Ubah Nilai' : 'Isi Nilai' ?></summary>
                                        <form class="form-inline" method="post" action="/sakip/inspektorat/nilai-lhe/simpan">
                                            <input type="hidden" name="lhe_csrf" value="<?= esc($lheToken) ?>">
                                            <input type="hidden" name="tahun" value="<?= $year ?>">
                                            <input type="hidden" name="unit" value="<?= esc($opd->id_unit, 'attr') ?>">
                                            <input type="hidden" name="versi" value="<?= (int) ($saved->versi ?? 0) ?>">
                                            <input class="form-control" name="nilai" required inputmode="decimal" size="8"
                                                aria-label="Nilai <?= esc($opd->unit, 'attr') ?>" placeholder="85,50"
                                                pattern="([0-9]{1,2}([.,][0-9]{1,2})?|100([.,]0{1,2})?)"
                                                title="Nilai 0 sampai 100, maksimal dua angka desimal"
                                                value="<?= $saved ? number_format($saved->nilai, 2, ',', '.') : '' ?>">
                                            <button class="btn btn-success" type="submit">Simpan</button>
                                        </form>
                                    </details>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
