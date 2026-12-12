  <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <div id="page-title">
        <h1 class="page-header text-overflow">Rekap</h1>
    </div>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End page title-->


    <!--Breadcrumb-->
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <ol class="breadcrumb">
        <li><a href="#"><i class="demo-pli-home"></i></a></li>
        <li><a href="#">Laporan</a></li>
        <li><a href="#">Capaian</a></li>
        <li class="active">Data</li>
    </ol>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--End breadcrumb-->
</div>

<div id="page-content">
    <div class="panel">
        <div class="panel-body">
            <div class="row">
                <div class="col-md-4 pull-right">
                    <form>
                        <div class="form-group">
                                <select id="filter_tahun" class="form-control">
                                    <?php for($i=date("Y"); $i>=2018; $i--){ ?>
                                        <option value="<?php echo $i; ?>" <?php echo $i == $tahun ? "selected" : ""; ?>><?php echo $i; ?></option>
                                    <?php } ?>
                                </select>
                        </div>
                    </form>
                </div>
                <style>
                    .badge{
                        /*font-size: 100%!important;*/
                    }
                </style>
                <div class="col-md-12">
                    <table class="table table-bordered" id="unitKerja" width="100%">
                        <thead>
                        <tr>
                            <th rowspan="2" class="text-center">No</th>
                            <th rowspan="2" width="10%">Instansi</th>
                            <th rowspan="2">Capaian</br>Kinerja</th>
                            <th rowspan="2">Tidak Ada</th>
                            <th colspan="5">Tidak Tercapai &lt; 100% </th>
                            <th rowspan="2">Tercapai</th>
                            <th rowspan="2">Melebihi</th>
                            <th rowspan="2">JUMLAH</br>INDIKATOR </th>
                        </tr>
                        <tr>
                            <th class="n_50">00,00 </br>s/d 49,99 </th>
                            <th class="n_65">50,00 </br>s/d 64,99 </th>
                            <th class="n_75">65,00 </br>s/d 74,99 </th>
                            <th class="n_90">75,00 </br>s/d 89,99 </th>
                            <th class="n_99">90,00 </br>s/d 99,99 </th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        function rekursiUnit($renstramodel, $tahun, $semester, $table, $level = 1, &$counter = 1){
                            $template = "";
                            $report = $renstramodel->getCapaianRekap('', $tahun);

                            foreach ($table as $item) {
                                $template .= "<tr data-tt-id='".$item->id_unit."' data-tt-parent-id='".$item->id_parent."' 
                                        data-tt-level='".$level."'>
                                        <th class='text-center' rowspan='". count($semester) ."' style='vertical-align: middle;'>$counter</th>
                                        <th rowspan='". count($semester) ."' style='vertical-align: middle;'>".$item->keterangan."</th>";
                                //$report = $renstramodel->getCapaianRekap($item->id_unit, $tahun);

                                foreach ($semester as $keySemester=>$itemSemester) {
                                    // $report = $renstramodel->getSakipTargetRekap($item->id_unit, $tahun, $itemSemester->id_semester);
                                    $tidak_ada = 0;
                                    $kurang_50 = 0;
                                    $kurang_65 =0;
                                    $kurang_75 = 0;
                                    $kurang_90 = 0;
                                    $kurang_100 = 0;
                                    $tercapai = 0;
                                    $melebihi = 0;
                                    $jumlah_indikator = 0;
                                    if($report) {
                                        foreach ($report as $key) {
                                            if ($key->id_semester == $itemSemester->id_semester && $key->tahun == $tahun && $item->id_unit == $key->id_unit) {
                                                $tidak_ada = $key->tidak_ada;
                                                $kurang_50 = $key->kurang_50;
                                                $kurang_65 = $key->kurang_65;
                                                $kurang_75 = $key->kurang_75;
                                                $kurang_90 = $key->kurang_90;
                                                $kurang_100 = $key->kurang_100;
                                                $tercapai = $key->tercapai;
                                                $melebihi = $key->melebihi;
                                                $jumlah_indikator = $key->jumlah_indikator;
                                                break;
                                            }
                                        }
                                    }
                                    if($keySemester > 0) $template .= "<tr>";
                                    $template .= "<td class='text-center'><a href='".base_url("capaian/sasaran"). "' class='badge badge-dark'>".$itemSemester->singkat."</a></td>
                                            <td class='text-center'><span class='badge badge-danger'>".(empty($tidak_ada) ? "-" : $tidak_ada)."</span></td>
                                            <td class='text-center'><span class='badge badge-danger'>".(empty($kurang_50) ? "-" : $kurang_50)."</span></td>
                                            <td class='text-center'><span class='badge badge-warning'>".(empty($kurang_65) ? "-" : $kurang_65)."</span></td>
                                            <td class='text-center'><span class='badge badge-warning'>".(empty($kurang_75) ? "-" : $kurang_75)."</span></td>
                                            <td class='text-center'><span class='badge badge-warning'>".(empty($kurang_90) ? "-" : $kurang_90)."</span></td>
                                            <td class='text-center'><span class='badge badge-success'>".(empty($kurang_100) ? "-" : $kurang_100)."</span></td>
                                            <td class='text-center'><span class='badge badge-success'>".(empty($tercapai) ? "-" : $tercapai)."</span></td>
                                            <td class='text-center'><span class='badge badge-info'>".(empty($melebihi) ? "-" : $melebihi)."</span></td>
                                            <td class='text-center'><span class='badge badge-info'>".(empty($jumlah_indikator) ? "-" : $jumlah_indikator)."</span></td>";
                                    if($keySemester > 0) $template .= "</tr>";
                                }
                                $template .= "</tr>";
                                $counter++;
                                //$template .= rekursiUnit($renstramodel, $tahun, $semester, $item->child, $level+1, $counter);
                            }
                            return $template;
                        }

                       echo rekursiUnit($renstramodel, $tahun, $semester, $unit);
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
    </div>
</div>
