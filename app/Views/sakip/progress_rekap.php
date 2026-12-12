<div id="page-head">

    <!--Page Title-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <div id="page-title">
        <h1 class="page-header text-overflow">Rekap</h1>
    </div>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End page title-->


    <!--Breadcrumb-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <ol class="breadcrumb">
        <li><a href="#"><i class="demo-pli-home"></i></a></li>
        <li><a href="#">Laporan</a></li>
        <li><a href="#">Monitoring Kinerja</a></li>
        <li class="active">Data</li>
    </ol>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End breadcrumb-->
</div>

<div id="page-content">
    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">
                Capaian Kinerja PEMDA/Perangkat Daerah
            </h3>
            <div class="panel-actions panel-actions-keep">
                <button type="button" class="btn btn-link panel-action icon md-fullscreen" data-toggle="panel-fullscreen" aria-hidden="true"></button>
            </div>
        </div>

        <div class="panel-body">
            <form id="formFilter">
                <input type="hidden" id="periode_mulai"  value="<?php echo (isset($visi) && $visi?$visi->periode_mulai:'');?>">
                <input type="hidden" id="periode_selesai" value="<?php echo (isset($visi) && $visi?$visi->periode_selesai:'');?>">

                <input type="hidden" id="kategori" name="kategori" value="<?php echo (isset($renstra) && $renstra ?$renstra->kategori:'');?>">
                <input type="hidden" id="kategori_parent" name="kategori_parent" value="<?php echo (isset($renstra) && $renstra ?$renstra->kategori_parent:'');?>">
                <?php //var_dump($renstra);exit;?>
                <input type="hidden" name="with_parent" value="1">
                <input type="hidden" name="with_ik" value="0">
                <input type="hidden" name="id_detail_renstra" value="<?php echo (isset($renstra) && $renstra ?$renstra->id_detail_renstra:'');?>">
                <div id="semester" style="display: none;"><?php echo (isset($semester)?json_encode($semester):''); ?></div>
                <div id="renstra" style="display: none;"><?php echo (isset($renstra) && $renstra ?json_encode($renstra):''); ?></div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Periode Renstra</label>
                            <select class="form-control" name="id_renstra" id="id_renstra">
                            </select>

                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Tahun</label>
                            <select class="form-control select2" name="tahun" id="tahun">
                                <?php for($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++){ ?>
                                    <option value="<?php echo $i; ?>" <?php echo $i == $tahun ? "selected" : ""; ?>><?php echo $i; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Perangkat Daerah (OPD/SKPD/Unit)</label>
                            <select class="form-control select2" name="id_unit" id="id_unit">
                                <option >Pilih Perangkat Daerah</option>
                                <?php foreach ($unit as $item) { ?>
                                    <option value="<?php echo $item->id_unit; ?>" <?php echo $item->id_unit == $id_unit ? "selected" : ""; ?>>
                                        <?php echo $item->keterangan; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4" style="display:none">
                        <div class="form-group">
                            <label>Daerah/Wilayah</label>
                            <select class="form-control select2" name="id_daerah" id="id_daerah">
                                <option selected disabled>Pilih Daerah</option>
                                <?php foreach ($daerah as $item) { ?>
                                    <option value="<?php echo $item->id_daerah; ?>" <?php echo $item->id_daerah == $id_daerah ? "selected" : ""; ?>>
                                        <?php echo ucwords($item->tag) . ' '. $item->daerah; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <!--<div class="col-md-6">
                        <div class="form-group">
                            <label>Tujuan</label>
                            <select class="form-control select2" name="id_ik" id="id_ik">
                                <?php /*foreach ($ik as $item) { ?>
                                    <?php if($item->is_aktif == '1') { ?>
                                        <option value="<?php echo $item->id_detail_renstra; ?>" data-sasaran="<?php echo $item->id_parent; ?>" data-id_unit="<?php echo $item->id_unit; ?>" data-id_daerh="<?php echo $item->id_daerah; ?>" data-tahun="<?php echo $item->tahun; ?>"><?php echo $item->uraian; ?></option>
                                    <?php } ?>
                                <?php } */?>
                            </select>
                        </div>
                    </div>-->
                </div>
            </form>

        </div>
    </div>
    <div class="panel">
        <div class="panel-body">
            <div class="col-md-12">
                <div id="reportHeaderContainer">

                </div>
            </div>

            <div class="col-md-6 sasaran">
                <div id="chartKinerja">

                </div>
            </div>
            <div class="col-md-6 sasaran">
                <div id="chartAnggaran">

                </div>
            </div>

            <div class="col-md-12 sasaran">
                <div id="reportContainer">

                </div>
            </div>
            <div class="col-md-12 tujuan" style="display:none">
                <div id="chartTujuan">

                </div>
            </div>

        </div>
    </div>
    <div class="panel tujuan" style="display: none">
        <div class="panel-body">

            <div class="col-md-12 tujuan" style="display:none">
                <div id="chartSasaran">

                </div>
            </div>
        </div>
    </div>

    <div class="modal" id="modalFormRenstra" role="dialog" tabindex="-1">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title">Catatan Kepala Daerah</h4>
                </div>
                <form>
                    <div class="modal-body">
                        <input type='hidden' name='id_detail_renstra'/>
                        <input type='hidden' name='id_kinerja_renstra'/>
                        <input type="hidden" name="is_baru" value="0">
                        <input type='hidden' name='tahun'/>
                        <div class="form-group">
                            <label>Periode Bulan</label>
                            <select class="form-control" name="bulan" id="cmbbulan" >
                                <?php for($i=1;$i<13;$i++){ ?>
                                    <option value="<?php echo $i ?>" <?php echo (date('m')==$i ? "selected" : ""); ?> >
                                        <?php echo date('M', mktime(null,null,null,$i)); ?>
                                    </option>
                                <?php } ?>
                            </select>

                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Catatan Kepala Daerah</label>
                                <textarea class="form-control" name="catatan_bulan" autocomplete="off"  <?php if($_SESSION['user']->id_role!=1) echo 'readonly';?>></textarea>
                            </div>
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
</div>

