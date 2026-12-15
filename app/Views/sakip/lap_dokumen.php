<div id="page-head">

    <!--Page Title-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <div id="page-title">
        <h1 class="page-header text-overflow"><?php echo $judul?></h1>
    </div>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End page title-->


    <!--Breadcrumb-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <ol class="breadcrumb">
        <li><a href="#"><i class="demo-pli-home"></i></a></li>
        <li><a href="#"><?php echo $judul ?></a></li>
        <li class="active">Data</li>
    </ol>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End breadcrumb-->
</div>

<div id="page-content">
    <?php if ((int) ($_SESSION['user']->id_role ?? 0) === 1): ?>
        <p class="alert alert-info">Dokumen aktif otomatis tampil di halaman utama, kecuali LHE. Aktifkan hanya berkas yang siap dipublikasikan.</p>
    <?php endif; ?>
    <input type="hidden" id="id_tmp_unit" value="<?php echo ((isset($id_unit) && !empty($id_unit))?$id_unit:'P010');?>">
    <input type="hidden" id="id_tmp_renstra" value="<?= esc($visi->id_renstra ?? '') ?>">
    <input type="hidden" id="periode_mulai" value="<?= esc($visi->periode_mulai ?? '') ?>">
    <input type="hidden" id="periode_selesai" value="<?= esc($visi->periode_selesai ?? '') ?>">
    <input type="hidden" id="id_pemda" value="<?php echo $id_pemda;?>">
    <input type="hidden" id="kategori_lap" value="<?php echo (!empty($kategori)?$kategori:'iku');?>">
    <div id="semester" style="display: none;"><?php echo (isset($semester)?json_encode($semester):''); ?></div>

    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">Filter Data</h3>
        </div>
        <!--<div id="demo-custom-toolbar" class="table-toolbar-left">
            <button id="btn-tambah-visi" class="btn btn-primary"><i class="demo-pli-plus"></i> Tambah Visi</button>
        </div>-->
        <div class="panel-body">
            <form id="formFilter">
                <div class="row">
                    <?php if ($visi): ?>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Periode Renstra</label>
                            <select class="form-control" name="periode_renstra" id="periode_renstra" onchange="redirect(this.value)">
                                <?php foreach ($periode as $item) { ?>
                                    <option value="<?php echo base_url('sakip/laporan/evaluasi/'.$kategori.'/'.$item->id_renstra)?>" <?php echo ($item->id_renstra==$visi->id_renstra  ? "selected" : ""); ?> >
                                        <?php echo $item->periode_mulai.' - '.$item->periode_selesai; ?>
                                    </option>
                                <?php } ?>
                            </select>

                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Tahun</label>
                            <select class="form-control select2" name="tahun" id="tahun">
                                <?php if (!$visi): ?><option value="">Semua tahun</option><?php endif; ?>
                                <?php foreach ($tahun_dokumen as $i) { ?>
                                    <option value="<?php echo $i; ?>" <?php echo $visi && $i == $tahun ? "selected" : ""; ?>><?php echo $i; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Perangkat Daerah (OPD/SKPD/Unit)</label>
                            <select class="form-control select2" name="id_unit" id="id_unit" <?php echo ($kategori_unit=='pemda'?'disabled':'') ?>>
                                <option value="">- Semua - </option>
                                <?php foreach ($unit as $item) { ?>
                                    <option value="<?php echo $item->id_unit; ?>">
                                        <?php echo $item->keterangan; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 hide" style="display:none">
                        <div class="form-group">
                            <label>Wilayah/daerah</label>
                            <select class="form-control select2" name="id_daerah" id="id_daerah" <?php echo ($kategori_unit=='pemda'?'disabled':'') ?>>
                                <option selected disabled>Pilih Wilayah/Daerah</option>
                                <?php foreach ($daerah as $item) { ?>
                                    <option value="<?php echo $item->id_daerah; ?>" <?php echo $item->id_daerah == $id_daerah ? "selected" : ""; ?>>
                                        <?php echo ucwords($item->tag) . ' '. $item->daerah; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">
                <?php echo $judul ?></h3>
        </div>
        <div class="panel-body">
            <div class="table-responsive-sm mt-4">
                <input type="hidden" id="tag" value="<?php echo (isset($tag)?$tag:'opd') ?>">
                <table id="dokumen-datatable" class="table table-striped table-centered mb-0">
                    <thead>
                    <tr>
                        <th>Tahun</th>
                        <th>Unit</th>
                        <th>Kategori</th>
                        <th>Judul Dokumen</th>
                        <th>Tgl Upload</th>
                        <th>Dokumen</th>
                        <th>Act</th>
                    </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="modal modal-right fade" id="addEditModal" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Unggah Dokumen</h5>
                <!--<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>-->
            </div>
            <form id="formdokumen" method="post"  enctype="multipart/form-data" autocomplete="off">
                <div class="modal-body">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Perangkat Daerah (OPD/SKPD/Unit)</label>
                            <input type="hidden" name="id_renstra" value="<?= esc($visi->id_renstra ?? '') ?>">
                            <input type="hidden" name="id_detail_renstra" value="">
                            <input type="hidden" name="id_dokumen">
                            <input type="hidden" name="path_dokumen">
                            <select class="form-control select2" name="id_unit">
                                <option selected disabled>Pilih Perangkat Daerah</option>
                                <?php foreach ($unit as $item) { ?>
                                    <option value="<?php echo $item->id_unit; ?>" <?php echo (($item->id_unit == $id_unit or $item->id_unit == $id_pemda)  ? "selected" : ""); ?>>
                                        <?php echo $item->keterangan; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Tahun</label>
                        <select class="form-control select2" name="tahun">
                            <?php foreach ($tahun_dokumen as $i) { ?>
                                <option value="<?php echo $i; ?>" <?php echo $i == $tahun ? "selected" : ""; ?>><?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kategori Dokumen</label>
                        <select class="form-control select2" name="id_kategori_dokumen">
                            <?php
                            if(isset($kategori_dokumen)  && $kategori_dokumen) {
                                foreach ($kategori_dokumen as $item) { ?>
                                    <option value="<?php echo $item['id_kategori_dokumen']; ?>"><?php echo $item['kategori_dokumen']; ?></option>
                                <?php }
                            }?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Judul Dokumen</label>
                        <input type="text" name="judul_dokumen" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="col-xs-12" for="example-text-input">Pilih File </label>
                        <div class="col-sm-12">
                            <input name="upload" type="file" accept=".pdf,.png,.jpg,.jpeg,.gif" />
                            <small>Format berkas yang didukung: PDF, PNG, JPG, JPEG, dan GIF.</small>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Aktif?</label>
                        <p class="help-block">Dokumen aktif akan tampil di beranda. LHE tetap untuk penggunaan internal.</p>
                        <div class="mb-2">
                            <label class="form-check custom-icon mb-0 checked-opacity-75">
                                <input type="checkbox" class="form-check-input" name="is_aktif" value="1">
                                <span class="form-check-label">
                                                <span class="content">
                                                <span class="heading mb-1 d-block lh-1-25">Ya</span>
                                                </span>
                                                </span>
                            </label>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-primary btn-close" data-bs-dismiss="modal">Cancel
                    </button>
                    <button type="submit" class="btn btn-primary" id="addEditConfirmButton">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>


