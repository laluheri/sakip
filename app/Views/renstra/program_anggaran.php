<?php
?>
<div class="page-header">
    <h1 class="page-title">
        Rencana Kinerja - <span class="text-info">Anggaran Program</span>
        <input type="hidden" id="id_unit" value="<?php echo $unit->id_unit;?>">
        <input type="hidden" id="unit" value="<?php echo $unit->keterangan;?>">
        <input type="hidden" id="periode_mulai" value="<?php echo $visi->periode_mulai;?>">
        <input type="hidden" id="periode_selesai" value="<?php echo $visi->periode_selesai;?>">
    </h1>

    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo base_url("home"); ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="#">Rencana Strategis</a></li>
        <li class="breadcrumb-item active">Anggaran Program</li>
    </ol>
    <div class="page-header-actions">
        <a class="btn btn-sm btn-default btn-outline btn-round" href="<?php echo defined("OFFICIAL_WEBSITE") ? OFFICIAL_WEBSITE : base_url("landing"); ?>"
           target="_blank">
            <i class="icon wb-link" aria-hidden="true"></i>
            <span class="hidden-sm-down">Official Website</span>
        </a>
        <a class="btn btn-sm btn-warning btn-outline btn-round" href="<?php echo base_url("renstra/program"); ?>">
            <i class="fa fa-mail-reply" aria-hidden="true"></i>
            <span class="hidden-sm-down">Program</span>
        </a>
        <a class="btn btn-sm btn-warning btn-outline btn-round" href="<?php echo base_url("renstra/kegiatan"); ?>">
            <i class="fa fa-mail-forward" aria-hidden="true"></i>
            <span class="hidden-sm-down">Kegiatan</span>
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

    <div class="panel panel-bordered panel-primary">
        <div class="panel-heading">
            <h3 class="panel-title">
                Anggaran Program
            </h3>
            <div class="panel-actions panel-actions-keep">
                <button type="button" class="btn btn-link btn-floating btn-xs panel-action icon md-plus" aria-hidden="true" id="btn-tambah"></button>
                <button type="button" class="btn btn-link panel-action icon md-fullscreen" data-toggle="panel-fullscreen" aria-hidden="true"></button>
            </div>
        </div>
        <div class="panel-body">
            <table class="table table-bordered" id="tableMisi" style="border: 2px solid #000;">
                <thead>
                <tr>
                    <th rowspan="3" class="text-center" style="vertical-align: middle">No</th>
                    <th rowspan="3" style="vertical-align: middle">Sasaran</th>
                    <th rowspan="3" class="text-center" style="vertical-align: middle">Program</th>
                    <th colspan="<?php echo ($visi->periode_selesai-$visi->periode_mulai+1)*2; ?>" class="text-center" style="vertical-align: middle">Anggaran</th>
                    <th rowspan="3" class="text-center"></th>
                </tr>
                <tr>
                    <?php for($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                        <th colspan="2" class="text-center"><?php echo $i; ?></th>
                    <?php } ?>
                </tr>
                <tr>
                    <?php for($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                        <th class="text-center">Sumber</th>
                        <th class="text-center">Anggaran</th>
                    <?php } ?>
                </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal" id="modalFormRenstraAnggaran" role="dialog" data-backdrop="static">
    <form>
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title">Tambah Anggaran Program</h4>
                </div>
                <div class="modal-body">
                    <input type='hidden' name='id_detail_renstra'/>
                    <input type='hidden' name='is_aktif' value="1"/>
                    <?php for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                        <input type='hidden' name='id_anggaran_renstra[<?php echo $i; ?>]'/>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-8">
                                    <label>Anggaran <?php echo $i; ?></label>
                                    <input class="form-control rupiah" type="text" name="anggaran[<?php echo $i; ?>]" required="" autocomplete="off" placeholder="Anggaran dalam Rupiah">
                                </div>
                                <div class="col-md-4">
                                    <label>Sumber Dana <?php echo $i; ?></label>
                                    <input class="form-control" type="text" name="sumber_dana[<?php echo $i; ?>]" required="" autocomplete="off" placeholder="Sumber Dana Anggaran">
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>
    </form>
</div>
