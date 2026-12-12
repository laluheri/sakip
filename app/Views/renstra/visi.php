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
        <li><a href="#">Visi</a></li>
        <li class="active">Data</li>
    </ol>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End breadcrumb-->

</div>

<div id="page-content">
    <!--<input type="hidden" id="id_unit" value="<?php /*echo $unit->id_unit;?>">
    <input type="hidden" id="id_daerah" value="<?php echo $_SESSION['user']->id_daerah;*/?>">-->
    <input type="hidden" id="unit" value="<?php //echo $unit->keterangan;?>">
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Visi</h3>
            </div>
            <div id="demo-custom-toolbar" class="table-toolbar-left">
                <button id="btn-tambah" class="btn btn-primary"><i class="demo-pli-plus"></i> Tambah Visi</button>
            </div>
            <div class="panel-body">
                <form id="formFilter" style="display: none">
                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Perangkat Daerah (OPD/SKPD/Unit)</label>
                                <select class="form-control select2" name="id_unit" id="id_unit" >
                                    <option selected disabled>Pilih Perangkat Daerah</option>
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
                <!--<div class="panel-actions panel-actions-keep">
                    <button type="button" class="btn btn-link btn-floating btn-xs panel-action icon md-plus" aria-hidden="true" id="btn-tambah"></button>
                    <button type="button" class="btn btn-link panel-action icon md-fullscreen" data-toggle="panel-fullscreen" aria-hidden="true"></button>
                </div>-->
                <table class="table" id="tableVisi">
                    <thead>
                    <tr>
                        <th>Unit</th>
                        <th>Periode</br>Mulai</th>
                        <th>Periode </br>Selesai</th>
                        <th>Visi</th>
                        <th></th>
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
                    <h4 class="modal-title">Tambah Visi <?php //echo $unit->keterangan; ?></h4>
                </div>
                <form>
                <div class="modal-body">

                    <input type='hidden' name='id_renstra'/>
                    <input type='hidden' name='id_daerah'/>
                    <input type='hidden' name='kategori' value="VS"/>
                    <input type="hidden" name="id_unit" value="P010">
                    <div class="form-group">
                        <label>Periode Rencana Strategis</label>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="number" class="form-control" name="periode_mulai" placeholder="Periode Mulai" required>
                            </div>
                            <div class="col-md-6">
                                <input type="number" class="form-control" name="periode_selesai" placeholder="Periode Selesai" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="checkbox-custom checkbox-default">
                            <input type="checkbox" id="inputIsAktif" name="is_aktif" value="1" checked="" autocomplete="off">
                            <label for="inputIsAktif">Aktif <b>(* Centang untuk mengaktifkan visi misi pada periode ini</b></label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Visi</label>
                        <textarea class="form-control summernote" name="visi" required=""></textarea>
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