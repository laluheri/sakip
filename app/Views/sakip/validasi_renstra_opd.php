<?php
use App\Models\ValidasiRenstraOpdModel as Validation;

$url = base_url('validasi-renstra');
$status = $validation->status ?? 'draf';
$locked = in_array($status, Validation::LOCKED, true);
$statusIcon = ['draf' => 'fa-file-o', 'diajukan' => 'fa-clock-o', 'dikembalikan' => 'fa-reply', 'disetujui' => 'fa-check-circle'][$status];
$ready = $readiness['rkt'] && $readiness['pagu'];
?>
<div id="page-head">
    <div id="page-title"><h1 class="page-header">Validasi Perencanaan</h1></div>
</div>
<div id="page-content">
    <?php include __DIR__ . '/pilih_unit_pengawasan.php'; ?>
    <?php if ($message = session()->getFlashdata('validasi_error')): ?>
        <p class="alert alert-danger" role="alert"><?= esc($message) ?></p>
    <?php endif; ?>
    <?php if ($message = session()->getFlashdata('validasi_success')): ?>
        <p class="alert alert-success" role="status"><?= esc($message) ?></p>
    <?php endif; ?>
    <?php if (!$unit): ?>
        <p class="alert alert-warning">Akun Anda perlu ditetapkan pada satu perangkat daerah aktif.</p>
    <?php elseif (!$period): ?>
        <p class="alert alert-info">Isi Renstra <?= esc($unit->keterangan) ?> terlebih dahulu untuk memulai perencanaan tahunan.</p>
    <?php else: ?>
        <section class="renstra-summary" aria-labelledby="renstra-summary-title">
            <header class="renstra-summary-header">
                <h2 id="renstra-summary-title"><?= esc($unit->keterangan) ?></h2>
                <span class="renstra-status renstra-status--<?= esc($status, 'attr') ?>">
                    <i class="fa <?= esc($statusIcon, 'attr') ?>" aria-hidden="true"></i>
                    <?= esc(Validation::STATUSES[$status]) ?>
                </span>
            </header>
            <div class="renstra-summary-body">
                <form method="get" action="<?= esc($url, 'attr') ?>" class="renstra-filters" id="validasi-periode">
                    <?php if ($auditUnits): ?><input type="hidden" name="unit" value="<?= esc($unit->id_unit, 'attr') ?>"><?php endif; ?>
                    <div>
                    <label for="pilihan-periode">Periode Renstra</label>
                    <select class="form-control" name="periode" id="pilihan-periode">
                        <?php foreach ($periods as $option): ?>
                            <option value="<?= esc($option->id_renstra, 'attr') ?>"<?= $option->id_renstra === $period->id_renstra ? ' selected' : '' ?>>
                                <?= (int) $option->periode_mulai ?>–<?= (int) $option->periode_selesai ?><?= (int) $option->is_aktif === 1 ? ' (aktif)' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    </div>
                    <div>
                    <label for="pilihan-tahun">Tahun</label>
                    <select class="form-control" name="tahun" id="pilihan-tahun">
                        <?php for ($optionYear = (int) $period->periode_mulai; $optionYear <= (int) $period->periode_selesai; $optionYear++): ?>
                            <option value="<?= $optionYear ?>"<?= $optionYear === $year ? ' selected' : '' ?>><?= $optionYear ?></option>
                        <?php endfor; ?>
                    </select>
                    </div>
                </form>
                <?php if ($locked || !empty($validation->diajukan) || !empty($validation->diputuskan)): ?>
                    <div class="renstra-review-info">
                        <?php if ($locked): ?>
                            <p class="renstra-lock"><i class="fa fa-lock" aria-hidden="true"></i> Rencana Tahunan dan Pagu Anggaran <?= $year ?> dikunci.</p>
                        <?php endif; ?>
                        <?php if (!empty($validation->diajukan) || !empty($validation->diputuskan)): ?>
                            <dl class="renstra-review-dates">
                                <?php if (!empty($validation->diajukan)): ?>
                                    <div><dt>Diajukan</dt><dd><?= esc($validation->diajukan) ?></dd></div>
                                <?php endif; ?>
                                <?php if (!empty($validation->diputuskan)): ?>
                                    <div><dt>Diputuskan</dt><dd><?= esc($validation->diputuskan) ?></dd></div>
                                <?php endif; ?>
                            </dl>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($validation->catatan)): ?>
                    <div class="renstra-review-note">
                        <h3>Catatan pimpinan</h3>
                        <p><?= nl2br(esc($validation->catatan)) ?></p>
                    </div>
                <?php endif; ?>
                <?php if ($reviewer && $status === 'disetujui'): ?>
                    <?php $reason = old('catatan', '', false); ?>
                    <details class="renstra-reopen"<?= is_string($reason) && $reason !== '' ? ' open' : '' ?>>
                        <summary class="btn btn-default"><i class="fa fa-unlock" aria-hidden="true"></i> Buka untuk Revisi</summary>
                        <form method="post" action="<?= esc($url . '/putuskan', 'attr') ?>" class="mar-top">
                            <?= csrf_field() ?>
                            <input type="hidden" name="periode" value="<?= esc($period->id_renstra, 'attr') ?>">
                            <input type="hidden" name="tahun" value="<?= $year ?>">
                            <input type="hidden" name="revisi" value="<?= (int) $validation->revisi ?>">
                            <input type="hidden" name="keputusan" value="buka_revisi">
                            <div class="form-group">
                                <label for="alasan-revisi">Alasan revisi</label>
                                <textarea class="form-control" id="alasan-revisi" name="catatan" rows="3" maxlength="2000" required><?= is_string($reason) ? esc($reason) : '' ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Konfirmasi Buka Revisi</button>
                        </form>
                    </details>
                <?php endif; ?>
                <?php if (!\App\Filters\AksesInspektorat::active() && !$reviewer && !$locked): ?>
                    <?php if (!$ready): ?>
                        <p class="renstra-review-note">Lengkapi Rencana Tahunan dan Pagu Anggaran untuk <?= $year ?> sebelum mengajukan validasi.</p>
                    <?php endif; ?>
                    <form class="renstra-summary-actions" method="post" action="<?= esc($url . '/ajukan', 'attr') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="periode" value="<?= esc($period->id_renstra, 'attr') ?>">
                        <input type="hidden" name="tahun" value="<?= $year ?>">
                        <?php if ($ready): ?>
                            <button type="submit" class="btn btn-primary"><?= $status === 'dikembalikan' ? 'Ajukan Ulang' : 'Ajukan Validasi' ?></button>
                        <?php endif; ?>
                        <a class="btn btn-default" href="<?= esc(base_url('sakip/rencana/rkt/' . $period->id_renstra), 'attr') ?>">Rencana Tahunan</a>
                        <a class="btn btn-default" href="<?= esc(base_url('sakip/rencana/anggaran/' . $period->id_renstra), 'attr') ?>">Pagu Anggaran</a>
                    </form>
                <?php endif; ?>
            </div>
        </section>
        <section class="panel">
            <div class="panel-heading"><h2 class="panel-title">Rencana Tahunan dan Pagu Anggaran <?= $year ?></h2></div>
            <div class="panel-body table-responsive">
                <?php if (!$matrix): ?>
                    <p>Belum ada target Rencana Tahunan atau Pagu Anggaran untuk tahun ini.</p>
                <?php else: ?>
                <table class="table table-striped table-bordered">
                    <thead><tr><th scope="col">Kode</th><th scope="col">Jenis</th><th scope="col">Uraian</th><th scope="col">Target Rencana Tahunan</th><th scope="col">Pagu Anggaran</th></tr></thead>
                    <tbody>
                        <?php foreach ($matrix as $row): ?>
                            <tr>
                                <td><?= esc(trim(($row->kode_urut ?? '') . '.' . ($row->urut ?? ''), '.')) ?></td>
                                <td><?= esc($row->jenis ?? '–') ?></td>
                                <th scope="row"><?= esc(trim(strip_tags($row->uraian ?? ''))) ?></th>
                                <td>
                                    <?= $row->target === null ? '–' : number_format((float) $row->target, 2, ',', '.') . ' ' . esc($row->satuan ?? '') ?>
                                    <?php if ($row->quarterTarget || $row->monthlyTarget): ?>
                                        <details>
                                            <summary>Rincian target</summary>
                                            <?php foreach ($row->quarterTarget as $quarter => $target): ?>
                                                <div>Triwulan <?= $quarter ?> · <?= number_format((float) $target, 2, ',', '.') ?></div>
                                            <?php endforeach; ?>
                                            <?php foreach ($row->monthlyTarget as $month => $target): ?>
                                                <div>Bulan <?= $month ?> · <?= number_format((float) $target, 2, ',', '.') ?></div>
                                            <?php endforeach; ?>
                                        </details>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= $row->budget === null ? '–' : 'Rp ' . number_format((float) $row->budget, 0, ',', '.') ?>
                                    <?php if ($row->monthlyBudget): ?>
                                        <details>
                                            <summary>Rincian pagu bulanan</summary>
                                            <?php foreach ($row->monthlyBudget as $month => $budget): ?>
                                                <div>Bulan <?= $month ?> · Rp <?= number_format((float) $budget, 0, ',', '.') ?></div>
                                            <?php endforeach; ?>
                                        </details>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </section>
        <?php if ($reviewer && $status === 'diajukan'): ?>
            <section class="panel">
                <div class="panel-heading"><h2 class="panel-title">Keputusan Pimpinan OPD</h2></div>
                <form class="panel-body" id="form-keputusan-renstra" method="post" action="<?= esc($url . '/putuskan', 'attr') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="periode" value="<?= esc($period->id_renstra, 'attr') ?>">
                    <input type="hidden" name="tahun" value="<?= $year ?>">
                    <input type="hidden" name="revisi" value="<?= (int) $validation->revisi ?>">
                    <div class="form-group">
                        <label for="validasi-aksi">Aksi</label>
                        <?php $previousDecision = old('keputusan', '', false); ?>
                        <select id="validasi-aksi" class="form-control" name="keputusan" required>
                            <option value="">Pilih aksi</option>
                            <option value="disetujui"<?= $previousDecision === 'disetujui' ? ' selected' : '' ?>>Setujui dan Kunci</option>
                            <option value="dikembalikan"<?= $previousDecision === 'dikembalikan' ? ' selected' : '' ?>>Kembalikan untuk Perbaikan</option>
                        </select>
                    </div>
                    <div class="form-group" id="validasi-catatan-group">
                        <label for="validasi-catatan">Catatan pimpinan</label>
                        <?php $previousNote = old('catatan', '', false); ?>
                        <textarea id="validasi-catatan" class="form-control" rows="3" name="catatan" maxlength="2000"
                            aria-describedby="validasi-catatan-info"><?= is_string($previousNote) ? esc($previousNote) : '' ?></textarea>
                        <p id="validasi-catatan-info" class="help-block">Catatan wajib saat perencanaan dikembalikan.</p>
                    </div>
                    <button class="btn btn-primary" type="submit">Simpan Keputusan</button>
                </form>
            </section>
        <?php endif; ?>
        <script>
        const reviewFilters = document.getElementById('validasi-periode');
        reviewFilters.addEventListener('change', function () { reviewFilters.requestSubmit(); });
        const reviewAction = document.getElementById('validasi-aksi');
        if (reviewAction) {
            const noteGroup = document.getElementById('validasi-catatan-group');
            const note = document.getElementById('validasi-catatan');
            const save = document.querySelector('#form-keputusan-renstra button[type="submit"]');
            function updateReviewAction() {
                noteGroup.hidden = !reviewAction.value;
                note.required = reviewAction.value === 'dikembalikan';
                save.disabled = !reviewAction.value;
            }
            reviewAction.addEventListener('change', updateReviewAction);
            updateReviewAction();
        }
        </script>
    <?php endif; ?>
</div>
