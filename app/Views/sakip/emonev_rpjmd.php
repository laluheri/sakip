<?php
$quarters = [1 => 'I · Januari–Maret', 2 => 'II · April–Juni', 3 => 'III · Juli–September', 4 => 'IV · Oktober–Desember'];
$kinds = ['TJ' => 'Tujuan RPJMD', 'SS' => 'Sasaran RPJMD', 'PR' => 'Program OPD'];
$annual = $quarter === 4;
$number = static function ($value, $digits = 2) {
    return $value === null ? '–' : number_format((float) $value, $digits, ',', '.');
};
$rate = static function ($actual, $target, $inverse = false) {
    if ($actual === null || $target === null || ($inverse ? (float) $actual === 0.0 : (float) $target === 0.0)) {
        return null;
    }
    return $inverse ? 100 * $target / $actual : 100 * $actual / $target;
};
$percent = static function ($value) use ($number) {
    return $value === null ? '–' : $number($value) . '%';
};
?>
<div id="page-head">
    <div id="page-title"><h1 class="page-header">E-Monev RPJMD</h1></div>
</div>
<div id="page-content">
<?php if (!$period): ?>
    <p class="alert alert-info">Belum ada periode RPJMD yang tersedia.</p>
<?php else: ?>
    <section class="panel">
        <div class="panel-heading"><h2 class="panel-title">Periode Pelaporan</h2></div>
        <form id="emonev-filters" class="panel-body" method="get" action="<?= esc(base_url('sakip/emonev-rpjmd'), 'attr') ?>">
            <div class="row">
                <div class="form-group col-sm-4">
                    <label for="emonev-period">Periode RPJMD</label>
                    <select class="form-control" id="emonev-period" name="periode">
                        <?php foreach ($periods as $option): ?>
                            <option value="<?= esc($option->id_renstra, 'attr') ?>" data-start="<?= (int) $option->periode_mulai ?>" data-end="<?= (int) $option->periode_selesai ?>"<?= $option->id_renstra === $period->id_renstra ? ' selected' : '' ?>>
                                <?= (int) $option->periode_mulai ?>–<?= (int) $option->periode_selesai ?><?= (int) $option->is_aktif === 1 ? ' (aktif)' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-sm-4">
                    <label for="emonev-year">Tahun</label>
                    <select class="form-control" id="emonev-year" name="tahun">
                        <?php foreach ($years as $option): ?>
                            <option value="<?= $option ?>"<?= $option === $year ? ' selected' : '' ?>><?= $option ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-sm-4">
                    <label for="emonev-quarter">Triwulan</label>
                    <select class="form-control" id="emonev-quarter" name="triwulan">
                        <?php foreach ($quarters as $value => $label): ?>
                            <option value="<?= $value ?>"<?= $value === $quarter ? ' selected' : '' ?>><?= esc($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </form>
    </section>
    <section class="panel">
        <div class="panel-heading"><h2 class="panel-title">Capaian Kinerja dan Realisasi Anggaran <?= $year ?></h2></div>
        <div class="panel-body">
            <p>Tanda (–) menunjukkan nilai belum tersedia atau persentase belum dapat dihitung.</p>
            <?php if (!$rows): ?>
                <p>Belum ada matriks RPJMD untuk periode yang dipilih.</p>
            <?php else: ?>
                <div class="table-responsive" tabindex="0" aria-label="Tabel E-Monev RPJMD">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th scope="col" rowspan="2">Matriks RPJMD</th>
                                <th scope="col" rowspan="2">Indikator</th>
                                <th scope="colgroup" colspan="3">Kinerja Triwulan <?= $quarter ?></th>
                                <th scope="colgroup" colspan="3">Anggaran Triwulan <?= $quarter ?></th>
                                <?php if ($annual): ?>
                                    <th scope="colgroup" colspan="4">Evaluasi Kinerja Tahunan</th>
                                    <th scope="colgroup" colspan="3">Realisasi Anggaran Tahunan</th>
                                <?php endif; ?>
                            </tr>
                            <tr>
                                <th scope="col">Target</th><th scope="col">Realisasi</th><th scope="col">Capaian</th>
                                <th scope="col">Pagu (Rp)</th><th scope="col">Realisasi (Rp)</th><th scope="col">Serapan</th>
                                <?php if ($annual): ?>
                                    <th scope="col">Target</th><th scope="col">Realisasi</th><th scope="col">Capaian</th><th scope="col">Hasil Evaluasi</th>
                                    <th scope="col">Pagu (Rp)</th><th scope="col">Realisasi (Rp)</th><th scope="col">Serapan</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <?php foreach ($rows as $row): ?>
                            <?php $span = max(1, count($row['indicators'])); ?>
                            <tbody>
                            <?php foreach ($row['indicators'] ?: [null] as $index => $indicator): ?>
                                <?php
                                $target = $indicator->quarter['target'] ?? null;
                                $actual = $indicator->quarter['actual'] ?? null;
                                $lowerIsBetter = (int) ($indicator->is_min ?? 0) === 1;
                                $annualTarget = $indicator->annual['target'] ?? null;
                                $annualActual = $indicator->annual['actual'] ?? null;
                                ?>
                                <tr>
                                    <?php if ($index === 0): ?>
                                        <th scope="rowgroup" rowspan="<?= $span ?>">
                                            <small><?= esc($kinds[$row['detail']->kategori]) ?> · <?= esc($row['detail']->unit) ?></small><br>
                                            <?= esc(trim(strip_tags($row['detail']->uraian ?? ''))) ?>
                                        </th>
                                    <?php endif; ?>
                                    <td>
                                        <?= esc(trim(strip_tags($indicator->uraian ?? '–'))) ?>
                                        <?php if (!empty($indicator->satuan)): ?><br><small><?= esc($indicator->satuan) ?></small><?php endif; ?>
                                    </td>
                                    <td><?= $number($target) ?></td><td><?= $number($actual) ?></td><td><?= $percent($rate($actual, $target, $lowerIsBetter)) ?></td>
                                    <?php if ($index === 0): ?>
                                        <?php $budget = $row['budget']['quarter'] ?? []; ?>
                                        <td rowspan="<?= $span ?>"><?= $number($budget['target'] ?? null, 0) ?></td>
                                        <td rowspan="<?= $span ?>"><?= $number($budget['actual'] ?? null, 0) ?></td>
                                        <td rowspan="<?= $span ?>"><?= $percent($rate($budget['actual'] ?? null, $budget['target'] ?? null)) ?></td>
                                    <?php endif; ?>
                                    <?php if ($annual): ?>
                                        <td><?= $number($annualTarget) ?></td><td><?= $number($annualActual) ?></td>
                                        <td><?= $percent($rate($annualActual, $annualTarget, $lowerIsBetter)) ?></td>
                                        <td>
                                            <?php if ($annualTarget !== null && $annualActual !== null): ?>
                                                <?= ($lowerIsBetter ? $annualActual <= $annualTarget : $annualActual >= $annualTarget) ? 'Tercapai' : 'Belum tercapai' ?>
                                            <?php else: ?>
                                                –
                                            <?php endif; ?>
                                            <?php if (!empty($indicator->annual['note'])): ?><br><small><?= esc(trim(strip_tags($indicator->annual['note']))) ?></small><?php endif; ?>
                                        </td>
                                        <?php if ($index === 0): ?>
                                            <?php $budget = $row['budget']['annual'] ?? []; ?>
                                            <td rowspan="<?= $span ?>"><?= $number($budget['target'] ?? null, 0) ?></td>
                                            <td rowspan="<?= $span ?>"><?= $number($budget['actual'] ?? null, 0) ?></td>
                                            <td rowspan="<?= $span ?>"><?= $percent($rate($budget['actual'] ?? null, $budget['target'] ?? null)) ?></td>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>
</div>
<?php if ($period): ?>
<script>
const emonevFilters = document.getElementById('emonev-filters');
const emonevPeriod = document.getElementById('emonev-period');
emonevPeriod.addEventListener('change', function () {
    const year = document.getElementById('emonev-year');
    const {start, end} = this.selectedOptions[0].dataset;
    const currentYear = <?= (int) date('Y') ?>;
    const selected = Number(year.value);
    const next = selected >= Number(start) && selected <= Number(end)
        ? selected : Math.max(Number(start), Math.min(currentYear, Number(end)));
    year.options.length = 0;
    for (let value = Number(end); value >= Number(start); value--) {
        year.add(new Option(value, value, false, value === next));
    }
});
emonevFilters.addEventListener('change', function (event) {
    if (event.target.matches('select')) {
        emonevFilters.requestSubmit();
    }
});
</script>
<?php endif; ?>
