<?php
?>
<div class="page-header">
    <h1 class="page-title">
        Perjanjian Kinerja - <span class="text-info">Indikator Program</span>
        <input type="hidden" id="id_unit" value="<?php echo $unit->id_unit;?>">
        <input type="hidden" id="unit" value="<?php echo $unit->keterangan;?>">
        <input type="hidden" id="periode_mulai" value="<?php echo $visi->periode_mulai;?>">
        <input type="hidden" id="periode_selesai" value="<?php echo $visi->periode_selesai;?>">
        <input type="hidden" id="periode_current" value="<?php echo date("Y");?>">
    </h1>

    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo base_url("home"); ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="#">Perjanjian Kinerja</a></li>
        <li class="breadcrumb-item active">Indikator Program</li>
    </ol>
    <div class="page-header-actions">
        <a class="btn btn-sm btn-default btn-outline btn-round" href="<?php echo defined("OFFICIAL_WEBSITE") ? OFFICIAL_WEBSITE : base_url("landing"); ?>"
           target="_blank">
            <i class="icon wb-link" aria-hidden="true"></i>
            <span class="hidden-sm-down">Official Website</span>
        </a>
        <a class="btn btn-sm btn-warning btn-outline btn-round" href="<?php echo base_url("renstra/pk/program/anggaran"); ?>">
            <i class="fa fa-mail-forward" aria-hidden="true"></i>
            <span class="hidden-sm-down">Target Anggaran Program</span>
        </a>
        <a class="btn btn-sm btn-warning btn-outline btn-round" href="<?php echo base_url("renstra/pk/kegiatan/output"); ?>">
            <i class="fa fa-mail-forward" aria-hidden="true"></i>
            <span class="hidden-sm-down">Target Output Kegiatan</span>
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

    <div class="panel nav-tabs-horizontal nav-tabs-inverse" data-plugin="tabs">
        <div class="panel-heading panel-heading-tab">
            <ul class="nav nav-tabs nav-tabs-solid nav-tabs-tahun" role="tablist">
                <?php for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                    <li class="nav-item" data-tahun="<?php echo $i; ?>">
                        <a class="nav-link <?php echo $i == date("Y") ? "active" : ""; ?>" data-toggle="tab" href="#tahun<?php echo $i; ?>"
                           aria-controls="panelTab1" role="tab" aria-expanded="true"><?php echo $i; ?></a>
                    </li>
                <?php } ?>
            </ul>
        </div>
        <div class="panel-body pt-20">
            <div class="tab-content">
                <?php for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                    <div class="tab-pane <?php echo $i == date("Y") ? "active" : ""; ?>" id="tahun<?php echo $i; ?>" data-tahun="<?php echo $i; ?>" role="tabpanel">
                        <table class="table table-bordered" id="tableMisi<?php echo $i; ?>" style="border: 2px solid #000;">
                            <thead>
                            <tr>
                                <th rowspan="2" style="vertical-align: middle" >No</th>
                                <th rowspan="2" style="vertical-align: middle" >Program</th>
                                <th rowspan="2" style="vertical-align: middle" >Indikator</th>
                                <th rowspan="2" style="vertical-align: middle" >Satuan</th>
                                <th rowspan="2" style="vertical-align: middle" >Target Renstra</th>
                                <th rowspan="2" style="vertical-align: middle" >Target RKT</th>
                                <th colspan="<?php echo count($semester); ?>" class="text-center">Target Dalam Triwulan</th>
                                <th rowspan="2" style="vertical-align: middle" class="text-center">Target PK Tahunan</th>
                            </tr>
                            <tr class="sasaran-semester">
                                <?php foreach ($semester as $item){ ?>
                                    <th data-id_semester="<?php echo $item->id_semester; ?>"><?php echo $item->semester; ?></th>
                                <?php } ?>
                            </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                <?php } ?>
            </div>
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
                    <div class="form-group">
                        <label>Target RKT</label>
                        <input class="form-control" type="text" disabled name="uraian" required="" autocomplete="off">
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Target Renstra Tahunan</label>
                                <input class="form-control" type="text" readonly name="target_renstra" required="" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Target Rencana Kinerja Tahunan</label>
                                <input class="form-control" type="text" readonly name="target_rkt" required="" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Target PK Tahunan</label>
                                <input class="form-control" type="text" name="target_pk" required="" autocomplete="off">
                            </div>
                        </div>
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

<div class="modal" id="modalFormRenstraKinerjaSemester" role="dialog" data-backdrop="static">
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
                    <input type='hidden' name='tahun'/>
                    <div class="form-group">
                        <label>Indikator Kinerja</label>
                        <input class="form-control" type="text" readonly name="uraian" required="" autocomplete="off">
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Target Renstra Tahunan</label>
                                <input class="form-control" type="text" readonly name="target_renstra" required="" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Target Rencana Kinerja Tahunan</label>
                                <input class="form-control" type="text" readonly name="target_rkt" required="" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Target PK - <b class="def-tw"></b></label>
                                <input class="form-control" type="text" name="target_pk" required="" autocomplete="off">
                            </div>
                        </div>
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