<div id="page-head">
    <div id="page-title">
        <h1 class="page-header text-overflow">Konsep/Drafting Pohon Kinerja</h1>
    </div>
    <ol class="breadcrumb">
        <li><a href="#"><i class="demo-pli-home"></i></a></li>
        <li><a href="#"><?php echo "draft"; ?></a></li>
        <li class="active">Data</li>
    </ol>
</div>

<div id="page-content">
    <div class="panel panel-default" style="border: 1px solid #dcdcdc; box-shadow: rgba(0, 0, 0, 0.05) 0px 6px 24px 0px, rgba(0, 0, 0, 0.08) 0px 0px 0px 1px!important;">
        <div class="panel-body" style="padding-bottom: 0px">
            <form id="formFilter">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Periode Renstra</label>
                            <select class="form-control" name="id_renstra" id="draft-renstra"><?php foreach ($periode as $p): ?><option value="<?= esc($p->id_renstra,'attr') ?>" <?= $visi && $p->id_renstra === $visi->id_renstra ? 'selected' : '' ?>><?= (int)$p->periode_mulai ?> - <?= (int)$p->periode_selesai ?></option><?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Perangkat Daerah (OPD/SKPD/Unit)</label>
                            <select class="form-control select2" name="id_unit" id="id_unit">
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
            </form>
        </div>
        <div style="position: relative;">
            <div class="indikator-container table-responsive" style="background: rgba(255,255,255,1);border-radius: 5px;position: absolute;right: 0; top: 5px; max-width: 500px; width: 100%; max-height: calc(100% - 10px);"></div>
            <div id="tree-status" class="alert alert-info" role="status" style="margin:0">Memuat pohon kinerja...</div><div id="div-sakip" style="background: #ecf0f5; min-height:550px;"></div>
            <div style="position: absolute; bottom: 0; right: 10px; width: 100px; text-align: right;">
                <button type="button" class="btn btn-xs btn-mint btn-block btn-add-node mb-5" style="margin-bottom: 5px;" disabled><i class="fa fa-plus"></i> Tambah</button>

                <button type="button" class="btn btn-xs btn-mint btn-block btn-indicators" aria-pressed="true" style="margin-bottom: 5px;">Indikator: On</button>
                <button class="btn btn-xs btn-mint btn-block btn-compact" style="margin-bottom: 5px;"><i class="fa fa-sitemap"></i> Compact</button>
                <button class="btn btn-xs btn-mint btn-block btn-swap" style="margin-bottom: 5px;"><i class="fa fa-retweet"></i> Swap</button>
                <button class="btn btn-xs btn-mint btn-block btn-expand" style="margin-bottom: 5px;"><i class="fa fa-angle-double-up"></i> Expand</button>
                <button class="btn btn-xs btn-mint btn-block btn-collapse" style="margin-bottom: 5px;"><i class="fa fa-angle-double-down"></i> Collapse</button>
                <button class="btn btn-xs btn-mint btn-block btn-export-image" style="margin-bottom: 5px;"><i class="fa fa-file-image-o"></i> Export</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_add_node" aria-hidden="true" data-backdrop="static" role="dialog" style="overflow-y: auto!important">
    <div class="modal-dialog modal-simple modal-lg">
        <div class="modal-content">
            <form>
                <div class="modal-header bg-success">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                    <h4 class="modal-title text-white">Tambah Draft Pohon Kinerja</h4>
                </div>
                <div class="modal-body">
                    <?= csrf_field('draft-token') ?>
                    <input type="hidden" name="id_draft_renstra">
                    <input type="hidden" name="id_renstra">
                    <input type="hidden" name="id_unit">
                    <div class="form-group">
                        <label for="draft-parent">Induk (Parent)</label>
                        <select class="form-control" name="id_parent" id="draft-parent" required></select>
                    </div>
                    <div class="form-group">
                        <label for="draft-order">Nomor Urut</label>
                        <input id="draft-order" class="form-control" readonly placeholder="Otomatis mengikuti induk">
                    </div>
                    <div class="form-group">
                        <label>Uraian</label>
                        <textarea name="uraian" class="form-control" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Indikator</label>
                        <small class="help-block">Setiap baris menjadi indikator baru. Untuk mengubah indikator yang sudah tersimpan, klik pensil pada kotak indikator.</small>
                        <textarea hidden name="indikator"></textarea>
                        <div id="draft-indicators"></div>
                        <button type="button" class="btn btn-sm btn-mint" id="add-indicator">+ Tambah Indikator</button>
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
