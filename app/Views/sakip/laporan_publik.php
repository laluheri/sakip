<?php
use App\Models\LaporanPublikModel;
?>
<div id="page-head">
    <div id="page-title"><h1 class="page-header">Unggah LKjIP dan PK Publik</h1></div>
</div>
<div id="page-content">
    <?php if ($message = session()->getFlashdata('laporan_error')): ?>
        <p class="alert alert-danger" role="alert"><?= esc($message) ?></p>
    <?php endif; ?>
    <?php if ($message = session()->getFlashdata('laporan_success')): ?>
        <p class="alert alert-success" role="status"><?= esc($message) ?></p>
    <?php endif; ?>
    <?php if (!$ready): ?>
        <p class="alert alert-warning">Penyimpanan dokumen publik belum tersedia.</p>
    <?php else: ?>
        <section class="panel">
            <div class="panel-heading"><h2 class="panel-title">Terbitkan Dokumen yang Sudah Diunggah</h2></div>
            <?php if (!$existingDocuments): ?>
                <p class="panel-body">Belum ada PDF LKjIP atau PK aktif dari menu Dokumen yang tersedia untuk diterbitkan.</p>
            <?php else: ?>
                <form class="panel-body" method="post" action="<?= esc(base_url('sakip/laporan-publik/unggah'), 'attr') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="sumber" value="dokumen">
                    <div class="form-group">
                        <label for="publik-sumber">Dokumen dari menu Laporan → Dokumen</label>
                        <select class="form-control" id="publik-sumber" name="dokumen" required>
                            <option value="">Pilih dokumen</option>
                            <?php foreach ($existingDocuments as $document): ?>
                                <option value="<?= esc($document->id_dokumen, 'attr') ?>"<?= old('dokumen', '', false) === $document->id_dokumen ? ' selected' : '' ?>>
                                    <?= esc(LaporanPublikModel::TYPES[$document->jenis] . ' · ' . $document->tahun . ' · ' . $document->unit . ' · ' . basename($document->path_dokumen)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="checkbox">
                        <label><input type="checkbox" name="ditandatangani" value="1" required> Saya sudah memeriksa bahwa berkas adalah LKjIP atau PK yang ditandatangani dan siap dipublikasikan.</label>
                    </div>
                    <button type="submit" class="btn btn-primary">Terbitkan Dokumen</button>
                </form>
            <?php endif; ?>
        </section>
        <section class="panel">
            <div class="panel-heading"><h2 class="panel-title">Terbitkan Dokumen Bertanda Tangan</h2></div>
            <form class="panel-body" method="post" enctype="multipart/form-data" action="<?= esc(base_url('sakip/laporan-publik/unggah'), 'attr') ?>">
                <?= csrf_field() ?>
                <p>Unggahan langsung tersedia untuk umum. Dokumen baru untuk perangkat daerah, jenis, dan tahun yang sama menggantikan unduhan sebelumnya.</p>
                <div class="row">
                    <div class="form-group col-sm-6">
                        <label for="publik-unit">Perangkat Daerah</label>
                        <select class="form-control" id="publik-unit" name="unit" required>
                            <option value="">Pilih perangkat daerah</option>
                            <?php foreach ($units as $unit): ?>
                                <option value="<?= esc($unit->id_unit, 'attr') ?>"<?= old('unit', '', false) === $unit->id_unit ? ' selected' : '' ?>><?= esc($unit->unit) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group col-sm-3">
                        <label for="publik-jenis">Jenis Dokumen</label>
                        <select class="form-control" id="publik-jenis" name="jenis" required>
                            <?php foreach (LaporanPublikModel::TYPES as $type => $label): ?>
                                <option value="<?= $type ?>"<?= old('jenis', '', false) === $type ? ' selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group col-sm-3">
                        <label for="publik-tahun">Tahun</label>
                        <input class="form-control" type="number" id="publik-tahun" name="tahun" min="2000" max="<?= (int) date('Y') + 1 ?>"
                            value="<?= esc((string) (is_string(old('tahun', null, false)) ? (int) old('tahun', null, false) : date('Y')), 'attr') ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="publik-file">Berkas PDF bertanda tangan</label>
                    <input id="publik-file" type="file" name="pdf" accept="application/pdf,.pdf" required aria-describedby="publik-limit">
                    <p id="publik-limit" class="help-block">Batas aplikasi 15 MB. Batas unggahan server <?= esc(ini_get('upload_max_filesize')) ?>.</p>
                </div>
                <div class="checkbox">
                    <label><input type="checkbox" name="ditandatangani" value="1" required> Saya sudah memeriksa bahwa dokumen ini ditandatangani dan siap dipublikasikan.</label>
                </div>
                <button type="submit" class="btn btn-primary">Unggah dan Terbitkan</button>
            </form>
        </section>
        <section class="panel">
            <div class="panel-heading"><h2 class="panel-title">Dokumen Terbit</h2></div>
            <div class="panel-body table-responsive">
                <?php if (!$documents): ?>
                    <p>Belum ada LKjIP atau PK yang diterbitkan.</p>
                <?php else: ?>
                    <table class="table table-bordered">
                        <thead><tr><th>Perangkat Daerah</th><th>Jenis</th><th>Tahun</th><th>Terakhir Diunggah</th><th>Unduhan</th></tr></thead>
                        <tbody>
                            <?php foreach ($documents as $document): ?>
                                <tr>
                                    <td><?= esc($document->unit) ?></td>
                                    <td><?= esc(LaporanPublikModel::TYPES[$document->jenis]) ?></td>
                                    <td><?= (int) $document->tahun ?></td>
                                    <td><?= esc($document->diunggah) ?></td>
                                    <td><a href="<?= esc(base_url('laporan-publik/unduh/' . $document->id), 'attr') ?>">Unduh PDF</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>
</div>
