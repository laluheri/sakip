<div id="page-head">

    <!--Page Title-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <div id="page-title">
        <h1 class="page-header text-overflow">laporan</h1>
    </div>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End page title-->


    <!--Breadcrumb-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <ol class="breadcrumb">
        <li><a href="#"><i class="demo-pli-home"></i></a></li>
        <li><a href="#">PK</a></li>
        <li class="active">Data</li>
    </ol>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End breadcrumb-->
</div>


<div id="page-content">
    <!-- <input type="hidden" id="id_unit" value="<?php /*echo $unit->id_unit;?>">
    <input type="hidden" id="id_daerah" value="<?php echo $_SESSION['user']->id_daerah;?>">
    <input type="hidden" id="unit" value="<?php echo $unit->keterangan;*/?>">-->
    <!--<input type="hidden" id="id_renstra" value="<?php //echo $visi->id_renstra;?>">-->
    <input type="hidden" id="id_tmp_renstra" value="<?php echo (isset($visi)&&$visi?$visi->id_renstra:'');?>">
    <input type="hidden" id="periode_mulai" value="<?php echo (isset($visi)&&$visi?$visi->periode_mulai:date('Y'));?>">
    <input type="hidden" id="periode_selesai" value="<?php echo (isset($visi)&&$visi?$visi->periode_selesai:date('Y'));?>">
    <input type="hidden" id="kategori" value="<?php echo (isset($kategori)?$kategori:'');?>">
    <!--    <input type="hidden" id="kategori_unit" value="--><?php //echo $kategori_unit;?><!--">-->
    <input type="hidden" id="id_pemda" value="<?php echo (isset($id_pemda)?$id_pemda:'P010');?>">
    <input type="hidden" id="id_tmp_unit" value="<?php echo ((isset($id_unit) && !empty($id_unit))?$id_unit:'P010');?>">
    <input type="hidden" id="kategori_indikator" value="<?php echo (isset($kategori_indikator)?$kategori_indikator:'');?>">
    <div id="semester" style="display: none;"><?php echo (isset($semester)?json_encode($semester):''); ?></div>

    <div class="panel">
        <form id="formFilter">
            <div class="panel-heading">
                <h3 class="panel-title">Filter Data</h3>
            </div>

            <div class="panel-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Periode Renstra</label>
                            <select class="form-control" name="id_renstra" id="id_renstra">
                            </select>

                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Tahun</label>
                            <select class="form-control" name="tahun" id="tahun">
                                <?php
                                if($visi) {
                                    for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                                        <option value="<?php echo $i; ?>" <?php echo $i == date("Y") ? "selected" : ""; ?>>
                                            <?php echo $i; ?>
                                        </option>
                                    <?php }
                                }else{
                                    echo '<option value="'.date("Y").'">'.date("Y").'</option>';
                                }?>
                            </select>

                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="">
                            <label>Perangkat Daerah (OPD/SKPD/Unit)</label>
                            <select class="form-control select2" name="id_unit" id="id_unit">
                                <option selected disabled>Pilih Perangkat Daerah</option>
                                <?php
                                $id_unit = (isset($id_unit) && $id_unit?$id_unit:'P010' );
                                $id_daerah = (isset($id_daerah) && $id_daerah?$id_daerah:'1' );
                                if(isset($unit) && $unit){
                                    foreach ($unit as $item) { ?>

                                        <option value="<?php echo $item->id_unit; ?>" <?php echo (($item->id_unit == $id_unit or $item->id_unit == $id_pemda)  ? "selected" : ""); ?>>
                                            <?php echo $item->keterangan; ?>
                                        </option>
                                    <?php }
                                }?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 hide">
                        <div>
                            <label>Wilayah/daerah</label>
                            <select class="form-control select2" name="id_daerah" id="id_daerah">
                                <option selected disabled>Pilih Wilayah/Daerah</option>
                                <?php
                                if(isset($daerah) && $daerah){
                                    foreach ($daerah as $item) { ?>
                                        <option value="<?php echo $item->id_daerah; ?>" <?php echo $item->id_daerah == $id_daerah ? "selected" : ""; ?>>
                                            <?php echo ucwords($item->tag) . ' '. $item->daerah; ?>
                                        </option>
                                    <?php }
                                }?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="panel-footer">
                <button type="submit" class="btn btn-primary">Generate</button>
            </div>
        </form>

        <div id="doc_container" style="position: relative;">
        </div>
    </div>
</div>
