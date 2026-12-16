<div id="page-head">

    <!--Page Title-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <div id="page-title">
        <h1 class="page-header text-overflow">Target & realisasi <?php echo $judul ?></h1>
    </div>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End page title-->


    <!--Breadcrumb-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <ol class="breadcrumb">
        <li><a href="#"><i class="demo-pli-home"></i></a></li>
        <li><a href="#"><?php echo $judul .' '. ($kategori_unit=='pemda'?'RPJMD':'RENSTRA') ?></a></li>
        <li><a href="#">Triwulan</a></li>
        <li class="active">Data</li>
    </ol>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End breadcrumb-->
</div>

<div id="page-content">
    <input type="hidden" id="id_tmp_unit" value="<?php echo ((isset($id_unit) && !empty($id_unit))?$id_unit:'P010');?>">
    <input type="hidden" id="id_tmp_renstra" value="<?php echo $visi->id_renstra;?>">
    <input type="hidden" id="periode_mulai" value="<?php echo $visi->periode_mulai;?>">
    <input type="hidden" id="periode_selesai" value="<?php echo $visi->periode_selesai;?>">
    <input type="hidden" id="periode_current" value="<?php echo date("Y");?>">
    <input type="hidden" id="kategori_unit" value="<?php echo $kategori_unit;?>">
    <input type="hidden" id="id_pemda" value="<?php echo $id_pemda;?>">
    <input type="hidden" id="bulan_current" value="<?php echo date("m");?>">
    <input type="hidden" id="semester_current" value="<?php echo intval(ceil(intval(date("m"))/(12/count($semester)))); ?>">

    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">Target & Realisasi Triwulan</h3>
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
                                    <option value="<?php echo base_url('sakip/capaian/'.$cat.'/'.$kategori_unit.'/'.$item->id_renstra)?>" <?php echo ($item->id_renstra==$visi->id_renstra  ? "selected" : ""); ?> >
                                        <?php echo $item->periode_mulai.' - '.$item->periode_selesai; ?>
                                    </option>
                                <?php } ?>
                            </select>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Perangkat Daerah (OPD/SKPD/Unit)</label>
                            <?php if($id_unit==$id_pemda || \App\Filters\AksesInspektorat::active()) { ?>
                                <select class="form-control select2" name="id_unit" id="id_unit" <?php echo ($kategori_unit=='pemda'?'disabled':'') ?>>
                                    <option selected disabled>Pilih Perangkat Daerah</option>
                                    <?php
                                    if($kategori_unit=='pemda') $id_unit=$id_pemda;
                                    else $id_unit=$id_unit;
                                    foreach ($unit as $item) { ?>
                                        <option value="<?php echo $item->id_unit; ?>" <?php echo (($item->id_unit == $id_unit)  ? 'selected' : ""); ?>>
                                            <?php echo $item->keterangan; ?>
                                        </option>

                                    <?php } ?>
                                </select>
                            <?php } else{
                                foreach($unit as $item){
                                    if($item->id_unit==$id_unit){
                                        echo '<input type="hidden" name="id_unit" id="id_unit" value="'.$item->id_unit.'">';
                                        echo '<input type="text" name="unit" class="form-control" id="unit" value="'.$item->keterangan.'" readonly>';
                                    }
                                }
                            } ?>
                        </div>
                    </div>
                    <div class="col-md-4 hide" style="display:none">
                        <div class="form-group">
                            <label>Wilayah/daerah</label>
                            <select class="form-control select2" name="id_daerah" id="id_daerah" <?php echo ($kategori_unit=='pemda'?'disabled':'') ?>>
                                <option selected disabled>Pilih Wilayah/Daerah</option>
                                <?php foreach ($daerah as $item) { ?>
                                    <option value="<?php echo $item->id_daerah; ?>" <?php echo $item->id_daerah == $id_daerah ? 'selected="selected"' : ""; ?>>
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
        <ul class="nav nav-tabs nav-tabs-tahun tabs-tahun" role="tablist">
            <?php for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                <li class="nav-item" data-tahun="<?php echo $i; ?>">
                    <a class="nav-link <?php echo $i == date("Y") ? "active" : ""; ?>" data-toggle="tab" href="#tahun<?php echo $i; ?>"
                       aria-selected="true"><?php echo $i; ?></a>
                </li>
            <?php } ?>
        </ul>
        <div class="tab-content bg-transparent content-tabs-semester" style="padding-left:0px!important;padding-top: 0px!important;">
            <?php for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                <div class="tab-pane tab-pane-tahun <?php echo $i == date("Y") ? "active" : ""; ?>" id="tahun<?php echo $i; ?>" data-tahun="<?php echo $i; ?>" role="tabpanel">
                    <div class="tab-base tab-stacked-left" >
                        <ul class="nav nav-tabs nav-tabs-solid nav-tabs-semester" role="tablist">
                            <?php // foreach ($semester as $key=>$item){ 
                            for($j=1;$j <13;$j++){
                                if($j > 0 && $j < 4) $id_semester =1;
                                elseif ($j > 3 && $j < 7) $id_semester =2;
                                elseif ($j > 6 && $j < 10) $id_semester =3;
                                else $id_semester =4;
                            ?>
                                <li class="nav-item" role="presentation" data-semester="<?php echo $id_semester; ?>" data-bulan="<?php echo $j; ?>">
                                    <a class="nav-link <?php echo $i == date("Y") ? (date("m") == $j ? "active" : "") : ($id_semester==0 ? "active": ""); ?>" data-toggle="tab" href="#tahun<?php echo $i; ?>semester<?php echo $id_semester; ?>bulan<?php echo $j; ?>" role="tab" aria-selected="true">
                                        <span class="hidden-md-down">Bulan <?php echo $j; ?></span>
                                        <b class="hidden-md-up hide"><?php echo $j; ?></b>
                                    </a>
                                </li>
                            <?php } ?>
                        </ul>
                        <div class="tab-content">
                            <?php //foreach ($semester as $key=>$item){
                            for($j=1;$j <13;$j++){
                                if($j > 0 && $j < 4) $id_semester =1;
                                elseif ($j > 3 && $j < 7) $id_semester =2;
                                elseif ($j > 6 && $j < 10) $id_semester =3;
                                else $id_semester =4;
                            ?>
                                <div class="tab-pane tab-pane-semester <?php echo $i == date("Y") ? (date("m") == $j ? "active" : "") : ($id_semester==0 ? "active": ""); ?>" data-semester="<?php echo $id_semester; ?>" id="tahun<?php echo $i; ?>semester<?php echo $id_semester; ?>bulan<?php echo $j; ?>" role="tabpanel">
                                    <div id="table<?php echo $i; ?><?php echo $id_semester; ?><?php echo $j; ?>"></div>

                                </div>
                            <?php } ?>
                        </div>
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
                    <input type='hidden' name='id_kinerja_renstra'/>
                    <input type="hidden" name='urut'/>
                    <input type="hidden" name='kode_urut'/>
                    <input type="hidden" name='id_renstra'/>
                    <input type="hidden" name='id_unit' value="<?php echo $id_unit;?>"/>
                    <input type='hidden' name='tahun'/>
                    <input type='hidden' name='bulan'/>
                    <input type='hidden' name='id_semester'/>
                    <div class="form-group">
                        <label><span class="lbl-uraian_kategori"></span> </label>
                        <input class="form-control" type="text" disabled name="uraian" required="" autocomplete="off">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Target Bulanan<!-- <span class="lbl-id_semester"></span> <small><mark>*) Isian akan disable setelah diisi target.</mark></small>--></label>
                                <input class="form-control" type="number" step="any" name="target_renstra" required="" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Realisasi </small></label>
                                <small><mark>*) Isian enable setelah diisi target.</mark>
                                    <input class="form-control" type="number" step="any" name="realisasi_renstra" required="" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Faktor Pendorong</label>
                        <textarea class="form-control" name="faktor_pendorong" autocomplete="off"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Faktor Penghambat</label>
                        <textarea class="form-control" name="faktor_penghambat" autocomplete="off"></textarea>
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
                    <input type='hidden' name='bulan'/>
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
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Pagu <span class="lbl-tahun"></span> </label>
                                <input class="form-control rupiah" type="text"  readonly name="target_renstra" required="" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Realisasi Bulan <span class="lbl-bulan"></span></label>
                                <input class="form-control rupiah" type="text" step="any" name="realisasi_renstra" required="" autocomplete="off">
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