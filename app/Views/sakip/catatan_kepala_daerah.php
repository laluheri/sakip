<?php
$months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$url = base_url('kepala-daerah/catatan');
?>
<div id="page-head">
    <div id="page-title"><h1 class="page-header">Catatan Realisasi Kepala Daerah</h1></div>
</div>
<div id="page-content">
    <?php if ($message = session()->getFlashdata('catatan_success')): ?>
        <p class="alert alert-success" role="status"><?= esc($message) ?></p>
    <?php endif; ?>
    <?php if ($message = session()->getFlashdata('catatan_error')): ?>
        <p class="alert alert-danger" role="alert"><?= esc($message) ?></p>
    <?php endif; ?>
    <section class="panel">
        <div class="panel-heading"><h2 class="panel-title">Realisasi Bulanan</h2></div>
        <form class="panel-body" method="get" action="<?= esc($url, 'attr') ?>">
            <div class="row">
                <div class="form-group col-sm-6">
                    <label for="catatan-unit">Perangkat Daerah</label>
                    <select class="form-control" id="catatan-unit" name="unit" required>
                        <option value="">Pilih perangkat daerah</option>
                        <?php foreach ($units as $option): ?>
                            <option value="<?= esc($option->id_unit, 'attr') ?>"<?= $unit === $option->id_unit ? ' selected' : '' ?>><?= esc($option->unit) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-sm-3">
                    <label for="catatan-tahun">Tahun</label>
                    <input class="form-control" id="catatan-tahun" type="number" name="tahun" min="2000" max="9999" value="<?= $year ?>" required>
                </div>
                <div class="form-group col-sm-3">
                    <label for="catatan-bulan">Bulan</label>
                    <select class="form-control" id="catatan-bulan" name="bulan">
                        <?php foreach ($months as $value => $label): ?>
                            <option value="<?= $value ?>"<?= $value === $month ? ' selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <button class="btn btn-primary" type="submit">Lihat Realisasi</button>
        </form>
    </section>
    <?php if ($unit && !$rows): ?>
        <p class="alert alert-info">Belum ada realisasi yang tersimpan untuk perangkat daerah, tahun, dan bulan ini.</p>
    <?php elseif ($rows): ?>
        <section class="panel">
            <div class="panel-heading"><h2 class="panel-title">Realisasi <?= esc($months[$month]) ?> <?= $year ?></h2></div>
            <div class="panel-body table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">Indikator</th><th scope="col">Realisasi</th><th scope="col">Faktor</th>
                            <th scope="col">Catatan Kepala Daerah</th><th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row): ?>
                            <?php $indicator = trim(strip_tags($row->uraian ?? '')); ?>
                            <tr>
                                <th scope="row">
                                    <?= esc($indicator) ?><br>
                                    <small>Renstra <?= (int) $row->periode_mulai ?>–<?= (int) $row->periode_selesai ?></small>
                                </th>
                                <td><?= esc($row->realisasi_bulan ?? '–') ?> <?= esc($row->satuan ?? '') ?></td>
                                <td>
                                    <?php if ($row->penghambat_bulan): ?><div><strong>Penghambat</strong><br><?= nl2br(esc($row->penghambat_bulan)) ?></div><?php endif; ?>
                                    <?php if ($row->pendorong_bulan): ?><div><strong>Pendorong</strong><br><?= nl2br(esc($row->pendorong_bulan)) ?></div><?php endif; ?>
                                    <?php if (!$row->penghambat_bulan && !$row->pendorong_bulan): ?>–<?php endif; ?>
                                </td>
                                <td><?= nl2br(esc(($row->catatan_bulan ?? '') !== '' ? $row->catatan_bulan : '–')) ?></td>
                                <td>
                                    <button type="button" class="btn btn-default btn-sm" data-toggle="modal" data-target="#catatan-editor"
                                        aria-label="<?= esc('Edit catatan untuk ' . $indicator, 'attr') ?>" title="Edit catatan"
                                        data-indicator="<?= esc($indicator, 'attr') ?>"
                                        data-indicator-id="<?= esc($row->id_detail_renstra, 'attr') ?>"
                                        data-performance-id="<?= esc($row->id_kinerja_renstra, 'attr') ?>"
                                        data-note="<?= esc($row->catatan_bulan ?? '', 'attr') ?>">
                                        <i class="fa fa-pencil" aria-hidden="true"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
        <div class="modal fade" id="catatan-editor" tabindex="-1" role="dialog" aria-labelledby="catatan-editor-title">
            <div class="modal-dialog" role="document">
                <form class="modal-content" method="post" action="<?= esc($url . '/simpan', 'attr') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="unit" value="<?= esc($unit, 'attr') ?>">
                    <input type="hidden" name="tahun" value="<?= $year ?>">
                    <input type="hidden" name="bulan" value="<?= $month ?>">
                    <input type="hidden" name="indikator">
                    <input type="hidden" name="kinerja">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                        <h2 class="modal-title" id="catatan-editor-title">Edit Catatan</h2>
                    </div>
                    <div class="modal-body">
                        <p id="catatan-editor-indikator"></p>
                        <div class="form-group">
                            <label for="catatan-editor-isi">Catatan Kepala Daerah</label>
                            <textarea class="form-control" id="catatan-editor-isi" name="catatan" rows="4" maxlength="2000"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Catatan</button>
                    </div>
                </form>
            </div>
        </div>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            $('#catatan-editor').on('show.bs.modal', function (event) {
                const row = event.relatedTarget.dataset;
                const form = this.querySelector('form');
                form.elements.indikator.value = row.indicatorId;
                form.elements.kinerja.value = row.performanceId;
                form.elements.catatan.value = row.note;
                document.getElementById('catatan-editor-indikator').textContent = row.indicator;
            }).on('shown.bs.modal', function () {
                document.getElementById('catatan-editor-isi').focus();
            });
        });
        </script>
    <?php endif; ?>
</div>
