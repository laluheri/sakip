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
        <li><a href="#">Misi</a></li>
        <li class="active">Data</li>
    </ol>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End breadcrumb-->

</div>

<div id="page-content">
    <!--<input type="hidden" id="id_unit" value="<?php // $unit->id_unit;?>">
    <input type="hidden" id="id_daerah" value="<?php //echo $_SESSION['user']->id_daerah;?>">-->
    <input type="hidden" id="unit" value="<?php echo $unit->keterangan;?>">
    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">Misi</h3>
        </div>
        <div id="demo-custom-toolbar" class="table-toolbar-left">
            <button id="btn-tambah" class="btn btn-primary"><i class="demo-pli-plus"></i> Tambah Misi</button>
        </div>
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
                    <th width="1%">No</th>
                    <th>Visi</th>
                    <th width="20%">Aktif</th>
                    <th>Misi</th>
                    <th width="1%"></th>
                </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

    </div>
</div>

<div class="modal" id="modalFormRenstra" role="dialog" tabindex="-1" aria-labelledby="demo-default-modal" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <!--Modal header-->
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><i class="pci-cross pci-circle"></i></button>
                <h4 class="modal-title">Tambah Misi <?php echo $unit->keterangan; ?></h4>
            </div>
            <form>
                <div class="modal-body">
                    <input type='hidden' name='id_renstra' value="<?php echo $visi->id_renstra; ?>"/>
                    <input type='hidden' name='id_parent' value="<?php echo $visi->id_detail_renstra; ?>"/>
                    <input type="hidden" name="id_unit" value="<?php //echo $unit->id_unit;?>">
                    <input type='hidden' name='id_daerah'/>
                    <input type="hidden" name="is_aktif" value="1">
                    <input type='hidden' name='id_detail_renstra'/>
                    <input type='hidden' name='kategori' value="MS"/>
                    <div class="form-group">
                        <label>No</label>
                        <input class="form-control" type="number" name="urut" required="" autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label>Misi</label>
                        <textarea class="form-control" name="misi" required=""></textarea>
                    </div>
                    <!--<div class="form-group">
                        <div class="checkbox-custom checkbox-default">
                            <input type="checkbox" id="inputIsAktif" name="is_aktif" value="1" checked="" autocomplete="off">
                            <label for="inputIsAktif">Aktif <b>(* Centang untuk mengaktifkan visi misi pada periode ini</b></label>
                        </div>
                    </div>-->
                    <div class="form-group">
                        <label>Aktif</label>
                        <div class="row">
                            <?php for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                                <div class="col-3 col-sm-2 col-md-1">
                                    <div class="checkbox-custom checkbox-default" style="display: inline-block;">
                                        <input type="checkbox" id="tahun<?php echo $i; ?>" name="is_aktif_periode[<?php echo $i; ?>]" value="1" autocomplete="off">
                                        <label for="tahun<?php echo $i; ?>"><?php echo $i; ?></label>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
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
