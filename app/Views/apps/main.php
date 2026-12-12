<div id="page-head">

    <div class="pad-all text-center">
        <h3>Welcome back to the Dashboard.</h3>
        <p>Scroll down to see quick links and overviews of your data.</p>
    </div>
</div>


<!--Page content-->
<!--===================================================-->
<div id="page-content">
    <?php if (isset($visitorChart)): ?>
        <?= view('apps/kunjungan_harian', $visitorChart) ?>
    <?php endif; ?>


    <!--Activated Users Chart-->
    <!--===================================================-->
<!--
    <div class="row">
        <div class="col-md-3">
            <div class="panel">
                <div class="panel-body text-center">
                    <p class="text-lg text-semibold mar-no text-main">Monev Kinerja<br>Pemerintah Daerah</p>

                    <p class="text-sm">Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. </p>
                    <a href="<?php //echo base_url('sakip/laporan/rpjmd') ?>" class="btn btn-primary mar-ver"><i class="demo-pli-coding icon-fw"></i>RPJMD</a>

                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel">
                <div class="panel-body text-center bg-warning">
                    <p class="text-lg text-semibold mar-no text-light">&nbsp;Monev Kinerja<br>Perangkat Daerah&nbsp;</p>

                    <p class="text-sm">Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. </p>
                    <a href="<?php //echo base_url('sakip/laporan/renstra') ?>" class="btn btn-primary mar-ver"><i class="demo-pli-coding icon-fw"></i>Renstra</a>

                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel">
                <div class="panel-body text-center bg-purple">
                    <p class="text-lg text-semibold mar-no text-light">&nbsp;Monev Kinerja Individu <br>(ASN Sruktural)&nbsp;</p>

                    <p class="text-sm">Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. </p>
                    <a href="#" class="btn btn-primary mar-ver"><i class="demo-pli-coding icon-fw"></i>Detail</a>

                </div>
            </div>

        </div>
        <div class="col-md-3">
            <div class="panel">
                <div class="panel-body text-center bg-dark">
                    <p class="text-lg text-semibold mar-no text-light">&nbsp;Reports&nbsp;</p>
                    <br>
                    <p class="text-sm">Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. </p>
                    <a href="<?php //echo base_url('renstra/laporan/capaian') ?>" class="btn btn-primary mar-ver"><i class="demo-pli-coding icon-fw"></i>Detail</a>

                </div>
            </div>
        </div>

    </div>
    -->

    <div class="row">
        <div class="col-md-4">
            <div class="panel panel-success panel-colorful">
                <div class="panel-body text-center text-white">
                    <div class="pad-ver mar-top text-main text-white"><i class="demo-pli-bar-chart icon-4x"></i></div>
                    <p class="text-lg text-semibold mar-no text-main text-white">Rangking OPD</p>
                    <p class="text-muted text-white">Informasi Rangking OPD</p>
                    <p class="text-sm">Rangking OPD berdasar tiga komponen: capaian kinerja, realisasi fisik dan realisasi kas.<br><br></p>
                    <a href="<?php echo base_url('sakip/laporan/rangking') ?>" class="btn btn-primary mar-ver">View Reports</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-info panel-colorful">
                <div class="panel-body text-center text-white">
                    <div class="pad-ver mar-top text-main text-white"><i class="demo-pli-computer-secure icon-4x"></i></div>
                    <p class="text-lg text-semibold mar-no text-main text-white">Progress Kinerja</p>
                    <p class="text-muted text-white">Progress Kinerja Renstra OPD</p>
                    <p class="text-sm">Progress kinerja pada semua indikator kinerja Renstra. <br><br> </p>
                    <a href="<?php echo base_url('sakip/progress/capaian') ?>" class="btn btn-primary mar-ver">View Reports</a>
                </div>
            </div>
        </div>
<!--        <div class="col-md-3">-->
<!--            <div class="panel panel-purple panel-colorful">-->
<!--                <div class="panel-body text-center text-white">-->
<!--                    <div class="pad-ver mar-top text-main text-white"><i class="demo-pli-data-cloud icon-4x"></i></div>-->
<!--                    <p class="text-lg text-semibold mar-no text-main text-white">Zoning</p>-->
<!--                    <p class="text-muted text-white">Laporan Zoning OPD</p>-->
<!--                    <p class="text-sm">Laporan zoning masing-masing OPD setiap bulan.<br><br></p>-->
<!--                    <a href="--><?php //echo base_url('sakip/laporan/realisasi/zoning') ?><!--" class="btn btn-primary mar-ver">View Reports</a>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
        <div class="col-md-4">
            <div class="panel panel-warning panel-colorful">
                <div class="panel-body text-center text-white">
                    <div class="pad-ver mar-top text-main text-white"><i class="demo-pli-consulting icon-4x"></i></div>
                    <p class="text-lg text-semibold mar-no text-main text-white">Cascading</p>
                    <p class="text-muted text-white">Cascading Perencanaan</p>
                    <p class="text-sm">Cascading kinerja OPD dalam wujud Pohon Kinerja.<br><br> </p>
                    <a href="<?php echo base_url('sakip/laporan/cascading') //echo base_url('sakip/laporan/evaluasi/iku') ?>" class="btn btn-primary mar-ver">View Reports</a>
                </div>
            </div>
        </div>
    </div>

<?php if(false){ ?>
    <div class="panel">
        <input type="hidden" id="cmbtahun" value="<?php echo date("Y") ?>">
        <input type="hidden" id="cmbbulan" value="<?php echo date("n") ?>">
        <div class="panel-heading">
            <h3 class="panel-title">Realisasi Fisik Tahun <?php echo date("Y") ?></h3>
        </div>
        <div class="panel-body">
            <div class="col-md-12">
                <div id="contentDatafisik">

                </div>
            </div>

            <div class="col-md-12">
                <div id="contentDetailfisik">

                </div>
            </div>

        </div>
    </div>

    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">Realisasi Keuangan Tahun <?php echo date("Y") ?></h3>
        </div>
        <div class="panel-body">
            <div class="col-md-12">
                <div id="contentDatakeuangan">

                </div>
            </div>

            <div class="col-md-12">
                <div id="contentDetailkeuangan">

                </div>
            </div>

        </div>
    </div>
<?php } ?>
<!--
    <div class="panel">
        <div class="panel-body">
            <div class="row mar-top">

                <div class="col-md-12">
                    <div class="row">
                        <div class="col-sm-12">
                            <h3 class="text-main text-normal text-2x mar-no">Capaian Kinerja</h3>
                            <h5 class="text-uppercase text-muted text-normal">Monitoring Indikator Tujuan</h5>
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
                                        <select name="tahun" class="form-control" id="tahun">
                                            <?php
                                            $year = date('Y');
                                            $min = $year - 10;
                                            $max = $year;
                                            for( $i=$max; $i>=$min; $i-- ){
                                                echo '<option value="'.$i.'">'.$i.'</option>';
                                            }
                                            ?>
                                        </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Perangkat Daerah</label>
                                            <select class="form-control select2" name="id_unit" id="id_unit">
                                                <option selected disabled>Pilih Perangkat Daerah</option>
                                                <?php foreach ($unit as $item) { ?>
                                                    <option value="<?php echo $item->id_unit; ?>" <?php echo $item->id_unit == $id_unit ? "selected" : ""; ?>>
                                                        <?php echo $item->keterangan; ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3 hide" style="display:none">
                                        <div class="form-group">
                                            <select class="form-control select2" name="id_daerah" id="id_daerah">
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
                            <div class="row">
                                <div id="contentData">

                                </div>
                            </div>

                            <div class="row">
                                <div id="contentDetail">

                                </div>
                            </div>
                            <div class="row">
                            <p class="text-xs text-danger"> <strong>Perhatian!</strong> Klik label indikator tujuan pada grafik untuk melihat detail monitoring dari indikator tersebut.</p>
                            <div id="chart-container"></div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>-->
    <!--===================================================-->
    <!--End Activated Users chart-->
</div>
<!--===================================================-->
<!--End page content-->
