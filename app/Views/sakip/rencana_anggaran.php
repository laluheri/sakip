<div id="page-head">

    <!--Page Title-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <div id="page-title">
        <h1 class="page-header text-overflow">Pagu Anggaran</h1>
    </div>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End page title-->


    <!--Breadcrumb-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <ol class="breadcrumb">
        <li><a href="#"><i class="demo-pli-home"></i></a></li>
        <li><a href="#">Perangkat Daerah</a></li>
        <li><a href="#">Tahunan</a></li>
        <li class="active">Data</li>
    </ol>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End breadcrumb-->
</div>

<div id="page-content">
    <p id="annual-lock-notice" class="alert alert-info" hidden>Pagu Anggaran untuk tahun yang dipilih dikunci oleh validasi.</p>
    <input type="hidden" id="id_tmp_renstra" value="<?php echo (isset($visi) && $visi?$visi->id_renstra:'');?>">
    <input type="hidden" id="periode_mulai" value="<?php echo (isset($visi) && $visi?$visi->periode_mulai:'');?>">
    <input type="hidden" id="periode_selesai" value="<?php echo (isset($visi) && $visi?$visi->periode_selesai:'');?>">
    <input type="hidden" id="periode_current" value="<?php echo date("Y");?>">
    <input type="hidden" id="kategori_unit" value="<?php echo $kategori_unit;?>">
    <input type="hidden" id="id_pemda" value="<?php echo $id_pemda;?>">
    <input type="hidden" id="id_tmp_unit" value="<?php echo ((isset($id_unit) && !empty($id_unit))?$id_unit:'P010');?>">
    <div id="semester" style="display: none;"><?php echo json_encode($semester); ?></div>
    <input type="hidden" id="semester_current" value="<?php echo intval(ceil(intval(date("m"))/(12/count($semester)))); ?>">


    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">Pagu Anggaran</h3>
        </div>
        <!--<div id="demo-custom-toolbar" class="table-toolbar-left">
            <button id="btn-tambah" class="btn btn-primary"><i class="demo-pli-plus"></i> Tambah Anggaran</button>
        </div>-->
        <div class="panel-body">
            <form id="formFilter">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Periode <?php echo ($kategori_unit=='pemda'?'RPJMD':'RENSTRA') ?></label>
                            <select class="form-control" name="periode_renstra" onchange="redirect(this.value)">
                                <?php foreach ($periode as $item) { ?>
                                    <option value="<?php echo base_url('sakip/rencana/anggaran/'.$item->id_renstra)?>" <?php echo ($item->id_renstra==$visi->id_renstra  ? "selected" : ""); ?> >
                                        <?php echo $item->periode_mulai.' - '.$item->periode_selesai; ?>
                                    </option>
                                <?php } ?>
                            </select>

                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Perangkat Daerah (OPD/SKPD/Unit)</label>
                            <select class="form-control select2" name="id_unit" id="id_unit" <?php echo ($kategori_unit=='pemda'?'disabled':'') ?>>
                                <option selected disabled>Pilih Perangkat Daerah</option>
                                <?php foreach ($unit as $item) { ?>
                                    <option value="<?php echo $item->id_unit; ?>" <?php echo (($item->id_unit == $id_unit or $item->id_unit == $id_pemda)  ? "selected" : ""); ?>>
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

    <div class="tab-base" data-plugin="tabs">
        <ul class="nav nav-tabs nav-tabs-tahun tabs-tahun">
            <?php for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                <li class="nav-item" data-tahun="<?php echo $i; ?>">
                    <a class="<?php echo $i == date("Y") ? "active" : ""; ?>" data-toggle="tab" href="#tahun<?php echo $i; ?>"
                       aria-expanded="false"><?php echo $i; ?></a>
                </li>
            <?php } ?>
        </ul>
        <div class="tab-content panel content-tabs-tahun">
            <?php for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                <div class="tab-pane panel-body tab-pane-tahun <?php echo $i == date("Y") ? "active" : ""; ?>" id="tahun<?php echo $i; ?>" data-tahun="<?php echo $i; ?>" >
                    <div class="row">
                        <div id="table<?php echo $i; ?>"></div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<div class="modal" id="modalFormRenstra" role="dialog" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title"></h4>
            </div>
            <form>
                <div class="modal-body">
                    <input type='hidden' name='id_detail_renstra'/>
                    <input type='hidden' name='id_unit' value="<?php echo $id_unit;?>"/>
                    <input type="hidden" name='urut'/>
                    <input type="hidden" name='kode_urut'/>
                    <input type="hidden" name='id_renstra'/>
                    <input type='hidden' name='tahun'/>
                    <div class="form-group">
                        <label><span class="lbl-uraian_kategori"></span> </label>
                        <input class="form-control" type="text" disabled name="uraian" required="" autocomplete="off">
                    </div>

                    <div class="row target-sk">
                        <?php foreach ($semester as $key=>$item){ ?>
                            <input type='hidden' name='id_kinerja_renstra[<?php echo $item->id_semester ?>]'/>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Target <?php echo $item->semester ?><!-- <span class="lbl-id_semester"></span> <small><mark>*) Isian akan disable setelah diisi target.</mark></small>--></label>
                                    <input class="form-control" type="number" step="any" name="target_renstra[<?php echo $item->id_semester ?>]" onKeyUp="hitungTargetTahun()">
                                </div>
                            </div>
                        <?php } ?>

                    </div>
                    <div class="row target-pr">
                        <input type='hidden' name='id_kinerja_renstra[5]'/>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Target <span class="lbl-tahun"></span> </label>
                                <input class="form-control" type="number" step="any" name="target_renstra[5]" >
                            </div>
                        </div>
                    </div>
                    <!--<div class="form-group">
                        <label>Catatan</label>
                        <textarea class="form-control" name="catatan_realisasi" autocomplete="off"></textarea>
                    </div>-->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal" id="modalFormAnggaran" role="dialog" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title"></h4>
            </div>
            <form>
                <div class="modal-body">
                    <input type='hidden' name='id_detail_renstra'/>
                    <input type='hidden' name='id_anggaran_renstra'/>
                    <input type="hidden" name='urut'/>
                    <input type="hidden" name='kode_urut'/>
                    <input type="hidden" name='id_renstra'/>
                    <input type="hidden" name='id_unit' value="<?php echo $id_unit;?>"/>
                    <input type="hidden" name='id_daerah'/>
                    <input type="hidden" name='id_gpp'/>
                    <input type='hidden' name='tahun'/>
                    <input type='hidden' name='id_semester'/>
                    <div class="form-group">
                        <label><span class="lbl-uraian_kategori"></span> </label>
                        <input class="form-control" type="text" disabled name="uraian" required="" autocomplete="off">
                    </div>
                    <div class="row">
                        <div class="col-md-12" style="display:none">
                            <div class="form-group">
                                <label>Pagu Anggaran <span class="lbl-tahun"></span> </label>
                                <input class="form-control rupiah" type="text"  name="target_renstra" required="" autocomplete="off" readonly>
                            </div>
                        </div>
                        <?php for($i=1;$i<13;$i++){ ?>
                            <div class="col-md-12 progress-bulanan progress-<?php echo $i ?>" <?php if($i < 12) echo ' style="display:none"'?>>
                                <!--<hr style="border-top: 2px dashed #CCC;"/>-->

                                <!--<h4>Kas Bulan <?php //echo $i ?></h4>-->
                                <input type="hidden" name="catatan_bulan[<?php echo $i ?>]">
                                <input type="hidden" name="realisasi_bulan[<?php echo $i ?>]">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Pagu Anggaran <span class="lbl-tahun"></span> </label>
                                        <input class="form-control rupiah" type="text" step="any" name="target_bulan[<?php echo $i ?>]" value="0" onBlur="hitungTargetTahun()">
                                    </div>
                                </div>
                               <!-- <div class="col-md-4">
                                    <div class="form-group">

                                        <label>Pagu/Target</label>
                                        <input class="form-control rupiah" type="text" step="any" name="target_bulan[<?php echo $i ?>]" value="0" onBlur="hitungTargetTahun()">
                                    </div>
                                </div>-->

                            </div>
                        <?php } ?>
                        <div class="col-md-6" style="display:none">
                            <div class="form-group">
                                <label>Realisasi</label>
                                <input class="form-control rupiah" type="text" step="any" name="realisasi_renstra"  autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <!--<div class="form-group">
                        <label>Catatan</label>
                        <textarea class="form-control" name="catatan_realisasi" autocomplete="off"></textarea>
                    </div>-->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
