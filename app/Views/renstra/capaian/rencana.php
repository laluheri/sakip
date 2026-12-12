<div id="page-head">

    <!--Page Title-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <div id="page-title">
        <h1 class="page-header text-overflow">Target & realisasi</h1>
    </div>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End page title-->


    <!--Breadcrumb-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <ol class="breadcrumb">
        <li><a href="#"><i class="demo-pli-home"></i></a></li>
        <li><a href="#"><?php echo $lkategori ?></a></li>
        <li><a href="#">Triwulan</a></li>
        <li class="active">Data</li>
    </ol>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End breadcrumb-->
</div>

<div id="page-content">
    <input type="hidden" id="periode_mulai" value="<?php echo $visi->periode_mulai;?>">
    <input type="hidden" id="periode_selesai" value="<?php echo $visi->periode_selesai;?>">
    <input type="hidden" id="kategori" value="<?php echo $kategori;?>">
    <input type="hidden" id="kategori_indikator" value="<?php echo $kategori_indikator;?>">
    <input type="hidden" id="periode_current" value="<?php echo date("Y");?>">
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
                            <label>Perangkat Daerah (OPD/SKPD/Unit)</label>
                            <select class="form-control select2" name="id_unit" id="id_unit">
                                <option selected disabled>Pilih Perangkat Daerah</option>
                                <?php foreach ($unit as $item) { ?>
                                    <option value="<?php echo $item->id_unit; ?>" <?php echo $item->id_unit == $id_unit ? "selected" : ""; ?>>
                                        <?php echo $item->keterangan; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Wilayah/daerah</label>
                            <select class="form-control select2" name="id_daerah" id="id_daerah">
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
        <ul class="nav nav-tabs nav-tabs-tahun" role="tablist">
            <?php for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                <li class="nav-item" data-tahun="<?php echo $i; ?>">
                    <a class="nav-link <?php echo $i == date("Y") ? "active" : ""; ?>" data-toggle="tab" href="#tahun<?php echo $i; ?>"
                       aria-selected="true"><?php echo $i; ?></a>
                </li>
            <?php } ?>
        </ul>
        <div class="tab-content bg-transparent" style="padding-left:0px!important;padding-top: 0px!important;">
            <?php for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                <div class="tab-pane tab-pane-tahun <?php echo $i == date("Y") ? "active" : ""; ?>" id="tahun<?php echo $i; ?>" data-tahun="<?php echo $i; ?>" role="tabpanel">
                    <div class="tab-base tab-stacked-left" >
                        <ul class="nav nav-tabs nav-tabs-solid nav-tabs-semester" role="tablist">
                            <?php foreach ($semester as $key=>$item){ ?>
                                <li class="nav-item" role="presentation" data-semester="<?php echo $item->id_semester; ?>">
                                    <a class="nav-link <?php echo $i == date("Y") ? (intval(ceil(intval(date("m"))/(12/count($semester)))) == ($key+1) ? "active" : "") : ($key==0 ? "active": ""); ?>" data-toggle="tab" href="#tahun<?php echo $i; ?>semester<?php echo $item->id_semester; ?>" role="tab" aria-selected="true">
                                        <span class="hidden-md-down"><?php echo $item->semester; ?></span>
                                        <b class="hidden-md-up hide"><?php echo $item->id_semester; ?></b>
                                    </a>
                                </li>
                            <?php } ?>
                        </ul>
                        <div class="tab-content">
                            <?php foreach ($semester as $key=>$item){ ?>
                                <div class="tab-pane tab-pane-semester <?php echo $i == date("Y") ? (intval(ceil(intval(date("m"))/(12/count($semester)))) == ($key+1) ? "active" : "") : ($key==0 ? "active": ""); ?>" data-semester="<?php echo $item->id_semester; ?>" id="tahun<?php echo $i; ?>semester<?php echo $item->id_semester; ?>" role="tabpanel">
                                    <table class="table table-bordered" id="tableMisi<?php echo $i; ?><?php echo $item->id_semester; ?>">
                                        <thead>
                                        <tr>
                                            <th style="vertical-align: middle" class="text-center">No</th>
                                            <th style="vertical-align: middle" class="text-center"><?php echo $lkategori ?></th>
                                            <th style="vertical-align: middle" class="text-center">Output <?php echo $lkategori?></th>
                                            <th style="vertical-align: middle" class="text-center">Satuan</th>
                                            <th style="vertical-align: middle" class="text-center">Target <?php echo $i; ?></th>
                                            <th style="vertical-align: middle" class="text-center">Target</br>Triwulan <?php echo $item->id_semester?></th>
                                            <th style="vertical-align: middle" class="text-center">Capaian</th>
                                            <th style="vertical-align: middle" class="text-center">Prosentase</th>
                                            <th></th>
                                        </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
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
                    <input type='hidden' name='id_parent'/>
                    <input type='hidden' name='tahun'/>
                    <input type='hidden' name='id_semester'/>
                    <div class="form-group">
                        <label>Indikator Kinerja</label>
                        <input class="form-control" type="text" disabled name="uraian" required="" autocomplete="off">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Target Triwulan</label>
                                <input class="form-control" type="text" name="target_renstra" required="" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Realisasi</label>
                                <input class="form-control" type="text" name="realisasi_renstra" required="" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Catatan</label>
                        <textarea class="form-control" name="catatan_realisasi" autocomplete="off"></textarea>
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