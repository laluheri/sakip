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
        <li><a href="#">Program</a></li>
        <li class="active">Data</li>
    </ol>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End breadcrumb-->
</div>

<div id="page-content">
        <input type="hidden" id="periode_mulai" value="<?php echo $visi->periode_mulai;?>">
        <input type="hidden" id="periode_selesai" value="<?php echo $visi->periode_selesai;?>">

    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">Filter Data</h3>
        </div>
        <div class="panel-body">
            <form id="formFilter">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Periode <?php echo ($kategori_unit=='pemda'?'RPJMD':'RENSTRA') ?></label>
                            <select class="form-control" name="id_renstra" id="id_renstra">
                            </select>

                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Tahun</label>
                            <select class="form-control" name="tahun" id="tahun">
                                <?php
                                if($visi) {
                                    for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                                        <option value="<?php echo $i; ?>" <?php echo $i == date("Y") ? "selected" : ""; ?>>
                                            <?php echo $i; ?>
                                        </option>
                                    <?php }
                                }else{
                                    echo '<option value="'.date("Y").'">'.date("Y").'</option>';
                                }?>
                            </select>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Perangkat Daerah (OPD/SKPD/Unit)</label>
                            <select class="form-control select2" name="id_unit" id="id_unit" <?php echo ($kategori_unit=='pemda'?'disabled':'') ?>>
                                <option selected disabled>Pilih Perangkat Daerah</option>
                                <?php
                                $id_unit = (isset($id_unit) && $id_unit?$id_unit:'P010' );
                                $id_daerah = (isset($id_daerah) && $id_daerah?$id_daerah:'1' );
                                if(isset($unit) && $unit){
                                    foreach ($unit as $item) { ?>

                                        <option value="<?php echo $item->id_unit; ?>" <?php echo (($item->id_unit == $id_unit or $item->id_unit == $id_pemda)  ? "selected" : ""); ?>>
                                            <?php echo $item->keterangan; ?>
                                        </option>
                                    <?php }
                                }?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 hide" style="display:none">
                        <div class="form-group">
                            <label>Wilayah/daerah</label>
                            <select class="form-control select2" name="id_daerah" id="id_daerah" <?php echo ($kategori_unit=='pemda'?'disabled':'') ?>>
                                <option selected disabled>Pilih Wilayah/Daerah</option>
                                <?php
                                if(isset($daerah) && $daerah){
                                    foreach ($daerah as $item) { ?>
                                        <option value="<?php echo $item->id_daerah; ?>" <?php echo $item->id_daerah == $id_daerah ? "selected" : ""; ?>>
                                            <?php echo ucwords($item->tag) . ' '. $item->daerah; ?>
                                        </option>
                                    <?php }
                                }?>
                            </select>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">Program</h3>
        </div>
        <div id="demo-custom-toolbar" class="table-toolbar-left">
            <button id="btn-tambah" class="btn btn-primary"><i class="demo-pli-plus"></i> Tambah Program</button>
        </div>
        <div class="panel-body">
            <table class="table table-bordered" id="tableMisi">
                <thead>
                    <tr>
                        <th width="1%">No</th>
                        <th>Sasaran</th>
                        <th></th>
                        <th>Program</th>
                        <th width="10%"></th>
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
                <h4 class="modal-title">Tambah Program <?php //echo $unit->keterangan; ?></h4>
            </div>
                <form>
                <div class="modal-body">
                    <input type='hidden' name='id_renstra' value="<?php echo $visi->id_renstra; ?>"/>
                    <input type="hidden" name="id_unit" value="<?php //echo $unit->id_unit;?>">
                    <input type='hidden' name='id_detail_renstra'/>
                    <input type='hidden' name='id_parent'/>
                    <input type='hidden' name='is_aktif' value="1"/>
                    <input type='hidden' name='kategori' value="PR"/>
                    <div class="form-group">
                        <label>Sasaran</label>
                        <select class="form-control select2" name="id_parent" style="width: 100%">
                            <?php foreach ($sasaran as $item) { ?>
                                <?php if($item->is_aktif == '1') { ?>
                                    <option value="<?php echo $item->id_detail_renstra; ?>"><?php echo $item->uraian; ?></option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Indikator Kinerja</label>
                        <select class="form-control select2" name="id_ik" style="width: 100%">
                            <?php foreach ($ik as $item) { ?>
                                <?php if($item->is_aktif == '1') { ?>
                                    <option value="<?php echo $item->id_detail_renstra; ?>" data-sasaran="<?php echo $item->id_parent; ?>"><?php echo $item->uraian; ?></option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>No</label>
                        <input class="form-control" type="number" name="urut" required="" autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label>Program</label>
                        <textarea class="form-control" name="uraian" required=""></textarea>
                    </div>
                    <div class="form-group">
                        <label>Nomenklatur</label>
                        <textarea class="form-control" name="definisi_operasional"></textarea>
                    </div>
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

<div class="modal" id="modalFormRenstraKinerja" role="dialog" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><i class="pci-cross pci-circle"></i></button>
                <h4 class="modal-title">Tambah Indikator <?php //echo $unit->keterangan; ?></h4>
            </div>
                <form>
                <div class="modal-body">
                    <input type='hidden' name='id_renstra' value="<?php echo $visi->id_renstra; ?>"/>
                    <input type="hidden" name="id_unit" value="<?php //echo $unit->id_unit;?>">
                    <input type='hidden' name='id_detail_renstra'/>
                    <input type='hidden' name='id_parent'/>
                    <input type='hidden' name='is_aktif' value="1"/>
                    <input type='hidden' name='kategori' value="IP"/>
                    <div class="form-group">
                        <label>Urut</label>
                        <input class="form-control" type="text" name="urut" required="" autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label>Indikator Kinerja Program</label>
                        <textarea class="form-control" name="uraian" required=""></textarea>
                    </div>
                    <div class="form-group">
                        <label>Satuan</label>
                        <select class="form-control select2" name="satuan" style="width: 100%">
                            <?php foreach ($satuan as $item) { ?>
                                <?php if($item->is_aktif == '1') { ?>
                                    <option value="<?php echo $item->satuan; ?>"><?php echo $item->uraian_satuan; ?></option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Cara Hitung / Rumus</label>
                        <textarea class="form-control summernote" name="cara_pengukuran"></textarea>
                    </div>
                    <hr style="border-top: 2px dashed #CCC;"/>
                    <div>
                        <h4>Target</h4>
                        <?php for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                            <input type='hidden' name='id_kinerja_renstra[<?php echo $i; ?>]'/>
                            <div class="form-group">
                                <label>Target <?php echo $i; ?></label>
                                <input class="form-control" type="text" name="target[<?php echo $i; ?>]" required="" autocomplete="off">
                            </div>
                        <?php } ?>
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