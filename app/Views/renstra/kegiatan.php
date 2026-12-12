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
        <li><a href="#">Kegiatan</a></li>
        <li class="active">Data</li>
    </ol>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End breadcrumb-->
</div>

<div id="page-content">
    <input type="hidden" id="id_unit" value="<?php echo $unit->id_unit;?>">
    <input type="hidden" id="unit" value="<?php echo $unit->keterangan;?>">
    <input type="hidden" id="periode_mulai" value="<?php echo $visi->periode_mulai;?>">
    <input type="hidden" id="periode_selesai" value="<?php echo $visi->periode_selesai;?>">

    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">Kegiatan</h3>
        </div>
        <div id="demo-custom-toolbar" class="table-toolbar-left">
            <button id="btn-tambah" class="btn btn-primary"><i class="demo-pli-plus"></i> Tambah Kegiatan</button>
        </div>
        <div class="panel-body">
            <table class="table table-bordered" id="tableMisi">
                <thead>
                <tr>
                    <th width="1%">No</th>
                    <th></th>
                    <th>Kegiatan</th>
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
                <h4 class="modal-title">Tambah Kegiatan <?php echo $unit->keterangan; ?></h4>
            </div>
            <form>
                <div class="modal-body">
                    <input type='hidden' name='id_renstra' value="<?php echo $visi->id_renstra; ?>"/>
                    <input type="hidden" name="id_unit" value="<?php echo $unit->id_unit;?>">
                    <input type='hidden' name='id_detail_renstra'/>
                    <input type='hidden' name='is_aktif' value="1"/>
                    <input type='hidden' name='kategori' value="KG"/>
                    <div class="form-group">
                        <label>Program</label>
                        <select class="form-control select2" name="id_parent" style="width: 100%">
                            <?php foreach ($program as $item) { ?>
                                <?php if($item->is_aktif == '1') { ?>
                                    <option value="<?php echo $item->id_detail_renstra; ?>"><?php echo $item->uraian; ?></option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>No</label>
                        <input class="form-control" type="number" name="urut" required="" autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label>Kegiatan</label>
                        <textarea class="form-control" name="uraian" required=""></textarea>
                    </div>
                    <div class="form-group">
                        <label>Sasaran Kegiatan</label>
                        <textarea class="form-control" name="definisi_operasional" ></textarea>
                    </div>
                    <div class="form-group">
                        <label>Program Aktif</label>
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
                <h4 class="modal-title">Tambah Output Kegiatan <?php echo $unit->keterangan; ?></h4>
            </div>
            <form>
                <div class="modal-body">
                    <input type='hidden' name='id_renstra' value="<?php echo $visi->id_renstra; ?>"/>
                    <input type="hidden" name="id_unit" value="<?php echo $unit->id_unit;?>">
                    <input type='hidden' name='id_detail_renstra'/>
                    <input type='hidden' name='id_parent'/>
                    <input type='hidden' name='is_aktif' value="1"/>
                    <input type='hidden' name='kategori' value="IG"/>
                    <div class="form-group">
                        <label>Urut</label>
                        <input class="form-control" type="text" name="urut" required="" autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label>Output Kegiatan</label>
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
                        <textarea class="form-control summernote" name="cara_pengukuran" ></textarea>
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
