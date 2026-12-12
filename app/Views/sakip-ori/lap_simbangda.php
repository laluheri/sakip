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
            <form id="formFilter">
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Tahun</label>
                            <input type="hidden" id="kategori" value="<?php echo $kategori ?>">
                            <select class="form-control" name="tahun" id="cmbtahun">
                                <?php
                                $year = date('Y');
                                $min = $year - 10;
                                $max = $year;
                                for( $i=$max; $i>=$min; $i-- ){
                                    echo '<option value="'.$i.'">'.$i.'</option>';
                                }
                                ?>
                            </select>

                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Periode Bulan</label>
                            <select class="form-control" name="bulan" id="cmbbulan" >
                                <option value="">- Semua -</option>
                                <?php for($i=1;$i<13;$i++){ ?>
                                    <option value="<?php echo $i ?>" <?php echo (date('m')==$i ? "selected" : ""); ?> >
                                        <?php echo date('M', mktime(null,null,null,$i)); ?>
                                    </option>
                                <?php } ?>
                            </select>

                        </div>
                    </div>
                    <?php if($kategori=='kas' || $kategori=='realkas') { ?>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Tanggal</label>
                                <select class="form-control" name="tanggal" id="cmbtanggal" >
                                    <?php for($i=1;$i<32;$i++){ ?>
                                        <option value="<?php echo $i ?>" <?php echo (date('d')==$i ? "selected" : ""); ?> >
                                            <?php echo $i; ?>
                                        </option>
                                    <?php } ?>
                                </select>

                            </div>
                        </div>
                        <?php
                    }
                    if($kategori=='all' || $kategori=='target') { ?>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Perangkat Daerah (OPD/SKPD/Unit)</label>
                                <?php if($id_unit==$id_pemda) { ?>
                                    <select class="form-control  select2" name="id_unit" id="id_unit" <?php echo ($kategori_unit=='pemda'?'disabled':'') ?>>
                                        <option selected disabled>Pilih Perangkat Daerah</option>
                                        <?php
                                        if($kategori_unit=='pemda') $id_unit=$id_pemda;
                                        else $id_unit=$id_unit;

                                        foreach ($unit as $item) {
                                            if($item->id_tmp) {
                                                ?>
                                                <option value="<?php echo $item->id_tmp; ?>" <?php echo(($item->id_unit == $id_unit) ? 'selected' : ""); ?>
                                                        data-id="<?php echo $item->id_angkas ?>">
                                                    <?php echo $item->keterangan; ?>
                                                </option>

                                                <?php
                                            }
                                        } ?>
                                    </select>
                                <?php } else{
                                    foreach($unit as $item){
                                        if($item->id_unit==$id_unit){
                                            echo '<input type="hidden" name="id_unit" id="id_unit" value="'.$item->id_tmp.'">';
                                            echo '<input type="text" name="unit"  class="form-control" id="unit" value="'.$item->keterangan.'" readonly>';
                                        }
                                    }
                                } ?>
                            </div>
                        </div>
                    <?php } ?>
                    <!--<div class="col-md-4 hide" style="display:none">
                        <div class="form-group">
                            <label>Wilayah/daerah</label>
                            <select class="form-control select2" name="id_daerah" id="id_daerah" <?php echo ($kategori_unit=='pemda'?'disabled':'') ?>>
                                <option selected disabled>Pilih Wilayah/Daerah</option>
                                <?php /*foreach ($daerah as $item) { ?>
                                    <option value="<?php echo $item->id_daerah; ?>" <?php echo $item->id_daerah == $id_daerah ? "selected" : ""; ?>>
                                        <?php echo ucwords($item->tag) . ' '. $item->daerah; ?>
                                    </option>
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
                <div id="contentData">
                    * API Disabled
                </div>
            </div>

            <div class="col-md-12">
                <div id="contentDetail">

                </div>
            </div>

        </div>
    </div>
</div>
