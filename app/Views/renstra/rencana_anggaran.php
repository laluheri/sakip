<div id="page-head">

    <!--Page Title-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <div id="page-title">
        <h1 class="page-header text-overflow">Perencanaan</h1>
    </div>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End page title-->


    <!--Breadcrumb-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <ol class="breadcrumb">
        <li><a href="#"><i class="demo-pli-home"></i></a></li>
        <li><a href="#">Anggaran</a></li>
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

    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">Anggaran <?php echo $lkategori;?></h3>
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
            <table class="table" id="tableMisi">
                <thead>
                <tr>
                    <th rowspan="3" class="text-center" style="vertical-align: middle" width="1%">No</th>
                    <th rowspan="3" style="vertical-align: middle" width="50%"><?php echo $lkategori;?></th>
                    <th rowspan="3" class="text-center" style="vertical-align: middle"><?php echo $lkategori_indikator;?></th>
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
                        <th class="text-center">Anggaran</th>
                        <th class="text-center">Sumber</th>
                    <?php } ?>
                </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal" id="modalFormRenstraAnggaran" role="dialog" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Tambah Anggaran Program</h4>
            </div>
            <form>
                <div class="modal-body">
                    <input type='hidden' name='id_renstra' value="<?php echo $visi->id_renstra; ?>"/>
                    <input type="hidden" name="id_unit">
                    <input type='hidden' name='id_daerah'/>
                    <input type='hidden' name='id_detail_renstra'/>
                    <input type='hidden' name='id_parent'/>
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
            </form>
        </div>
    </div>
</div>
