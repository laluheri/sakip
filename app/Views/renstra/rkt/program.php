<?php
?>
<div class="page-header">
    <h1 class="page-title">
        Rencana Kinerja Tahunan - <span class="text-info">Indikator Program</span>
        <input type="hidden" id="id_unit" value="<?php echo $unit->id_unit;?>">
        <input type="hidden" id="id_daerah" value="<?php echo $_SESSION['user']->id_daerah;?>">
        <input type="hidden" id="unit" value="<?php echo $unit->keterangan;?>">
        <input type="hidden" id="periode_mulai" value="<?php echo $visi->periode_mulai;?>">
        <input type="hidden" id="periode_selesai" value="<?php echo $visi->periode_selesai;?>">
        <input type="hidden" id="periode_current" value="<?php echo date("Y");?>">
    </h1>

    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo base_url("home"); ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="#">Rencana Kinerja Tahunan</a></li>
        <li class="breadcrumb-item active">Indikator Program</li>
    </ol>
    <div class="page-header-actions">
        <a class="btn btn-sm btn-default btn-outline btn-round" href="<?php echo defined("OFFICIAL_WEBSITE") ? OFFICIAL_WEBSITE : base_url("landing"); ?>"
           target="_blank">
            <i class="icon wb-link" aria-hidden="true"></i>
            <span class="hidden-sm-down">Official Website</span>
        </a>
        <a class="btn btn-sm btn-warning btn-outline btn-round" href="<?php echo base_url("renstra/rkt/program/anggaran"); ?>">
            <i class="fa fa-mail-forward" aria-hidden="true"></i>
            <span class="hidden-sm-down">Target Anggaran Program</span>
        </a>
        <a class="btn btn-sm btn-warning btn-outline btn-round" href="<?php echo base_url("renstra/rkt/kegiatan/indikator"); ?>">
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
                                <th>No</th>
                                <th>Program</th>
                                <th>Indikator</th>
                                <th>Target Renstra</th>
                                <th>Target RKT</th>
                                <th>Sebab Perubahan</th>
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
                        <label>Program</label>
                        <input class="form-control" type="text" disabled name="uraian" required="" autocomplete="off">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Target Renstra</label>
                                <input class="form-control" type="text" disabled name="target_renstra" required="" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Target RKT</label>
                                <input class="form-control" type="text" name="target_rkt" required="" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Sebab Perubahan</label>
                        <textarea class="form-control" name="sebab_perubahan" required="" placeholder="Tuliskan Sebab Perubahan Renstra disini"></textarea>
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