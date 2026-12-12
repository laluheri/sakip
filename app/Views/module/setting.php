<div id="page-head">

    <!--Page Title-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <div id="page-title">
        <h1 class="page-header text-overflow">Setting Penjadwalan Pengisian Data</h1>
    </div>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End page title-->


    <!--Breadcrumb-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <ol class="breadcrumb">
        <li><a href="#"><i class="demo-pli-home"></i></a></li>
        <li><a href="#">Setting Pengisian Data</a></li>
        <li class="active">Data</li>
    </ol>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End breadcrumb-->
</div>

<div id="page-content">
    <div class="panel page-form">
        <div class="panel-heading">
            <h3 class="panel-title">Form Setting Pengisian Perencanaan</h3>
        </div>
        <!--<div id="demo-custom-toolbar" class="table-toolbar-left">
            <button id="btn-tambah-visi" class="btn btn-primary"><i class="demo-pli-plus"></i> Tambah Visi</button>
        </div>-->
        <div class="panel-body div-frmusers">
            <div class="row">
                <div class="col-md-12">
                    <form id="frmsetting" method="post">
                        <div class="row">
                            <div class="col-md-12">
                                <h6 class="card-subtitle">Silakan lengkapi informasi tanggal aktif pengisian perencanaan.</h6>
                                <br>
                            </div>
                            <div class="col-md-12">
                                <input type="hidden" name="is_aktif" value="1">
                                <input type="hidden" name="tag" value="renstra">

                                <div class="form-group">
                                    <label>Tanggal Mulai <small><em>Note: jadwal mulai pengisian</em></small></label>
                                    <div class="controls">
                                        <input type="date" class="form-control" id="tgl_mulai" name="tgl_mulai" value="<?php echo $setting[0]->tgl_mulai;?>" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Tanggal Selesai <small><em>Note: jadwal akhir pengisian</em></small></label>
                                    <div class="controls">
                                        <input type="date" class="form-control" id="tgl_selesai" name="tgl_selesai" value="<?php echo $setting[0]->tgl_selesai;?>" required>
                                    </div>
                                </div>

                                <div class="pull-right">

                                    <button type="submit" class="btn btn-primary btn-cons btn-setting">Simpan</button>
                                </div>

                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="panel page-form">
        <div class="panel-heading">
            <h3 class="panel-title">Form Setting Pengisian Realisasi Kinerja</h3>
        </div>
        <!--<div id="demo-custom-toolbar" class="table-toolbar-left">
            <button id="btn-tambah-visi" class="btn btn-primary"><i class="demo-pli-plus"></i> Tambah Visi</button>
        </div>-->
        <div class="panel-body div-frmusers">
            <div class="row">
                <div class="col-md-12">
                    <form id="frmsettingkinerja" method="post">
                        <div class="row">
                            <div class="col-md-12">
                                <h6 class="card-subtitle">Silakan lengkapi informasi tanggal aktif pengisian realisasi kinerja.</h6>
                                <br>
                            </div>
                            <div class="col-md-12">
                                <input type="hidden" name="is_aktif" value="1">
                                <input type="hidden" name="tag" value="kinerja">

                                <div class="form-group">
                                    <label>Tanggal Mulai <small><em>Note: jadwal mulai pengisian</em></small></label>
                                    <div class="controls">
                                        <input type="date" class="form-control" name="tgl_mulai" value="<?php echo $settingkinerja[0]->tgl_mulai;?>" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Tanggal Selesai <small><em>Note: jadwal akhir pengisian</em></small></label>
                                    <div class="controls">
                                        <input type="date" class="form-control" name="tgl_selesai" value="<?php echo $settingkinerja[0]->tgl_selesai;?>" required>
                                    </div>
                                </div>

                                <div class="pull-right">

                                    <button type="submit" class="btn btn-primary btn-cons btn-setting-kinerja">Simpan</button>
                                </div>

                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


</div>


