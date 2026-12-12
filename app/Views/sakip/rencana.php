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
        <li><a href="#"><?php echo (isset($kategori_unit) && $kategori_unit=='pemda'?'RPJMD':'RENSTRA') ?></a></li>
        <li class="active">Data</li>
    </ol>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End breadcrumb-->
</div>

<div id="page-content">
    <!-- <input type="hidden" id="id_unit" value="<?php /*echo $unit->id_unit;?>">
    <input type="hidden" id="id_daerah" value="<?php echo $_SESSION['user']->id_daerah;?>">
    <input type="hidden" id="unit" value="<?php echo $unit->keterangan;*/?>">-->
    <!--<input type="hidden" id="id_renstra" value="<?php //echo $visi->id_renstra;?>">-->
    <input type="hidden" id="id_tmp_renstra" value="<?php echo (isset($visi)&&$visi?$visi->id_renstra:'');?>">
    <input type="hidden" id="periode_mulai" value="<?php echo (isset($visi)&&$visi?$visi->periode_mulai:date('Y'));?>">
    <input type="hidden" id="periode_selesai" value="<?php echo (isset($visi)&&$visi?$visi->periode_selesai:date('Y'));?>">
    <input type="hidden" id="kategori" value="<?php echo (isset($kategori)?$kategori:'');?>">
    <input type="hidden" id="kategori_unit" value="<?php echo $kategori_unit;?>">
    <input type="hidden" id="id_pemda" value="<?php echo (isset($id_pemda)?$id_pemda:'P010');?>">
    <input type="hidden" id="id_tmp_unit" value="<?php echo ((isset($id_unit) && !empty($id_unit))?$id_unit:'P010');?>">
    <input type="hidden" id="kategori_indikator" value="<?php echo (isset($kategori_indikator)?$kategori_indikator:'');?>">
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
            <h3 class="panel-title">Data <?php echo ($kategori_unit=='pemda'?'RPJMD':'RENSTRA') ?></h3>
        </div>
        <div class="panel-body">
            <div id="div-sakip">
                <table class="table table-bordered" id="tableMisi">
                    <thead>
                    <tr>
                        <th width="1%">No</th>
                        <th><?php echo (isset($lkategori)?$lkategori:'');?></th>
                        <th></th>
                        <th>Indikator</th>
                        <th width="10%"></th>
                        <th width="10%"></th>
                    </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="modal" id="modalFormRenstra" role="dialog" tabindex="-1" aria-labelledby="demo-default-modal" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <!--Modal header-->
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><i class="pci-cross pci-circle"></i></button>
                <h4 class="modal-title"><span class="lbl-judul"></span> </h4>
            </div>
            <form>
                <div class="modal-body">
                    <input type="hidden" name='id_renstra' value="<?php echo (isset($visi) && $visi?$visi->id_renstra:''); ?>">
                    <input type="hidden" name="id_unit"  value="<?php echo $id_unit;?>">
                    <input type="hidden" name='id_daerah'>
                    <input type="hidden" name='id_parent'>
                    <input type="hidden" name='id_ik'>
                    <input type="hidden" name='id_rpjmd'/>
                    <input type="hidden" name='is_rpjmd'/>
                    <input type="hidden" name='kategori_unit' value="<?php echo $kategori_unit;?>"/>
                    <input type="hidden" name='kode_urut'/>
                    <input type="hidden" name='id_detail_renstra'>
                    <input type="hidden" name='kategori_pj'>
                    <input type="hidden" name='id_gp'/>
                    <input type="hidden" name='is_aktif' value="1"/>
                    <input type="hidden" name="kategori" value="<?php echo $kategori;?>">
                    <div class="form-group">
                        <label><span class="lbl-lkategori"></span></label>
                        <span class="lbl-uraian"></span>
                        <!--<select class="form-control select2" name="id_parent" style="width: 100%">

                        </select>-->
                    </div>

                    <div class="form-group">
                        <label>No</label>
                    <div class="input-group mar-btm">
                        <span class="input-group-addon"><span class="lbl-kode_urut"></span></span>
                        <input type="number" name="urut" required="" autocomplete="off" class="form-control" placeholder="Urut">
                    </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-12 uraian">
                            <label>Uraian <span class="lbl-lskategori"><?php // echo $lkategori ?></span></label>
                            <textarea class="form-control" name="uraian" required=""></textarea>
                        </div>
                        <div class="col-md-12 opd kode_unsur" style="display: none">
                            <label>Uraian <span class="lbl-lskategori"><?php //echo $lkategori ?></span>
                                <span class="text-danger">
                                    <br>* Jika pilihan uraian belum ada, silakan 
                                    melakukan setting urusan Perangkat Daerah pada menu Setting > Perangkat Daerah
                                    <br>** Sistem hanya menampilkan uraian yang belum ada pada daftar perencanaan
                                </span> 
                            </label>
                        <select class="form-control" name="kode_unsur" id="kode_unsur" style="width: 100%">

                        </select>
                        </div>
                    </div>
                    <!--<div class="form-group">
                        <label>Definisi Operasional</label>
                        <textarea class="form-control" name="definisi_operasional"></textarea>
                    </div>-->
                    <div class="form-group row pemda sasaran" style="display:none">
                        <div class="col-md-12">
                            <label>Unit Penanggung Jawab</label>
                        </div>
                        <div class="col-md-12 checkbox-custom checkbox-default">
                            <input type="checkbox" id="is_all" name="is_all" value="1" checked="" autocomplete="off">
                            <label>All <b>(* Centang untuk isian semua OPD</b></label>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control" name="id_unit_pj[]" id="id_unit_pj" style="width: 100%" multiple="multiple">
                                <?php foreach ($unit as $item) { ?>
                                    <?php if($item->is_aktif == '1') { ?>
                                        <option value="<?php echo $item->id_unit; ?>"><?php echo $item->keterangan; ?></option>
                                    <?php } ?>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-6" style="display:none">
                            <select class="form-control" name="id_daerah_pj" id="id_daerah_pj" style="width: 100%">
                                <?php foreach ($daerah as $item) { ?>
                                    <?php if($item->is_aktif == '1') { ?>
                                        <option value="<?php echo $item->id_daerah; ?>"><?php echo ucWords($item->tag) . ' '. $item->daerah; ?></option>
                                    <?php } ?>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group opds" style="display:none">
                        <label>PIC Penanggung Jawab</label>
                        <select class="form-control" name="penanggung_jawab[]" id="penanggung_jawab" style="width: 100%" multiple>

                        </select>
                    </div>
                    <div class="form-group hide">
                        <label>Aktif</label>
                        <div class="row">
                            <?php for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                                <div class="col-3 col-sm-2 col-md-1">
                                    <div class="checkbox-custom checkbox-default" style="display: inline-block;">
                                        <input type="checkbox" id="tahun<?php echo $i; ?>" name="is_aktif_periode[<?php echo $i; ?>]" value="1" autocomplete="off" checked>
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
                <h4 class="modal-title"><span class="lbl-judul"></span></h4>
            </div>
            <form>
                <div class="modal-body">
                    <input type="hidden" name='id_renstra' value="<?php echo $visi->id_renstra; ?>"/>
                    <input type="hidden" name="id_unit"  value="<?php echo $id_unit;?>">
                    <input type="hidden" name='id_daerah'/>
                    <input type="hidden" name='id_detail_renstra'/>
                    <input type="hidden" name='kategori_unit' value="<?php echo $kategori_unit;?>"/>
                    <input type="hidden" name='id_parent'/>
                    <input type="hidden" name='id_rpjmd'/>
                    <input type="hidden" name='is_rpjmd'/>
                    <input type="hidden" name='kode_urut'/>
                    <input type="hidden" name='is_indikator' value="1"/>
                    <!--<input type="hidden" name='id_ik'/>-->
                    <input type="hidden" name='kategori_pj'/>
                    <input type="hidden" name='kategori_parent_pj'/>
                    <input type="hidden" name='uraian_parent'/>
                    <input type="hidden" name='id_gp'/>
                    <input type="hidden" name='id_gpp'/>
                    <input type="hidden" name='id_ik_parent'/>
                    <input type="hidden" name='is_aktif' value="1"/>
                    <input type="hidden" name='kategori' value="<?php echo $kategori_indikator;?>"/>
                    <input type="hidden" name='kategori_parent' value="<?php echo (isset($kategori_parent) ? $kategori_parent:'');?>"/>

                    <div class="form-group">
                        <label><span class="lbl-lkategori"></span></label>
                        <span class="lbl-uraian"></span>
                    </div>

                    <!--<div class="form-group">
                        <label>Urut</label>
                        <input class="form-control" type="text" name="urut" required="" autocomplete="off">
                    </div>-->
                    <div class="form-group">
                        <label>No</label>
                        <div class="input-group mar-btm">
                            <span class="input-group-addon"><span class="lbl-kode_urut"></span></span>
                            <input type="number" name="urut" required="" autocomplete="off" class="form-control" placeholder="Urut">
                        </div>
                    </div>
                    <div class="form-group pemda sasaran well bg-gray-light" style="display:none">
                        <label class="text-black">Indikator Tujuan <small>*) Pilih indikator tujuan jika indikator sasaran berelasi dengan indikator tujuan.</small></label>
                        <select class="form-control select2" name="id_ik" id="id_ik" style="width: 100%">
                            <option value=""></option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Uraian Indikator <span class="lbl-lkategori"></span></label>
                        <textarea class="form-control" name="uraian" required=""></textarea>
                    </div>
                    <div class="form-group">
                        <label>Satuan</label>
                        <select class="form-control select2" name="satuan" style="width: 100%">
                            <?php
                            if(isset($satuan) && $satuan){
                            foreach ($satuan as $item) { ?>
                                <?php if($item->is_aktif == '1') { ?>
                                    <option value="<?php echo $item->satuan; ?>"><?php echo $item->uraian_satuan; ?></option>
                                <?php } ?>
                            <?php }
                            }?>
                        </select>
                    </div>
<!--                    <div class="form-group">-->
<!--                        <label>Formula/Rumus Hitung</label>-->
<!--                        <div class="form-control" contenteditable="true" id="formula" style="height: auto; min-height: 33px;"></div>-->
<!--                        <small class="help-block"><i class="fa fa-info-circle text-danger" style="margin-right: 5px;"></i> Gunakan <b>@</b> untuk mencari referensi</small>-->
<!--                    </div>-->
                    <div class="form-group well">
                        <label>Indikator Minimum?</label>
                        <select class="form-control" name="is_min">
                            <option value="0">Tidak</option>
                            <option value="1">Ya</option>
                        </select>
                    </div>
                    <div class="form-group well">
                        <label>Rumus Konsolidasi</label>
                        <select class="form-control" name="konsolidasi">
                            <option value="sum">Penjumlahan</option>
                            <option value="avg">Rata-rata</option>
                            <option value="last">Hasil Akhir</option>
                        </select>
                    </div>
                   <!-- <div class="form-group">
                        <label>Cara Hitung / Rumus</label>
                        <textarea class="form-control summernote" name="cara_pengukuran"></textarea>
                    </div>-->
                    <div class="form-group hide">
                        <label>Aktif</label>
                        <div class="row">
                            <?php for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                                <div class="col-3 col-sm-2 col-md-1">
                                    <div class="checkbox-custom checkbox-default" style="display: inline-block;">
                                        <input type="checkbox" id="tahun<?php echo $i; ?>" name="is_aktif_periode[<?php echo $i; ?>]" value="1" autocomplete="off" checked>
                                        <label for="tahun<?php echo $i; ?>"><?php echo $i; ?></label>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="form-group row pemda" style="display:none">
                        <div class="col-md-12">
                            <label>Unit Penanggung Jawab</label>
                        </div>
                        <div class="checkbox-custom checkbox-default">
                            <input type="checkbox" id="is_all_ik" name="is_all" value="1" checked="" autocomplete="off">
                            <label>Aktif <b>(* Centang untuk isian semua OPD</b></label>
                        </div>
                        <div class="col-md-10">
                            <select class="form-control select2" name="id_unit_pj[]" id="id_unit_pj_ik" style="width: 100%" multiple="multiple">
                                <?php foreach ($unit as $item) { ?>
                                    <?php if($item->is_aktif == '1') { ?>
                                        <option value="<?php echo $item->id_unit; ?>"><?php echo $item->keterangan; ?></option>
                                    <?php } ?>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-2" style="display:none">
                            <select class="form-control select2" name="id_daerah_pj" id="id_daerah_pj_ik" style="width: 100%">
                                <?php foreach ($daerah as $item) { ?>
                                    <?php if($item->is_aktif == '1') { ?>
                                        <option value="<?php echo $item->id_daerah; ?>"><?php echo ucWords($item->tag) . ' '. $item->daerah; ?></option>
                                    <?php } ?>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group opds" style="display:none">
                        <label>PIC Penanggung Jawab</label>
                        <select class="form-control select2" name="penanggung_jawab[]" id="penanggung_jawab_ik" style="width: 100%" multiple>

                        </select>
                    </div>
                    <hr class="targetpd opd" style="border-top: 2px dashed #CCC;"/>
                    <div class="form-group bg-light targetpd opd">
                        <label>Definisi Operasional</label>
                        <textarea class="form-control" name="definisi_operasional"></textarea>
                    </div>
                    <div class="form-group bg-light targetpd opd">
                        <label>Sasaran Strategis</label>
                        <textarea class="form-control" name="sasaran_strategis"></textarea>
                    </div>
                    <div class="form-group bg-light targetpd opd">
                        <label>Rumus Hitung</label>
                        <textarea class="form-control" name="cara_pengukuran"></textarea>
                    </div>
                    <div class="form-group bg-light targetpd opd" >
                        <label>Sumber Data</label>
                        <textarea class="form-control" name="sumber_data"></textarea>
                    </div>

                    <hr style="border-top: 2px dashed #CCC;"/>
                    <div class="row targetpd">
                        <h4>Target</h4>
                        <?php for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                            <input type="hidden" class="kinerja_renstra" name="id_kinerja_renstra[<?php echo $i; ?>]">
                            <input type='hidden' name="id_anggaran_renstra[<?php echo $i; ?>]">
                            <div class="col-md-4 ">
                                <div class="row" style="border-bottom: 1px dashed #CCC;padding-bottom:10px;">
                                    <div class="col-md-12">
                                        <label>Target <span class="text-black"><?php echo $i; ?></span></label>
                                        <input class="form-control target_renstra" type="number"  step="any" name="target[<?php echo $i; ?>]" placeholder="Kinerja" value="0">
                                    </div>
                                    <div class="col-md-4 hide">
                                        <label>Anggaran <span class="text-black"><?php echo $i; ?></span></label>
                                        <input class="form-control rupiah" type="text" name="anggaran[<?php echo $i; ?>]" value="0" placeholder="Anggaran">
                                    </div>
                                    <!--<div class="col-md-4 hide">
                                        <label>Sumber Dana <span class="text-black"><?php echo $i; ?></span></label>
                                        <input class="form-control" type="text" name="sumber_dana[<?php echo $i; ?>]"  placeholder="Sumber Dana">
                                    </div>-->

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

<div class="modal" id="modalFormVisi" role="dialog" tabindex="-1" aria-labelledby="demo-default-modal" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <!--Modal header-->
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><i class="pci-cross pci-circle"></i></button>
                <h4 class="modal-title">Tambah Visi <?php //echo $unit->keterangan; ?></h4>
            </div>
            <form>
                <div class="modal-body">
                    <input type='hidden' name='id_tmp' id="id_tmp"/>
                    <input type='hidden' name='id_renstra'/>
                    <input type='hidden' name='id_daerah'/>
                    <input type='hidden' name='kategori' value="VS"/>
                    <input type="hidden" name="id_unit" value="<?php echo $id_unit;?>">
                    <div class="form-group">
                        <label>Periode Rencana Strategis</label>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="number" class="form-control periode_renstra" name="periode_mulai" placeholder="Periode Mulai" required>
                            </div>
                            <div class="col-md-6">
                                <input type="number" class="form-control periode_renstra" name="periode_selesai" placeholder="Periode Selesai" required>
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
