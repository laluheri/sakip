<?php
?>
<div class="page-header">
    <h1 class="page-title">
        Capaian - <span class="text-info">Indikator Kinerja</span>
        <input type="hidden" id="id_unit" value="<?php echo $unit->id_unit;?>">
        <input type="hidden" id="unit" value="<?php echo $unit->keterangan;?>">
        <input type="hidden" id="periode_mulai" value="<?php echo $visi->periode_mulai;?>">
        <input type="hidden" id="periode_selesai" value="<?php echo $visi->periode_selesai;?>">
        <input type="hidden" id="periode_current" value="<?php echo date("Y");?>">
        <input type="hidden" id="semester_current" value="<?php echo intval(ceil(intval(date("m"))/(12/count($semester)))); ?>">
    </h1>

    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo base_url("home"); ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="#">Capaian</a></li>
        <li class="breadcrumb-item active">Indikator Kinerja</li>
    </ol>
    <div class="page-header-actions">
        <a class="btn btn-sm btn-default btn-outline btn-round" href="<?php echo defined("OFFICIAL_WEBSITE") ? OFFICIAL_WEBSITE : base_url("landing"); ?>"
           target="_blank">
            <i class="icon wb-link" aria-hidden="true"></i>
            <span class="hidden-sm-down">Official Website</span>
        </a>
    </div>
</div>

<div class="page-content">
    <div role="alert" class="alert dark alert-warning alert-dismissible">
        <button aria-label="Close" data-dismiss="alert" class="close" type="button">
            <span aria-hidden="true">×</span>
        </button>
        <h4 class="text-dark">Periode <?php echo $visi->periode_mulai . " - " . $visi->periode_selesai; ?></h4>
        <div class="row">
            <div class="col-md-6">
                <h4 class="text-dark">Visi:</h4>
                <div class="text-dark"><?php echo $visi->uraian; ?></div>
            </div>
            <div class="col-md-6">
                <h4 class="text-dark">Misi:</h4>
                <div class="text-dark">
                    <ol>
                        <?php foreach ($misi as $item) { ?>
                            <li><?php echo $item->uraian; ?></li>
                        <?php } ?>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="panel panel-transparent nav-tabs-horizontal nav-tabs-inverse" data-plugin="tabs">
        <div class="panel-heading panel-heading-tab">
            <ul class="nav nav-tabs nav-tabs-solid nav-tabs-tahun" role="tablist">
                <?php for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                    <li class="nav-item" data-tahun="<?php echo $i; ?>">
                        <a class="nav-link <?php echo $i == date("Y") ? "active" : ""; ?>" data-toggle="tab" href="#tahun<?php echo $i; ?>"
                           aria-selected="true"><?php echo $i; ?></a>
                    </li>
                <?php } ?>
            </ul>
        </div>
        <div class="tab-content bg-transparent">
            <?php for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                <div class="tab-pane tab-pane-tahun <?php echo $i == date("Y") ? "active" : ""; ?>" id="tahun<?php echo $i; ?>" data-tahun="<?php echo $i; ?>" role="tabpanel">
                    <div class="nav-tabs-vertical nav-tabs-inverse">
                        <ul class="nav nav-tabs nav-tabs-solid nav-tabs-semester" role="tablist">
                            <?php foreach ($semester as $key=>$item){ ?>
                                <li class="nav-item" role="presentation" data-semester="<?php echo $item->id_semester; ?>">
                                    <a class="nav-link <?php echo $i == date("Y") ? (intval(ceil(intval(date("m"))/(12/count($semester)))) == ($key+1) ? "active" : "") : ($key==0 ? "active": ""); ?>" data-toggle="tab" href="#tahun<?php echo $i; ?>semester<?php echo $item->id_semester; ?>" role="tab" aria-selected="true">
                                        <span class="hidden-md-down"><?php echo $item->semester; ?></span>
                                        <b class="hidden-md-up"><?php echo $item->id_semester; ?></b>
                                    </a>
                                </li>
                            <?php } ?>
                        </ul>
                        <div class="tab-content">
                            <?php foreach ($semester as $key=>$item){ ?>
                                <div class="tab-pane tab-pane-semester <?php echo $i == date("Y") ? (intval(ceil(intval(date("m"))/(12/count($semester)))) == ($key+1) ? "active" : "") : ($key==0 ? "active": ""); ?>" data-semester="<?php echo $item->id_semester; ?>" id="tahun<?php echo $i; ?>semester<?php echo $item->id_semester; ?>" role="tabpanel">
                                    <table class="table table-bordered" id="tableMisi<?php echo $i; ?><?php echo $item->id_semester; ?>" style="border: 2px solid #000;">
                                        <thead>
                                        <tr>
                                            <th style="vertical-align: middle" class="text-center">No</th>
                                            <th style="vertical-align: middle" class="text-center">Sasaran</th>
                                            <th style="vertical-align: middle" class="text-center">Indikator</th>
                                            <th style="vertical-align: middle" class="text-center">Satuan</th>
                                            <th style="vertical-align: middle" class="text-center">IKU</th>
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
    <form>
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title"></h4>
                </div>
                <div class="modal-body">
                    <input type='hidden' name='id_detail_renstra'/>
                    <input type='hidden' name='id_kinerja_renstra'/>
                    <input type='hidden' name='id_parent'/>
                    <input type='hidden' name='id_semester'/>
                    <div class="form-group">
                        <label>Indikator Kinerja</label>
                        <input class="form-control" type="text" disabled name="uraian" required="" autocomplete="off">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Target Triwulan</label>
                                <input class="form-control" type="text"  name="target_renstra" required="" autocomplete="off">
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
            </div>
        </div>
    </form>
</div>