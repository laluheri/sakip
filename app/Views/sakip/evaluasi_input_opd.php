<div id="page-head">
    <div id="page-title"><h1 class="page-header">Evaluasi Input OPD</h1></div>
</div>
<div id="page-content">
    <?php if ($error = session()->getFlashdata('inspektorat_error')): ?>
        <p class="alert alert-danger" role="alert"><?= esc($error) ?></p>
    <?php endif; ?>
    <?php if ($success = session()->getFlashdata('inspektorat_success')): ?>
        <p class="alert alert-success" role="status"><?= esc($success) ?></p>
    <?php endif; ?>
    <?php if (!$ready): ?>
        <p class="alert alert-warning">Penyimpanan evaluasi belum tersedia.</p>
    <?php endif; ?>
    <section class="panel">
        <div class="panel-heading"><h2 class="panel-title">Filter Data</h2></div>
        <form id="evaluation-filters" class="panel-body" method="get" action="<?= esc(base_url('sakip/inspektorat'), 'attr') ?>">
            <div class="row">
                <div class="form-group col-sm-6">
                    <label for="filter-unit">Perangkat Daerah</label>
                    <select class="form-control" name="unit" id="filter-unit">
                        <option value="">Semua Perangkat Daerah</option>
                        <?php foreach ($units as $unit): ?>
                            <option value="<?= esc($unit->id_unit, 'attr') ?>"<?= $unitId === (string) $unit->id_unit ? ' selected' : '' ?>><?= esc($unit->unit) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-sm-6">
                    <label for="filter-status">Status Evaluasi</label>
                    <select class="form-control" name="status" id="filter-status"<?= $ready ? '' : ' disabled' ?>>
                        <option value="">Semua Status</option>
                        <?php foreach (['belum' => 'Belum dievaluasi'] + $statuses as $value => $label): ?>
                            <option value="<?= esc($value, 'attr') ?>"<?= $status === $value ? ' selected' : '' ?>><?= esc($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </form>
    </section>
    <section class="panel">
        <div class="panel-heading"><h2 class="panel-title">Program OPD</h2></div>
        <div class="panel-body table-responsive">
            <table class="table table-bordered table-striped" id="input-opd">
                <thead>
                    <tr><th>OPD</th><th>Jenis</th><th>Uraian</th><th>Status Evaluasi</th><th>Evaluasi Terakhir</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?= esc($row->opd) ?></td>
                            <td><?= esc($row->jenis) ?></td>
                            <td><?= esc(trim(strip_tags($row->uraian ?? ''))) ?></td>
                            <td><?= esc($statuses[$row->status ?? ''] ?? 'Belum dievaluasi') ?></td>
                            <td><?= esc($row->evaluasi_terakhir ?? '–') ?></td>
                            <td>
                                <?php if ($ready): ?>
                                    <details>
                                        <summary class="btn btn-primary btn-sm">Evaluasi</summary>
                                        <form method="post" action="<?= esc(base_url('sakip/inspektorat/simpan'), 'attr') ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id_detail_renstra" value="<?= esc($row->id_detail_renstra, 'attr') ?>">
                                            <label>Status
                                                <select class="form-control" name="status" required>
                                                    <option value="">Pilih status</option>
                                                    <?php foreach ($statuses as $value => $label): ?>
                                                        <option value="<?= esc($value, 'attr') ?>"<?= ($row->status ?? '') === $value ? ' selected' : '' ?>><?= esc($label) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </label>
                                            <label>Catatan
                                                <textarea class="form-control" name="catatan" maxlength="2000"><?= esc($row->catatan ?? '') ?></textarea>
                                            </label>
                                            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                                        </form>
                                    </details>
                                <?php else: ?>
                                    –
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filters = document.getElementById('evaluation-filters');
    filters.addEventListener('change', function (event) {
        if (event.target.matches('select')) {
            filters.requestSubmit();
        }
    });

    $('#input-opd').DataTable({
        order: [],
        columnDefs: [{targets: -1, orderable: false, searchable: false}],
        language: {
            emptyTable: 'Belum ada data program OPD.',
            zeroRecords: 'Tidak ada data yang cocok.',
            search: 'Cari',
            lengthMenu: 'Tampilkan _MENU_ baris',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ baris',
            infoEmpty: 'Menampilkan 0 baris',
            infoFiltered: '(dari _MAX_ baris)',
            paginate: {previous: 'Sebelumnya', next: 'Berikutnya'}
        }
    });
});
</script>
