<div id="page-head">

    <div class="pad-all text-center">
        <h3>Welcome back to the Dashboard.</h3>
        <p>Scroll down to see quick links and overviews of your data.</p>
    </div>
</div>


<!--Page content-->
<!--===================================================-->
<div id="page-content">


    <!--Activated Users Chart-->
    <!--===================================================-->

    <div class="row">
                <div class="col-md-3">
                    <!--Tile-->
                    <!--===================================================-->
                   <!-- <div class="panel panel-primary panel-colorful">
                        <div class="pad-all text-center">
                            <span class="text-3x text-thin"></span>
                            <p>Monev Kinerja Pemerintah Daerah</p>
                            <i class="demo-pli-shopping-bag icon-lg"></i>
                        </div>
                    </div>-->
                    <div class="panel">
                        <div class="panel-body text-center">
                            <p class="text-lg text-semibold mar-no text-main">Monev Kinerja<br>Pemerintah Daerah</p>
                            
                            <p class="text-sm">Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. </p>
                            <a href="<?php echo base_url('sakip/laporan/rpjmd') ?>" class="btn btn-primary mar-ver"><i class="demo-pli-coding icon-fw"></i>RPJMD</a>
                            <!--<ul class="list-unstyled text-center bord-top pad-top mar-no row">
                                <li class="col-xs-4">
                                    <span class="text-lg text-semibold text-main">1,345</span>
                                    <p class="text-muted mar-no">Indikator</p>
                                </li>
                                <li class="col-xs-4">
                                    <span class="text-lg text-semibold text-main">100</span>
                                    <p class="text-muted mar-no">Verified</p>
                                </li>
                                <li class="col-xs-4">
                                    <span class="text-lg text-semibold text-main">278</span>
                                    <p class="text-muted mar-no">Post</p>
                                </li>
                            </ul>-->
                        </div>
                    </div>
                    <!--===================================================-->

                </div>
                <div class="col-md-3">
                    <!--Tile-->
                    <!--===================================================-->
                    <!--<div class="panel panel-warning panel-colorful">
                        <div class="pad-all text-center">
                            <span class="text-3x text-thin"></span>
                            <p>Monev Kinerja Perangkat Daerah</p>
                            <i class="demo-psi-mail icon-lg"></i>
                        </div>
                    </div>-->
                    <div class="panel">
                        <div class="panel-body text-center bg-warning">
                            <p class="text-lg text-semibold mar-no text-light">&nbsp;Monev Kinerja<br>Perangkat Daerah&nbsp;</p>
                           
                            <p class="text-sm">Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. </p>
                            <a href="<?php echo base_url('sakip/laporan/renstra') ?>" class="btn btn-primary mar-ver"><i class="demo-pli-coding icon-fw"></i>Renstra</a>

                        </div>
                    </div>
                    <!--===================================================-->

                </div>
                <div class="col-md-3">

                    <!--Tile-->
                    <!--===================================================-->
                    <!--<div class="panel panel-purple panel-colorful">
                        <div class="pad-all text-center">
                            <span class="text-3x text-thin"></span>
                            <p>Monev Kinerja Individu (ASN Struktural)</p>
                            <i class="demo-pli-coding"></i>
                        </div>
                    </div>-->
                    <div class="panel">
                        <div class="panel-body text-center bg-purple">
                            <p class="text-lg text-semibold mar-no text-light">&nbsp;Monev Kinerja Individu <br>(ASN Sruktural)&nbsp;</p>
                           
                            <p class="text-sm">Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. </p>
                            <a href="#" class="btn btn-primary mar-ver"><i class="demo-pli-coding icon-fw"></i>Detail</a>

                        </div>
                    </div>
                    <!--===================================================-->

                </div>
                <div class="col-md-3">
                    <!--Tile-->
                    <!--===================================================-->
                    <!--<div class="panel panel-dark panel-colorful">
                        <div class="pad-all text-center">
                            <span class="text-3x text-thin"></span>
                            <p>Reports</p>
                            <i class="demo-psi-receipt-4 icon-lg"></i>
                        </div>
                    </div>-->
                    <div class="panel">
                        <div class="panel-body text-center bg-dark">
                            <p class="text-lg text-semibold mar-no text-light">&nbsp;Reports&nbsp;</p>
                           <br>
                            <p class="text-sm">Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. </p>
                            <a href="<?php echo base_url('renstra/laporan/capaian') ?>" class="btn btn-primary mar-ver"><i class="demo-pli-coding icon-fw"></i>Detail</a>

                        </div>
                    </div>
                    <!--===================================================-->

                </div>

            </div>
    <div class="panel">
        <!--Chart information-->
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
                                    <!-- <div class="col-md-3">
                                         <div class="form-group">
                                             <select class="form-control select2" name="id_ik" id="id_ik">
                                             </select>
                                         </div>
                                     </div>-->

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
                            <!--<div class="alert alert-dark">
                                <strong>Perhatian!</strong> Klik label indikator tujuan pada grafik untuk melihat detail monitoring dari indikator tersebut.
                            </div>-->
                            <p class="text-xs text-danger"> <strong>Perhatian!</strong> Klik label indikator tujuan pada grafik untuk melihat detail monitoring dari indikator tersebut.</p>
                            <div id="chart-container"></div>
                        </div>

                    </div>
                    <!--<a href="<?php //echo base_url('renstra/laporan/detail') ?>" class="btn btn-pink mar-ver">View Details</a>
            <p class="text-xs"> <strong>Perhatian!</strong> Klik label indikator tujuan pada grafik untuk melihat detail monitoring dari indikator tersebut.</p>
            -->
                </div>
            </div>
        </div>
    </div>
    <!--===================================================-->
    <!--End Activated Users chart-->
</div>
<!--===================================================-->
<!--End page content-->