<div id="page-head">

    <!--Page Title-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <div id="page-title">
        <h1 class="page-header text-overflow">Laporan Rangking Serapan Anggaran</h1>
    </div>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End page title-->


    <!--Breadcrumb-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <ol class="breadcrumb">
        <li><a href="#"><i class="demo-pli-home"></i></a></li>
        <li><a href="#">Serapan Anggaran</a></li>
        <li class="active">Data</li>
    </ol>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End breadcrumb-->
</div>

<div id="page-content">

    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">Serapan Dana OPD</h3>
        </div>
        <div class="panel-body">
            <input type="hidden" id="id_unit_hash" value="<?php echo (isset($id_unit_hash)?$id_unit_hash:''); ?>">
            <input type="hidden" id="id_pemda" value="<?php echo (isset($id_pemda)?$id_pemda:'P010');?>">
            <input type="hidden" id="id_tmp_renstra" value="<?php echo (isset($visi)&&$visi?$visi->id_renstra:'');?>">
            <input type="hidden" id="periode_mulai" value="<?php echo (isset($visi)&&$visi?$visi->periode_mulai:date('Y'));?>">
            <input type="hidden" id="periode_selesai" value="<?php echo (isset($visi)&&$visi?$visi->periode_selesai:date('Y'));?>">
            <form id="formFilter">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Periode Renstra</label>
                            <select class="form-control" name="id_renstra" id="id_renstra">
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Tahun</label>
                            <select class="form-control" name="tahun" id="tahun">
                                <?php
                                if($visi) {
                                    for ($i = $visi->periode_mulai; $i <= $visi->periode_selesai; $i++) { ?>
                                        <option value="<?php echo $i; ?>" <?php echo $i == $tahun ? "selected" : ""; ?>>
                                            <?php echo $i; ?>
                                        </option>
                                    <?php }
                                }else{
                                    echo '<option value="'.date("Y").'" ';
                                    echo '>'.date("Y").'</option>';
                                }
                                ?>
                            </select>

                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <div id="rekap-container">
        <div style="border-radius: 10px; background: #fff;">
            <div style="padding: 10px; border-bottom: 1px solid #eee">
                <div class="pull-right">
                    <select class="form-control" style="width: 400px; margin-right: 10px;" id="filter-unit"></select>
                </div>
                <h4>Rangking Serapan</h4>
            </div>
            <div class="chart" style="padding: 10px;">
            </div>
        </div>
        <br/>
        <div class="panel">
            <div class="panel-body">
                <div style="border-radius: 10px; background: #fff;">
                    <div style="padding: 10px;">
                        <table class='table table-sm'>
                            <thead>
                            <tr>
                                <th>Nama OPD</th>
                                <th>Pagu</th>
                                <th>Realisasi</th>
                                <th>Serapan</th>
                            </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


</div>
