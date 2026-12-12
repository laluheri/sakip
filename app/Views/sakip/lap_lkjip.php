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
    <input type="hidden" id="id_tmp_unit" value="<?php echo ((isset($id_unit) && !empty($id_unit))?$id_unit:'P010');?>">
    <input type="hidden" id="id_tmp_renstra" value="<?php echo (isset($visi) && $visi?$visi->id_renstra:'');?>">
    <input type="hidden" id="periode_mulai" value="<?php echo (isset($visi) && $visi?$visi->periode_mulai:'');?>">
    <input type="hidden" id="periode_selesai" value="<?php echo (isset($visi) && $visi?$visi->periode_selesai:'');?>">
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
    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">
                <?php echo $judul ?></h3>
        </div>
        <div class="panel-body">
            <div id="div-sakip"></div>
        </div>
    </div>
</div>

