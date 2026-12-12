<?php
use App\Models\LkeAkipModel;

$home = base_url('sakip/inspektorat/lke');
$version = $sheet['versi'] ?? 0;
$session = session();
$fromInvalidForm = $unit && old('unit', null, false) === $unit->id_unit
    && old('tahun', null, false) === (string) $year
    && old('versi', null, false) === (string) $version;
$ratings = $fromInvalidForm ? old('ratings', [], false) : ($sheet['lembar']['ratings'] ?? []);
$recommendations = $fromInvalidForm ? old('recommendations', [], false) : ($sheet['lembar']['recommendations'] ?? []);
$recommendations = is_array($recommendations) ? array_slice(array_values($recommendations), 0, LkeAkipModel::MAX_RECOMMENDATIONS) : [];
$field = static function ($row, string $key): string {
    $value = $row[$key] ?? '';
    return is_string($value) ? $value : '';
};
$number = static function ($value): string {
    return number_format((float) $value, 2, ',', '.');
};
$evidenceLinks = static function (string $evidence): array {
    return array_filter(array_map('trim', preg_split('/\R/u', $evidence)), static function ($line) {
        return filter_var($line, FILTER_VALIDATE_URL) && in_array(strtolower(parse_url($line, PHP_URL_SCHEME)), ['https', 'http'], true);
    });
};
$recommendationFields = static function ($index, $row) use ($field, $evidenceLinks) {
    $name = 'recommendations[' . $index . ']';
    ?>
    <fieldset class="well lke-recommendation">
        <legend>Rekomendasi</legend>
        <div class="form-group">
            <label class="block">Uraian rekomendasi
                <textarea class="form-control" name="<?= $name ?>[action]" rows="2" maxlength="2000"><?= esc($field($row, 'action')) ?></textarea>
            </label>
        </div>
        <div class="row">
            <div class="form-group col-sm-4">
                <label class="block">Penanggung jawab
                    <input class="form-control" name="<?= $name ?>[owner]" maxlength="160" value="<?= esc($field($row, 'owner'), 'attr') ?>">
                </label>
            </div>
            <div class="form-group col-sm-4">
                <label class="block">Tenggat
                    <input class="form-control" type="date" name="<?= $name ?>[due]" value="<?= esc($field($row, 'due'), 'attr') ?>">
                </label>
            </div>
            <div class="form-group col-sm-4">
                <label class="block">Status tindak lanjut
                    <select class="form-control" name="<?= $name ?>[status]">
                        <?php foreach (LkeAkipModel::STATUSES as $key => $label): ?>
                            <option value="<?= $key ?>"<?= $field($row, 'status') === $key ? ' selected' : '' ?>><?= esc($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
        </div>
        <div class="row">
            <div class="form-group col-sm-6">
                <label class="block">Hasil tindak lanjut
                    <textarea class="form-control" name="<?= $name ?>[progress]" rows="2" maxlength="2000"><?= esc($field($row, 'progress')) ?></textarea>
                </label>
            </div>
            <div class="form-group col-sm-6">
                <label class="block">Bukti tindak lanjut
                    <textarea class="form-control" name="<?= $name ?>[evidence]" rows="2" maxlength="4000" placeholder="Nama dokumen atau tautan, satu per baris"><?= esc($field($row, 'evidence')) ?></textarea>
                </label>
                <?php foreach ($evidenceLinks($field($row, 'evidence')) as $href): ?>
                    <a class="btn btn-link" href="<?= esc($href, 'attr') ?>" target="_blank" rel="noopener noreferrer">Buka bukti</a>
                <?php endforeach; ?>
            </div>
        </div>
        <button type="button" class="btn btn-default btn-sm" data-remove-recommendation>Hapus rekomendasi</button>
    </fieldset>
    <?php
};
?>
<div id="page-head">
    <div id="page-title"><h1 class="page-header">Lembar Kerja Evaluasi AKIP</h1></div>
</div>
<div id="page-content">
    <?php if ($error = $session->getFlashdata('lke_error')): ?>
        <p class="alert alert-danger" role="alert"><?= esc($error) ?></p>
    <?php endif; ?>
    <?php if ($success = $session->getFlashdata('lke_success')): ?>
        <p class="alert alert-success" role="status"><?= esc($success) ?></p>
    <?php endif; ?>
    <section class="panel">
        <div class="panel-heading"><h2 class="panel-title">OPD dan Tahun Evaluasi</h2></div>
        <form class="panel-body" id="lke-filter" method="get" action="<?= esc($home, 'attr') ?>">
            <div class="row">
                <div class="form-group col-sm-8">
                    <label for="lke-unit">Perangkat Daerah</label>
                    <select class="form-control" id="lke-unit" name="unit" required>
                        <option value="">Pilih OPD</option>
                        <?php foreach ($units as $option): ?>
                            <option value="<?= esc($option->id_unit, 'attr') ?>"<?= $unit && $option->id_unit === $unit->id_unit ? ' selected' : '' ?>><?= esc($option->unit) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-sm-4">
                    <label for="lke-year">Tahun</label>
                    <select class="form-control" id="lke-year" name="tahun">
                        <?php for ($option = (int) date('Y'); $option >= 2000; $option--): ?>
                            <option value="<?= $option ?>"<?= $option === $year ? ' selected' : '' ?>><?= $option ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
        </form>
    </section>
    <?php if (!$ready): ?>
        <p class="alert alert-warning">Penyimpanan LKE belum tersedia.</p>
    <?php elseif ($unit): ?>
        <section class="panel">
            <div class="panel-heading"><h2 class="panel-title">Ringkasan Nilai Tersimpan</h2></div>
            <div class="panel-body table-responsive">
                <table class="table table-bordered">
                    <thead><tr><th>Komponen</th><th>Bobot</th><th>Nilai</th></tr></thead>
                    <tbody>
                        <?php foreach (LkeAkipModel::COMPONENTS as $id => [$label, $weights]): ?>
                            <tr><th scope="row"><?= esc($label) ?></th><td><?= $number(array_sum($weights)) ?></td><td><?= $sheet ? $number($scores['components'][$id]) : '–' ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr><th scope="row">Total</th><td>100,00</td><td><?= $scores['total'] === null ? 'Belum lengkap' : $number($scores['total']) ?></td></tr>
                        <tr><th scope="row" colspan="2">Predikat</th><td><?= esc($scores['predicate'] ?? '–') ?></td></tr>
                    </tfoot>
                </table>
                <?php if ($scores['total'] === 0.0): ?>
                    <p>Rentang predikat akhir dimulai dari nilai di atas 0.</p>
                <?php endif; ?>
                <?php if ($sheet): ?><p>Terakhir disimpan <?= esc($sheet['diperbarui']) ?></p><?php endif; ?>
            </div>
        </section>
        <form id="lke-sheet" method="post" action="<?= esc($home . '/simpan', 'attr') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="unit" value="<?= esc($unit->id_unit, 'attr') ?>">
            <input type="hidden" name="tahun" value="<?= $year ?>">
            <input type="hidden" name="versi" value="<?= (int) $version ?>">
            <p>Isi nilai, catatan penilaian, dan bukti dukung tiap subkomponen. Nilai akhir dihitung setelah seluruh subkomponen dinilai.</p>
            <p><a href="https://jdih.maritim.go.id/cfind/source/files/permenpanrb/permen-panrb-no.-88-tahun-2021.pdf#page=35" target="_blank" rel="noopener noreferrer">Pedoman penilaian PermenPANRB 88 Tahun 2021</a></p>
            <?php foreach (LkeAkipModel::COMPONENTS as $id => [$label, $weights, $criteria]): ?>
                <section class="panel">
                    <div class="panel-heading"><h2 class="panel-title"><?= esc($label) ?> · <?= $number(array_sum($weights)) ?> poin</h2></div>
                    <div class="panel-body">
                        <?php foreach ($weights as $index => $weight): ?>
                            <?php $rating = $ratings[$id][$index] ?? []; $name = 'ratings[' . $id . '][' . $index . ']'; ?>
                            <fieldset class="well">
                                <legend><?= esc(LkeAkipModel::QUALITIES[$index]) ?> · <?= $number($weight) ?> poin</legend>
                                <p><?= esc($criteria[$index]) ?></p>
                                <div class="row">
                                    <div class="form-group col-sm-2">
                                        <label class="block">Nilai
                                            <select class="form-control" name="<?= $name ?>[grade]">
                                                <option value="">Belum dinilai</option>
                                                <?php foreach (LkeAkipModel::GRADES as $grade => $percent): ?>
                                                    <option value="<?= $grade ?>"<?= $field($rating, 'grade') === $grade ? ' selected' : '' ?>><?= $grade ?> (<?= $percent ?>%)</option>
                                                <?php endforeach; ?>
                                            </select>
                                        </label>
                                    </div>
                                    <div class="form-group col-sm-5">
                                        <label class="block">Catatan penilaian
                                            <textarea class="form-control" name="<?= $name ?>[note]" rows="2" maxlength="2000"><?= esc($field($rating, 'note')) ?></textarea>
                                        </label>
                                    </div>
                                    <div class="form-group col-sm-5">
                                        <label class="block">Bukti dukung
                                            <textarea class="form-control" name="<?= $name ?>[evidence]" rows="2" maxlength="4000" placeholder="Nama dokumen atau tautan, satu per baris"><?= esc($field($rating, 'evidence')) ?></textarea>
                                        </label>
                                        <?php foreach ($evidenceLinks($field($rating, 'evidence')) as $href): ?>
                                            <a class="btn btn-link" href="<?= esc($href, 'attr') ?>" target="_blank" rel="noopener noreferrer">Buka bukti</a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </fieldset>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
            <section class="panel">
                <div class="panel-heading"><h2 class="panel-title">Tindak Lanjut Rekomendasi</h2></div>
                <div class="panel-body">
                    <?php if (!empty($previous['lembar']['recommendations'])): ?>
                        <details class="mar-btm">
                            <summary>Rekomendasi tahun <?= $year - 1 ?></summary>
                            <ul>
                                <?php foreach ($previous['lembar']['recommendations'] as $row): ?>
                                    <li><?= esc($row['action']) ?> · <?= esc(LkeAkipModel::STATUSES[$row['status']]) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <a href="<?= esc($home . '?' . http_build_query(['unit' => $unit->id_unit, 'tahun' => $year - 1]), 'attr') ?>">Buka LKE tahun sebelumnya</a>
                        </details>
                    <?php endif; ?>
                    <div id="lke-recommendations">
                        <?php foreach ($recommendations as $index => $row): ?>
                            <?php $recommendationFields($index, $row); ?>
                        <?php endforeach; ?>
                    </div>
                    <template id="lke-recommendation-template"><?php $recommendationFields('__INDEX__', []); ?></template>
                    <button type="button" id="lke-add-recommendation" class="btn btn-default">Tambah rekomendasi</button>
                    <button type="submit" class="btn btn-primary">Simpan LKE</button>
                </div>
            </section>
        </form>
    <?php else: ?>
        <p class="alert alert-info">Pilih OPD untuk membuka LKE tahun evaluasi.</p>
    <?php endif; ?>
</div>
<script>
const lkeFilter = document.getElementById('lke-filter');
lkeFilter.addEventListener('change', function () {
    if (lkeFilter.checkValidity()) lkeFilter.requestSubmit();
});
const lkeRecommendations = document.getElementById('lke-recommendations');
if (lkeRecommendations) {
    const add = document.getElementById('lke-add-recommendation');
    const template = document.getElementById('lke-recommendation-template');
    const limit = <?= LkeAkipModel::MAX_RECOMMENDATIONS ?>;
    let index = lkeRecommendations.children.length;
    function updateAddButton() {
        add.disabled = lkeRecommendations.children.length >= limit;
    }
    add.addEventListener('click', function () {
        lkeRecommendations.insertAdjacentHTML('beforeend', template.innerHTML.replace(/__INDEX__/g, String(index++)));
        lkeRecommendations.lastElementChild.querySelector('textarea').focus();
        updateAddButton();
    });
    lkeRecommendations.addEventListener('click', function (event) {
        if (event.target.matches('[data-remove-recommendation]')) {
            event.target.closest('fieldset').remove();
            updateAddButton();
            add.focus();
        }
    });
    updateAddButton();
}
</script>
