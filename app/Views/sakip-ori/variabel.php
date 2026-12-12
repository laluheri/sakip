<div id="page-head">
    <div id="page-title">
        <h1 class="page-header text-overflow">Master Variabel</h1>
    </div>
    <ol class="breadcrumb">
        <li><a href="#"><i class="demo-pli-home"></i></a></li>
        <li><a href="#">Variabel</a></li>
        <li class="active">Data</li>
    </ol>
</div>

<div id="page-content">

    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">Master Variabel</h3>
        </div>

        <div class="panel-body">
            <div class="row" style="margin-bottom: 10px;">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Perangkat Daerah (OPD/SKPD/Unit)</label>
                        <select class="form-control select2" name="filter_unit">
                            <option selected disabled>Pilih Perangkat Daerah</option>
                            <?php
                            $id_unit = (isset($id_unit) && $id_unit?$id_unit:'P010' );
                            $id_daerah = (isset($id_daerah) && $id_daerah?$id_daerah:'1' );
                            if(isset($unit) && $unit){
                                foreach ($unit as $item) { ?>
                                    <option value="<?php echo $item->id_unit; ?>" <?php echo (($item->id_unit == $id_unit)  ? "selected" : ""); ?>>
                                        <?php echo $item->keterangan; ?>
                                    </option>
                                <?php }
                            }?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <label>Tahun</label>
                    <select class="form-control" name="filter_tahun">
                        <?php for ($i=date("Y")+1; $i>=2021; $i--){ ?>
                            <option value="<?php echo $i; ?>" <?php echo date("Y") == $i ? "selected" : ""?>><?php echo $i; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-2 col-md-offset-2 text-right">
                    <button id="btn-tambah" class="btn btn-primary"><i class="demo-pli-plus"></i> Tambah Variabel</button>
                </div>
            </div>

            <table class="table table-bordered" style="width: 100%!important;" id="tableVariabel">
                <thead>
                    <tr>
                        <th rowspan="2">No</th>
                        <th rowspan="2">Variabel</th>
                        <th rowspan="2">Program</th>
                        <th rowspan="2">Satuan</th>
                        <th rowspan="2">Unit</th>
                        <th colspan="2">Tahunan</th>
                        <th colspan="2">TW1</th>
                        <th colspan="2">TW2</th>
                        <th colspan="2">TW3</th>
                        <th colspan="2">TW4</th>
                    </tr>
                    <tr>
                        <th>Target</th>
                        <th>Realisasi</th>
                        <th>Target</th>
                        <th>Realisasi</th>
                        <th>Target</th>
                        <th>Realisasi</th>
                        <th>Target</th>
                        <th>Realisasi</th>
                        <th>Target</th>
                        <th>Realisasi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
            <div><code>Sift</code> + <code>Scroll</code> untuk horizontal scroll</div>
        </div>
    </div>
</div>

<div class="modal" id="modalFormRenstraVariabel" role="dialog" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><i class="pci-cross pci-circle"></i></button>
                <h4 class="modal-title"><span class="lbl-judul"></span></h4>
            </div>
            <form>
                <div class="modal-body">
                    <input type="hidden" name='id_variabel'/>

                    <div class="form-group">
                        <label>Uraian Variabel</label>
                        <input type="text" name="variabel" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Kode Singkat Variabel <small><code>(* Tanpa Spasi</code></small></label>
                        <input type="text" name="kode" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Unit Kerja</label>
                        <div class="form-group">
                            <label>Perangkat Daerah (OPD/SKPD/Unit)</label>
                            <select class="form-control select2" style="width: 100%!important;" name="id_unit" id="id_unit">
                                <option selected disabled>Pilih Perangkat Daerah</option>
                                <?php
                                $id_unit = (isset($id_unit) && $id_unit?$id_unit:'P010' );
                                $id_daerah = (isset($id_daerah) && $id_daerah?$id_daerah:'1' );
                                if(isset($unit) && $unit){
                                    foreach ($unit as $item) { ?>
                                        <option value="<?php echo $item->id_unit; ?>" <?php echo (($item->id_unit == $id_unit)  ? "selected" : ""); ?>>
                                            <?php echo $item->keterangan; ?>
                                        </option>
                                    <?php }
                                }?>
                            </select>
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

<div class="modal" id="modalFormRenstraTarget" role="dialog" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><i class="pci-cross pci-circle"></i></button>
                <h4 class="modal-title"><span class="lbl-judul"></span></h4>
            </div>
            <form>
                <div class="modal-body">
                    <input type="hidden" name='id_variabel_target'/>
                    <input type="hidden" name='id_variabel'/>
                    <input type="hidden" name='tahun'/>
                    <input type="hidden" name='id_semester'/>
                    <input type="hidden" name='bulan'/>

                    <div class="form-group">
                        <label>Target</label>
                        <input type="number" name="target" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Realisasi</label>
                        <input type="number" name="realisasi" class="form-control" required>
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