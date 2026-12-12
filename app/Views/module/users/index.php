<div id="page-head">

    <!--Page Title-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <div id="page-title">
        <h1 class="page-header text-overflow">Master users</h1>
    </div>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End page title-->


    <!--Breadcrumb-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <ol class="breadcrumb">
        <li><a href="#"><i class="demo-pli-home"></i></a></li>
        <li><a href="#">Pengguna</a></li>
        <li class="active">Data</li>
    </ol>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End breadcrumb-->
</div>

<div id="page-content">
    <div class="panel page-form" style="display:none">
        <div class="panel-heading">
            <h3 class="panel-title">Form Pengguna</h3>
        </div>
        <!--<div id="demo-custom-toolbar" class="table-toolbar-left">
            <button id="btn-tambah-visi" class="btn btn-primary"><i class="demo-pli-plus"></i> Tambah Visi</button>
        </div>-->
        <div class="panel-body div-frmusers">
            <div class="row">
                <?php  echo view('module/users/frmusers') ?>
            </div>
        </div>
    </div>
    <div class="panel page-content">
        <div class="panel-heading">
            <h3 class="panel-title"><?php //echo $label ?></h3>
        </div>
        <div class="panel-body div-users">
            <div class="table-responsive-sm mt-4">
                <input type="hidden" id="tag" value="<?php echo (isset($tag)?$tag:'opd') ?>">
                <table id="users-datatable" class="table table-striped table-centered mb-0">
                    <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Unit</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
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


