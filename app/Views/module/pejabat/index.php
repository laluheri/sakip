<div id="page-head">
    <div id="page-title"><h1 class="page-header">Pejabat Penandatangan</h1></div>
    <ol class="breadcrumb"><li>Master</li><li class="active">Pejabat Penandatangan</li></ol>
</div>
<div id="page-content">
    <div class="panel">
        <div class="panel-heading"><h3 class="panel-title">Daftar Pejabat Penandatangan</h3></div>
        <div class="table-toolbar-left" style="padding:0 20px">
            <button id="btn-tambah-pejabat" class="btn btn-primary" type="button"><i class="demo-pli-plus"></i> Tambah Pejabat</button>
        </div>
        <div class="panel-body">
            <p>Atur identitas penandatangan PK dan LKjIP berdasarkan tahun laporan.</p>
            <?php if ($notice): ?><div class="alert alert-info" role="status"><?= esc($notice) ?></div><?php endif; ?>
            <form action="/module/master/pejabat" method="get" class="row">
                <div class="col-sm-3 form-group"><label for="filter-tahun">Tahun laporan</label><input type="number" id="filter-tahun" name="tahun" min="2000" max="2100" required class="form-control" value="<?= esc($tahun) ?>"></div>
                <div class="col-sm-2 form-group"><label>&nbsp;</label><button class="btn btn-default btn-block" type="submit">Tampilkan</button></div>
            </form>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead><tr><th>Perangkat Daerah</th><th>Nama Penandatangan</th><th>Jabatan</th><th>NIP</th><th style="width:90px">Aksi</th></tr></thead>
                    <tbody>
                    <?php foreach ($units as $item): ?>
                        <tr>
                            <td><?= esc($item->id_unit===OPD?'Bupati Lombok Utara':$item->keterangan) ?></td>
                            <td><?= $item->nama?esc($item->nama):'<span class="text-muted">Belum diatur</span>' ?></td>
                            <td><?= esc($item->jabatan ?: $item->default_jabatan) ?></td>
                            <td><?= esc($item->nip ?: '-') ?></td>
                            <td><button class="btn btn-default btn-xs btn-edit-pejabat" type="button" data-unit="<?= esc($item->id_unit,'attr') ?>"><i class="fa fa-edit"></i> <?= $item->nama?'Ubah':'Isi' ?></button></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="modal" id="modalFormPejabat" role="dialog" tabindex="-1" aria-labelledby="modal-pejabat-title" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><i class="pci-cross pci-circle"></i></button>
                <h4 class="modal-title" id="modal-pejabat-title">Tambah Pejabat Penandatangan</h4>
            </div>
            <form action="/module/master/simpan_pejabat" method="post" id="form-pejabat">
                <input type="hidden" name="token" value="<?= esc($token,'attr') ?>">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="modal-tahun">Tahun laporan</label>
                        <input class="form-control" id="modal-tahun" name="tahun" value="<?= esc($tahun) ?>" readonly required>
                    </div>
                    <div class="form-group">
                        <label for="modal-unit">Pejabat / Perangkat Daerah</label>
                        <select class="form-control" id="modal-unit" name="id_unit" required>
                            <option value="">Pilih pejabat / perangkat daerah</option>
                            <?php foreach($units as $item): ?>
                                <option value="<?= esc($item->id_unit,'attr') ?>" data-nama="<?= esc($item->nama ?? '', 'attr') ?>" data-jabatan="<?= esc($item->jabatan ?: $item->default_jabatan,'attr') ?>" data-nip="<?= esc($item->nip ?? '', 'attr') ?>" data-bupati="<?= $item->id_unit===OPD?'1':'0' ?>"><?= esc($item->id_unit===OPD?'Bupati Lombok Utara':$item->keterangan) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="nama">Nama lengkap dan gelar</label>
                        <input type="text" id="nama" name="nama" required maxlength="150" class="form-control" placeholder="Masukkan nama pejabat">
                    </div>
                    <div class="form-group">
                        <label for="jabatan">Jabatan</label>
                        <input type="text" id="jabatan" name="jabatan" required maxlength="150" class="form-control" placeholder="Kepala / Plt. / Pj.">
                    </div>
                    <div class="form-group">
                        <label for="nip">NIP (jika ada)</label>
                        <input type="text" id="nip" name="nip" maxlength="36" class="form-control" placeholder="Masukkan NIP">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var modal = $('#modalFormPejabat'), form = $('#form-pejabat'), unit = $('#modal-unit'), title = $('#modal-pejabat-title');
    function loadSelection() {
        var opt = unit.find('option:selected'), selected = !!unit.val();
        $('#nama').val(selected ? (opt.attr('data-nama') || '') : '');
        $('#jabatan').val(selected ? (opt.attr('data-jabatan') || '') : '');
        $('#nip').val(selected ? (opt.attr('data-nip') || '') : '').prop('readonly', selected && opt.attr('data-bupati') === '1');
    }
    function openModal(id) {
        form[0].reset();
        unit.find('option').prop('disabled', false);
        title.text(id && unit.find('option[value="' + id + '"]').attr('data-nama') ? 'Ubah Pejabat Penandatangan' : 'Tambah Pejabat Penandatangan');
        if (id) {
            unit.val(id);
            unit.find('option').not(':selected').prop('disabled', true);
        } else {
            unit.val('');
            unit.find('option').each(function () {
                if ($(this).attr('data-nama')) $(this).prop('disabled', true);
            });
        }
        loadSelection();
        modal.modal('show');
    }
    $('#btn-tambah-pejabat').on('click', function () { openModal(''); });
    $('.btn-edit-pejabat').on('click', function () { openModal($(this).attr('data-unit')); });
    unit.on('change', loadSelection);
    modal.on('shown.bs.modal', function () { (unit.val() ? $('#nama') : unit).focus(); });
});
</script>
