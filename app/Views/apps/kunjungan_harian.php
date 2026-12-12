<?php
$months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
?>
<section class="panel" id="kunjungan-harian" aria-labelledby="kunjungan-harian-title">
    <div class="panel-heading"><h2 class="panel-title" id="kunjungan-harian-title">Kunjungan Harian Halaman Utama</h2></div>
    <div class="panel-body">
        <?php if (!$available): ?>
            <p>Data kunjungan belum tersedia.</p>
        <?php else: ?>
            <form class="form-inline mar-btm" id="filter-kunjungan" method="get" action="<?= esc(base_url('apps/dashboard'), 'attr') ?>#kunjungan-harian">
                <div class="form-group">
                    <label for="kunjungan-bulan">Bulan</label>
                    <select class="form-control" id="kunjungan-bulan" name="kunjungan_bulan">
                        <?php foreach ($months as $number => $label): ?>
                            <option value="<?= $number ?>"<?= $number === $month ? ' selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="kunjungan-tahun">Tahun</label>
                    <select class="form-control" id="kunjungan-tahun" name="kunjungan_tahun">
                        <?php foreach ($years as $option): ?>
                            <option value="<?= $option ?>"<?= $option === $year ? ' selected' : '' ?>><?= $option ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <noscript><button type="submit" class="btn btn-default">Terapkan</button></noscript>
            </form>
            <p><strong><?= number_format(array_sum($counts), 0, ',', '.') ?></strong> kunjungan pada <?= $months[$month] ?> <?= $year ?></p>
            <?php if (array_sum($counts) > 0): ?>
                <div id="grafik-kunjungan" role="img" aria-label="Grafik kunjungan harian <?= $months[$month] ?> <?= $year ?>"></div>
                <details>
                    <summary>Lihat data per tanggal</summary>
                    <table class="table table-condensed">
                        <thead><tr><th scope="col">Tanggal</th><th scope="col">Kunjungan</th></tr></thead>
                        <tbody>
                            <?php foreach ($counts as $day => $count): ?>
                                <tr><th scope="row"><?= $day ?> <?= $months[$month] ?></th><td><?= number_format($count, 0, ',', '.') ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </details>
            <?php else: ?>
                <p class="text-muted">Belum ada kunjungan yang tercatat pada bulan ini.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
<?php if ($available): ?>
    <script>
    document.getElementById('filter-kunjungan').addEventListener('change', function () {
        this.requestSubmit();
    });
    document.addEventListener('DOMContentLoaded', function () {
        const chart = document.getElementById('grafik-kunjungan');
        if (!chart || !window.Highcharts) return;
        Highcharts.chart(chart, {
            chart: {type: 'column', height: 290},
            title: {text: null},
            xAxis: {
                categories: <?= json_encode(array_map('strval', array_keys($counts))) ?>,
                title: {text: 'Tanggal'}
            },
            yAxis: {min: 0, allowDecimals: false, title: {text: 'Kunjungan'}},
            tooltip: {headerFormat: '<b>Tanggal {point.key}</b><br>', pointFormat: '{point.y} kunjungan'},
            legend: {enabled: false},
            credits: {enabled: false},
            series: [{name: 'Kunjungan', color: '#087e85', data: <?= json_encode(array_values($counts)) ?>}]
        });
    });
    </script>
<?php endif; ?>
