<?php
use App\Models\ValidasiRenstraOpdModel as Planning;

$url = base_url('validasi-realisasi');
$months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$status = $validation->status ?? 'draf';
$hasFigures = !empty($figures['kinerja']) || !empty($figures['anggaran']);
$canSubmit = !\App\Filters\AksesInspektorat::active() && !$reviewer && $hasFigures && ($changed || in_array($status, ['draf', 'dikembalikan'], true));
$canReview = $reviewer && !$changed && $status === 'diajukan';
?>
<div id="page-head">
    <div id="page-title"><h1 class="page-header">Validasi Realisasi</h1></div>
</div>
<div id="page-content">
    <?php include __DIR__ . '/pilih_unit_pengawasan.php'; ?>
    <?php if ($message = session()->getFlashdata('realisasi_error')): ?>
        <p class="alert alert-danger" role="alert"><?= esc($message) ?></p>
    <?php endif; ?>
    <?php if ($message = session()->getFlashdata('realisasi_success')): ?>
        <p class="alert alert-success" role="status"><?= esc($message) ?></p>
    <?php endif; ?>
    <?php if (!$unit || !$period): ?>
        <p class="alert alert-info">Belum ada periode Renstra yang tersedia untuk OPD akun Anda.</p>
    <?php else: ?>
        <section class="panel">
            <div class="panel-heading"><h2 class="panel-title"><?= esc($unit->keterangan) ?></h2></div>
            <div class="panel-body">
                <form method="get" action="<?= esc($url, 'attr') ?>" id="filter-validasi-realisasi">
                    <?php if ($auditUnits): ?><input type="hidden" name="unit" value="<?= esc($unit->id_unit, 'attr') ?>"><?php endif; ?>
                    <div class="row">
                        <div class="form-group col-sm-4">
                            <label for="validasi-realisasi-periode">Periode Renstra</label>
                            <select class="form-control" name="periode" id="validasi-realisasi-periode">
                                <?php foreach ($periods as $option): ?>
                                    <option value="<?= esc($option->id_renstra, 'attr') ?>"<?= $period->id_renstra === $option->id_renstra ? ' selected' : '' ?>>
                                        <?= (int) $option->periode_mulai ?>–<?= (int) $option->periode_selesai ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group col-sm-4">
                            <label for="validasi-realisasi-tahun">Tahun</label>
                            <select class="form-control" name="tahun" id="validasi-realisasi-tahun">
                                <?php for ($value = (int) $period->periode_mulai; $value <= (int) $period->periode_selesai; $value++): ?>
                                    <option value="<?= $value ?>"<?= $value === $year ? ' selected' : '' ?>><?= $value ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="form-group col-sm-4">
                            <label for="validasi-realisasi-bulan">Bulan</label>
                            <select class="form-control" name="bulan" id="validasi-realisasi-bulan">
                                <?php foreach ($months as $value => $label): ?>
                                    <option value="<?= $value ?>"<?= $value === $month ? ' selected' : '' ?>><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <noscript><button class="btn btn-default" type="submit">Terapkan filter</button></noscript>
                </form>
                <p><strong>Status</strong> · <?= $changed ? 'Data berubah, perlu diajukan ulang' : esc(Planning::STATUSES[$status]) ?></p>
                <?php if (!empty($validation->catatan)): ?>
                    <p><strong>Catatan Pimpinan OPD</strong><br><?= nl2br(esc($validation->catatan)) ?></p>
                <?php endif; ?>
                <?php if ($canSubmit): ?>
                    <form method="post" action="<?= esc($url . '/ajukan', 'attr') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="periode" value="<?= esc($period->id_renstra, 'attr') ?>">
                        <input type="hidden" name="tahun" value="<?= $year ?>">
                        <input type="hidden" name="bulan" value="<?= $month ?>">
                        <button type="submit" class="btn btn-primary"><?= $validation ? 'Ajukan Ulang' : 'Ajukan Validasi' ?></button>
                    </form>
                <?php endif; ?>
            </div>
        </section>
        <?php foreach (['kinerja' => 'Realisasi Kinerja', 'anggaran' => 'Realisasi Anggaran'] as $key => $title): ?>
            <section class="panel">
                <div class="panel-heading"><h2 class="panel-title"><?= $title ?> · <?= $months[$month] ?> <?= $year ?></h2></div>
                <div class="panel-body table-responsive">
                    <?php if (!$figures[$key]): ?>
                        <p>Belum ada data untuk bulan ini.</p>
                    <?php else: ?>
                        <table class="table table-striped table-bordered">
                            <thead><tr><th scope="col"><?= $key === 'kinerja' ? 'Indikator' : 'Uraian' ?></th><th scope="col">Realisasi</th></tr></thead>
                            <tbody>
                                <?php foreach ($figures[$key] as $row): ?>
                                    <tr>
                                        <th scope="row"><?= esc(trim(strip_tags($row['uraian'] ?? ''))) ?></th>
                                        <td><?= $key === 'anggaran'
                                            ? 'Rp ' . number_format((float) $row['realisasi_bulan'], 0, ',', '.')
                                            : esc($row['realisasi_bulan'] . ' ' . ($row['satuan'] ?? '')) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
        <?php if ($canReview): ?>
            <section class="panel">
                <div class="panel-heading"><h2 class="panel-title">Keputusan Pimpinan OPD</h2></div>
                <form class="panel-body" method="post" action="<?= esc($url . '/putuskan', 'attr') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="periode" value="<?= esc($period->id_renstra, 'attr') ?>">
                    <input type="hidden" name="tahun" value="<?= $year ?>">
                    <input type="hidden" name="bulan" value="<?= $month ?>">
                    <input type="hidden" name="revisi" value="<?= (int) $validation->revisi ?>">
                    <div class="form-group">
                        <label for="aksi-validasi-realisasi">Aksi</label>
                        <?php $action = old('keputusan', '', false); ?>
                        <select id="aksi-validasi-realisasi" class="form-control" name="keputusan" required>
                            <option value="">Pilih aksi</option>
                            <option value="disetujui"<?= $action === 'disetujui' ? ' selected' : '' ?>>Setujui</option>
                            <option value="dikembalikan"<?= $action === 'dikembalikan' ? ' selected' : '' ?>>Kembalikan untuk Perbaikan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="catatan-validasi-realisasi">Catatan Pimpinan OPD</label>
                        <?php $note = old('catatan', '', false); ?>
                        <textarea class="form-control" id="catatan-validasi-realisasi" name="catatan" rows="3" maxlength="2000"
                            aria-describedby="catatan-validasi-bantuan"><?= is_string($note) ? esc($note) : '' ?></textarea>
                        <p class="help-block" id="catatan-validasi-bantuan">Catatan wajib saat mengembalikan realisasi.</p>
                    </div>
                    <button class="btn btn-primary" type="submit">Simpan Keputusan</button>
                </form>
            </section>
        <?php endif; ?>
        <script>
        const realizationFilters = document.getElementById('filter-validasi-realisasi');
        realizationFilters.addEventListener('change', function () { this.requestSubmit(); });
        const realizationAction = document.getElementById('aksi-validasi-realisasi');
        if (realizationAction) {
            const note = document.getElementById('catatan-validasi-realisasi');
            const updateNote = () => { note.required = realizationAction.value === 'dikembalikan'; };
            realizationAction.addEventListener('change', updateNote);
            updateNote();
        }
        </script>
    <?php endif; ?>
</div>
