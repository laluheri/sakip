<div id="page-head">

    <!--Page Title-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <div id="page-title">
        <h1 class="page-header text-overflow"><?php echo $judul?></h1>
    </div>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End page title-->


    <!--Breadcrumb-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <ol class="breadcrumb">
        <li><a href="#"><i class="demo-pli-home"></i></a></li>
        <li><a href="#"><?php echo ($kategori_unit=='pemda'?'RPJMD':'RENSTRA') ?></a></li>
        <li class="active">Data</li>
    </ol>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End breadcrumb-->
</div>

<div id="page-content">
    <input type="hidden" id="id_tmp_unit" value="<?php echo ((isset($id_unit) && !empty($id_unit))?$id_unit:'P010');?>">
    <input type="hidden" id="id_tmp_renstra" value="<?php echo $visi->id_renstra;?>">
    <input type="hidden" id="periode_mulai" value="<?php echo $visi->periode_mulai;?>">
    <input type="hidden" id="periode_selesai" value="<?php echo $visi->periode_selesai;?>">
    <input type="hidden" id="kategori_unit" value="<?php echo $kategori_unit;?>">
    <input type="hidden" id="id_pemda" value="<?php echo $id_pemda;?>">
    <div id="semester" style="display: none;"><?php echo (isset($semester)?json_encode($semester):''); ?></div>

    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">Filter Data</h3>
        </div>
        <!--<div id="demo-custom-toolbar" class="table-toolbar-left">
            <button id="btn-tambah-visi" class="btn btn-primary"><i class="demo-pli-plus"></i> Tambah Visi</button>
        </div>-->
        <div class="panel-body">
            <form id="formFilter">
                <div class="row">
                   <!-- <div class="col-md-4">
                        <div class="form-group">
                            <label>Tahun</label>
                            <select class="form-control" name="tahun" id="tahun">
                                <?php
                               /* if($visi) {
                                    for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                                        <option value="<?php echo $i; ?>" <?php echo $i == date("Y") ? "selected" : ""; ?>>
                                            <?php echo $i; ?>
                                        </option>
                                    <?php }
                                }else{
                                    echo '<option value="'.date("Y").'">'.date("Y").'</option>';
                                }*/?>
                            </select>

                        </div>
                    </div>-->
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Periode <?php echo ($kategori_unit=='pemda'?'RPJMD':'RENSTRA') ?></label>
                            <select class="form-control" name="periode_renstra" onchange="redirect(this.value)">
                                <?php foreach ($periode as $item) { ?>
                                    <option value="<?php echo base_url('sakip/'.$ncont.'/'.$cat.'/'.$kategori_unit.'/'.$item->id_renstra)?>" <?php echo ($item->id_renstra==$visi->id_renstra  ? "selected" : ""); ?> >
                                        <?php echo $item->periode_mulai.' - '.$item->periode_selesai; ?>
                                    </option>
                                <?php } ?>
                            </select>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Perangkat Daerah (OPD/SKPD/Unit)</label>
                            <select class="form-control select2" name="id_unit" id="id_unit" <?php echo ($kategori_unit=='pemda'?'disabled':'') ?>>
                                <option selected disabled>Pilih Perangkat Daerah</option>
                                <?php foreach ($unit as $item) { ?>
                                    <option value="<?php echo $item->id_unit; ?>" <?php echo (($item->id_unit == $id_unit or $item->id_unit == $id_pemda)  ? "selected" : ""); ?>>
                                        <?php echo $item->keterangan; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 hide" style="display:none">
                        <div class="form-group">
                            <label>Wilayah/daerah</label>
                            <select class="form-control select2" name="id_daerah" id="id_daerah" <?php echo ($kategori_unit=='pemda'?'disabled':'') ?>>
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
        </div>
    </div>
    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">Target & Realisasi <?php echo ($kategori_unit=='pemda'?'RPJMD':'RENSTRA') ?></h3>
        </div>
        <div class="panel-body">
            <div id="div-sakip"></div>
        </div>
    </div>
</div>

<div class="modal" id="modalFormRenstraKinerja" role="dialog" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><i class="pci-cross pci-circle"></i></button>
                <h4 class="modal-title"><span class="lbl-judul"></span></h4>
            </div>
            <form>
                <div class="modal-body">
                    <input type="hidden" name='id_renstra' value="<?php echo $visi->id_renstra; ?>"/>
                    <input type="hidden" name="id_unit" value="<?php echo $id_unit;?>">
                    <input type="hidden" name='id_daerah'/>
                    <input type="hidden" name='urut'/>
                    <input type="hidden" name='kode_urut'/>
                    <input type="hidden" name='konsolidasi'/>
                    <input type="hidden" name='id_detail_renstra'/>
                    <div class="form-group">
                        <label>Uraian Indikator <span class="lbl-lkategori"></span></label>
                        <span class="lbl-uraian"></span>
                    </div>
                    <div class="form-group">
                        <label>Satuan</label>
                        <span class="lbl-satuan"></span>
                    </div>

                    <hr style="border-top: 2px dashed #CCC;"/>
                    <div class="row">
                        <h4>Capaian</h4>
                        <?php for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                            <input type="hidden" name="id_kinerja_renstra[<?php echo $i; ?>]">
                            <input type='hidden' name="id_anggaran_renstra[<?php echo $i; ?>]">
                            <div class="col-md-12 ">
                                <div class="row" style="border-bottom: 1px dashed #CCC;padding-bottom:10px;">
                                    <div class="col-md-5">
                                        <label>Target <span class="text-black"><?php echo $i; ?></span></label>
                                        <input class="form-control" type="number"  step="any" name="target[<?php echo $i; ?>]" required="" autocomplete="off" placeholder="Target">
                                    </div>
                                    <div class="col-md-5">
                                        <label>Realisasi <span class="text-black"><?php echo $i; ?></span></label>
                                        <input class="form-control" type="number"  step="any" name="realisasi[<?php echo $i; ?>]"  autocomplete="off" placeholder="Realisasi">
                                    </div>

                                </div>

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