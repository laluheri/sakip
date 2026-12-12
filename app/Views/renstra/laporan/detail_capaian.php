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
                <input type="hidden" id="periode_mulai"  value="<?php echo $visi->periode_mulai;?>">
                <input type="hidden" id="periode_selesai" value="<?php echo $visi->periode_selesai;?>">

                <input type="hidden" id="kategori" name="kategori" value="<?php //echo (isset($renstra) && $renstra ?$renstra->kategori:'');?>">
                <input type="hidden" id="kategori_parent" name="kategori_parent" value="<?php //echo (isset($renstra) && $renstra ?$renstra->kategori_parent:'');?>">

                <input type="hidden" name="with_parent" value="1">
                <input type="hidden" name="with_ik" value="0">
                <input type="hidden" name="id_detail_renstra" value="<?php //echo (isset($renstra) && $renstra ?$renstra->id_detail_renstra:'');?>">
                <div id="semester" style="display: none;"><?php echo (isset($semester)?json_encode($semester):''); ?></div>
                <div id="renstra" style="display: none;"><?php echo (isset($renstra) && $renstra ?json_encode($renstra):''); ?></div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Periode Renstra</label>
                            <select class="form-control" name="id_renstra" id="id_renstra">
                                <?php foreach ($periods ?? [$visi] as $period): ?>
                                    <option value="<?= esc((string) $period->id_renstra, 'attr') ?>"
                                        data-start="<?= (int) $period->periode_mulai ?>" data-end="<?= (int) $period->periode_selesai ?>"
                                        <?= $period->id_renstra === $visi->id_renstra ? 'selected' : '' ?>>
                                        <?= (int) $period->periode_mulai ?>–<?= (int) $period->periode_selesai ?>
                                    </option>
                                <?php endforeach; ?>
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
                                <option value="">Pilih Perangkat Daerah</option>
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

                </div>
            </form>

        </div>
    </div>
    <div class="panel">
        <div class="panel-body">
            <div class="col-md-12">
                <div id="chart-tujuan">

                </div>
            </div>

            <div class="col-md-12">
                <div id="chart-sasaran">

                </div>
            </div>

        </div>
    </div>

</div>
