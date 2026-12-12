<div id="page-head">
    <div id="page-title">
        <h1 class="page-header text-overflow">Cascading Perencanaan</h1>
    </div>
    <ol class="breadcrumb">
        <li><a href="#"><i class="demo-pli-home"></i></a></li>
        <li><a href="#"><?php echo "cascading"; ?></a></li>
        <li class="active">Data</li>
    </ol>
</div>

<div id="page-content">
    <div class="panel" style="border: 1px solid #fff;">
        <div class="panel-body" style="padding-bottom: 0px">
            <form id="formFilter">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Periode Renstra</label>
                            <select class="form-control" name="id_renstra" id="id_renstra">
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
                                        <option value="<?php echo $item->id_unit; ?>" <?php echo (($item->id_unit == $id_unit or $item->id_unit == $id_pemda)  ? "selected" : ""); ?>>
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
            <div id="div-sakip" style="background: #ecf0f5;"></div>
            <div style="position: absolute; bottom: 0; right: 0; width: 100px; text-align: right;">
                <button class="btn btn-xs btn-mint btn-block btn-compact" style="margin-bottom: 5px;"><i class="fa fa-sitemap"></i> Compact</button>
                <button class="btn btn-xs btn-mint btn-block btn-swap" style="margin-bottom: 5px;"><i class="fa fa-retweet"></i> Swap</button>
                <button class="btn btn-xs btn-mint btn-block btn-expand" style="margin-bottom: 5px;"><i class="fa fa-angle-double-up"></i> Expand</button>
                <button class="btn btn-xs btn-mint btn-block btn-collapse" style="margin-bottom: 5px;"><i class="fa fa-angle-double-down"></i> Collapse</button>
                <button class="btn btn-xs btn-mint btn-block btn-export-image" style="margin-bottom: 5px;"><i class="fa fa-file-image-o"></i> Export</button>
            </div>
        </div>
    </div>
</div>