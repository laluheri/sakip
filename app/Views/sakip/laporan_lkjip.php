<div id="page-head">

    <!--Page Title-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <div id="page-title">
        <h1 class="page-header text-overflow">Laporan LKjIP</h1>
    </div>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End page title-->


    <!--Breadcrumb-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <ol class="breadcrumb">
        <li><a href="#"><i class="demo-pli-home"></i></a></li>
        <li><a href="#">LKJIP</a></li>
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
<!--    <input type="hidden" id="kategori_unit" value="--><?php //echo $kategori_unit;?><!--">-->
    <input type="hidden" id="id_pemda" value="<?php echo (isset($id_pemda)?$id_pemda:'P010');?>">
    <input type="hidden" id="id_tmp_unit" value="<?php echo ((isset($id_unit) && !empty($id_unit))?$id_unit:'P010');?>">
    <input type="hidden" id="kategori_indikator" value="<?php echo (isset($kategori_indikator)?$kategori_indikator:'');?>">
    <div id="semester" style="display: none;"><?php echo (isset($semester)?json_encode($semester):''); ?></div>

    <div class="panel">
        <form id="formFilter">
            <div class="panel-heading">
                <h3 class="panel-title">Filter Data</h3>
            </div>

            <div class="panel-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Periode Renstra</label>
                            <select class="form-control" name="id_renstra" id="lkjip_renstra" required>
                                <?php foreach ($periode as $item) { ?>
                                <option value="<?= esc($item->id_renstra) ?>" data-start="<?= (int)$item->periode_mulai ?>" data-end="<?= (int)$item->periode_selesai ?>" <?= $visi && $item->id_renstra === $visi->id_renstra ? 'selected' : '' ?>><?= (int)$item->periode_mulai ?> - <?= (int)$item->periode_selesai ?></option>
                                <?php } ?>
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

                    <div class="col-md-8">
                        <div class="">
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
                    <div class="col-md-4 hide">
                        <div>
                            <label>Wilayah/daerah</label>
                            <select class="form-control select2" name="id_daerah" id="id_daerah">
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
            </div>

            <div class="panel-footer">
                <button type="submit" id="lkjip-generate" class="btn btn-primary">Generate</button>
                <span id="lkjip-loading" class="lkjip-loading" role="status" aria-live="polite" hidden>
                    <span class="lkjip-spinner" aria-hidden="true"></span>
                    <span id="lkjip-loading-label">Sedang generate laporan...</span>
                    <span id="lkjip-elapsed" aria-hidden="true"></span>
                </span>
            </div>
        </form>

        <div id="doc_container" style="position: relative;">
        </div>
    </div>
</div>

<style>
    .lkjip-viewer { width: 100%; border: 1px solid #d8dde3; background: #eef0f3; }
    .lkjip-viewer-toolbar { min-height: 44px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; padding: 7px 12px; background: #f9fafb; border-bottom: 1px solid #d8dde3; }
    .lkjip-viewer-filename { color: #344050; font-weight: 600; overflow-wrap: anywhere; }
    .lkjip-preview { width: 100%; height: 800px; overflow: auto; background: #e8edf1; }
    .lkjip-loading { display: inline-flex; align-items: center; gap: 8px; margin-left: 12px; color: #276595; font-weight: 600; vertical-align: middle; }
    .lkjip-loading[hidden] { display: none !important; }
    .lkjip-spinner { display: inline-block; width: 20px; height: 20px; border: 3px solid rgba(39,101,149,.2); border-top-color: #276595; border-radius: 50%; animation: lkjip-spin .8s linear infinite; flex-shrink: 0; }
    #lkjip-elapsed { font-weight: normal; font-variant-numeric: tabular-nums; }
    @keyframes lkjip-spin { to { transform: rotate(360deg); } }
    @media (prefers-reduced-motion: reduce) { .lkjip-spinner { animation: none; } }
    .lkjip-viewer { background:#e9edf2; border-radius:6px; overflow:hidden; }
    .lkjip-viewer-toolbar { background:#f8fafc; padding:10px 14px; gap:10px; }
    .lkjip-file-info,.lkjip-viewer-actions { display:flex; align-items:center; gap:9px; flex-wrap:wrap; }
    .lkjip-word-icon { background:#185abd;color:white;width:32px;height:32px;border-radius:4px;display:grid;place-items:center;font-size:18px;font-weight:bold; }
    .lkjip-file-info small { display:block;color:#667789;font-size:11px; }
    .lkjip-viewer-filename { max-width:420px;display:block;font-size:13px; }
    .lkjip-preview { background:#e5e7ec; height: min(800px, 75vh); min-height:420px; overflow:auto; }
    .lkjip-preview .lkjip-docx-wrapper { background:transparent!important; min-width:max-content; padding:18px!important; }
    .lkjip-preview section.lkjip-docx { box-shadow:0 2px 7px #0003!important; }
    .lkjip-viewer-footer { display:flex;align-items:center;gap:8px;padding:9px 12px;background:#f8fafc;border-top:1px solid #d8dde3;flex-wrap:wrap;font-size:12px;color:#334155; }
    .lkjip-footer-spacer { flex:1; }
    .lkjip-viewer:fullscreen,.lkjip-expanded { display:flex;flex-direction:column; }
    .lkjip-viewer:fullscreen .lkjip-preview,.lkjip-expanded .lkjip-preview { flex:1; height:auto;min-height:0; }
    .lkjip-expanded { position:fixed;inset:0;z-index:9999; }
</style>
