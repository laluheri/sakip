<div id="page-head">

    <!--Page Title-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <div id="page-title">
        <h1 class="page-header text-overflow">Master Unit</h1>
    </div>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End page title-->


    <!--Breadcrumb-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <ol class="breadcrumb">
        <li><a href="#"><i class="demo-pli-home"></i></a></li>
        <li><a href="#">Unit</a></li>
        <li class="active">Data</li>
    </ol>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End breadcrumb-->
</div>

<div id="page-content">
    <div class="panel page-form" style="display:none">
        <div class="panel-heading">
            <h3 class="panel-title">Form Unit</h3>
        </div>
        <!--<div id="demo-custom-toolbar" class="table-toolbar-left">
            <button id="btn-tambah-visi" class="btn btn-primary"><i class="demo-pli-plus"></i> Tambah Visi</button>
        </div>-->
        <div class="panel-body div-frmunit">
            <div class="row">
                <?php  echo view('module/unit/frmunit') ?>
            </div>
        </div>
    </div>
    <div class="panel page-content">
        <div class="panel-heading">
            <h3 class="panel-title"><?php echo $label ?></h3>
        </div>
        <div class="panel-body div-unit">
            <div class="table-responsive-sm mt-4">
                <input type="hidden" id="tag" value="<?php echo (isset($tag)?$tag:'opd') ?>">
                <button class="btn btn-primary" type="button" id="btnTambahUnitKerja">Tambah Unit Kerja</button>
                <table id="unit-datatable" class="table table-striped table-centered mb-0">
                    <thead>
                    <tr>
                        <!--<th>Kategori</th>-->
                        <th>Kode</th>
                        <th>Unit</th>
                        <th>Status</th>
                        <th>Bidang Urusan</th>
                        <th>Act</th>
                    </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>


