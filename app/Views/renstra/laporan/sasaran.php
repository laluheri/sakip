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
        <li><a href="#">Capaian Sasaran</a></li>
        <li class="active">Data</li>
    </ol>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End breadcrumb-->
</div>

<div id="page-content">
    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">
                Capaian Kinerja Perangkat Daerah
            </h3>
            <div class="panel-actions panel-actions-keep">
                <button type="button" class="btn btn-link panel-action icon md-fullscreen" data-toggle="panel-fullscreen" aria-hidden="true"></button>
            </div>
        </div>

        <div class="panel-body">
            <form id="formFilter">
                <input type="hidden" id="periode_mulai" value="<?php echo $visi->periode_mulai;?>">
                <input type="hidden" id="periode_selesai" value="<?php echo $visi->periode_selesai;?>">
                <div id="semester" style="display: none;"><?php echo json_encode($semester); ?></div>
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Tahun</label>
                            <select class="form-control select2" name="tahun">
                                <?php for($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++){ ?>
                                    <option value="<?php echo $i; ?>" <?php echo $i == date("Y") ? "selected" : ""; ?>><?php echo $i; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Perangkat Daerah (OPD/SKPD/Unit)</label>
                            <select class="form-control select2" name="id_unit">
                                <option selected disabled>Pilih Perangkat Daerah</option>
                                <?php foreach ($unit as $item) { ?>
                                    <option value="<?php echo $item->id_unit; ?>" <?php echo $item->id_unit == $user->id_unit ? "selected" : ""; ?>>
                                        <?php echo $item->keterangan; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4" style="display:none">
                        <div class="form-group">
                            <label>Daerah/Wilayah</label>
                            <select class="form-control select2" name="id_daerah">
                                <option selected disabled>Pilih Daerah</option>
                                <?php foreach ($kecamatan as $item) { ?>
                                    <option value="<?php echo $item->id_daerah; ?>" <?php echo $item->id_daerah == $user->id_daerah ? "selected" : ""; ?>>
                                        <?php echo ucwords($item->tag) . ' '. $item->daerah; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>
            </form>
            <div id="reportContainer">

            </div>

        </div>
    </div>
</div>