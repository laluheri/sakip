<div id="page-head">

    <!--Page Title-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <div id="page-title">
        <h1 class="page-header text-overflow"><?php echo $judul ?></h1>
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

    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title"><?php echo $judul ?></h3>
        </div>
        <!--<div id="demo-custom-toolbar" class="table-toolbar-left">
            <button id="btn-tambah" class="btn btn-primary"><i class="demo-pli-plus"></i> Tambah Anggaran</button>
        </div>-->
        <div class="panel-body">
            <input type="hidden" id="id_unit_hash" value="<?php echo (isset($id_unit_hash)?$id_unit_hash:''); ?>">
            <input type="hidden" id="id_pemda" value="<?php echo (isset($id_pemda)?$id_pemda:'P010');?>">
            <input type="hidden" id="id_tmp_renstra" value="<?php echo (isset($visi)&&$visi?$visi->id_renstra:'');?>">
            <input type="hidden" id="periode_mulai" value="<?php echo (isset($visi)&&$visi?$visi->periode_mulai:date('Y'));?>">
            <input type="hidden" id="periode_selesai" value="<?php echo (isset($visi)&&$visi?$visi->periode_selesai:date('Y'));?>">
            <form id="formFilter">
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
                            <select class="form-control" name="tahun" id="tahun">
                                <?php
                               /* $year = date('Y');
                                $min = $year - 10;
                                $max = $year;
                                for( $i=$max; $i>=$min; $i-- ){
                                    echo '<option value="'.$i.'">'.$i.'</option>';
                                }*/

                                if($visi) {
                                    for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                                <option value="<?php echo $i; ?>" <?php 
                                echo $i ==$tahun ? "selected" : ""; 
                              
                                ?>>
                                    <?php echo $i; ?>
                                </option>
                                <?php }
                                }else{
                                    echo '<option value="'.date("Y").'" ';
                                    echo '>'.date("Y").'</option>';
                                }
                                ?>
                            </select>

                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Jenis Rangking</label>
                            <select class="form-control" name="jenis_rangking" id="jenis_rangking">
                               <option value="umum">Rangking Umum</option>
                                <!--<option value="outcome">Rangking Berdasar Outcome</option>-->
                                <option value="ultimate">Rangking Kinerja Ultimate Outcome</option>
                                <option value="inter">Rangking Kinerja Intermediate Outcome</option>
                                <option value="immediate">Rangking Kinerja Immediate Outcome</option>
                                <option value="kinerja">Rangking Berdasar Kinerja Output</option>
                               <!-- <option value="fisik">Rangking Berdasar Kinerja Fisik</option>
                                <option value="kas">Rangking Berdasar Kinerja Kas</option>-->
                            </select>

                        </div>
                    </div>

                    <div class="col-md-6" style="display:none">
                            <div class="form-group">
                                <label>Perangkat Daerah (OPD/SKPD/Unit)</label>
                                <?php if($id_unit==$id_pemda || \App\Filters\AksesInspektorat::active()) { ?>
                                    <select class="form-control  select2" name="id_unit" id="id_unit" <?php echo ($kategori_unit=='pemda'?'disabled':'') ?>>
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
                                            echo '<input type="text" name="unit"  class="form-control" id="unit" value="'.$item->keterangan.'" readonly>';
                                        }
                                    }
                                } ?>
                            </div>
                        </div>

                </div>
            </form>

        </div>
    </div>

    <div class="panel">
        <div class="panel-body">
            <div class="col-md-12">
                <div id="contentInfo">

                </div>
            </div>
                <div class="col-md-12">
                    <div id="contentData">

                    </div>
                </div>

                <div class="col-md-12">
                    <div id="contentDetail">

                    </div>
                </div>

            <div class="col-md-12">
                <div id="progress-aspek">

                </div>
            </div>


        </div>
    </div>
</div>
