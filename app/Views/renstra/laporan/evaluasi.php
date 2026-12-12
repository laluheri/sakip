<?php
/**
 * Created by PhpStorm.
 * User: tusti
 * Date: 12/7/2018
 * Time: 4:06 PM
 */
?>
<div class="page-header">
    <h1 class="page-title">Laporan Evaluasi<br/>
        <small>Tahun
            <select id="tahun">
                <?php
                $year = date('Y');
                $min = $year - 10;
                $max = $year;
                for( $i=$max; $i>=$min; $i-- ){ ?>
                    <option value="<?php echo $i; ?>" <?php echo $i == $tahun ? "selected" : ""; ?>><?php echo $i; ?></option>
                <?php } ?>
            </select>
        </small>
    </h1>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo base_url("home"); ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?php echo current_url(); ?>">Laporan Evaluasi</a></li>
        <li class="breadcrumb-item active">Data</li>
    </ol>
    <div class="page-header-actions">
        <a class="btn btn-sm btn-default btn-outline btn-round" href="<?php echo base_url("landing"); ?>"
           target="_blank">
            <i class="icon wb-link" aria-hidden="true"></i>
            <span class="hidden-sm-down">Official Website</span>
        </a>
    </div>
</div>
<div class="page-content">
    <div class="panel">
        <input type="hidden" name="level" id="level" value="<?php echo (isset($level)?$level:"")?>">
        <div class="panel-body tbl-evaluasi">

        </div>
    </div>
    <!-- End Panel Table Add Row -->
</div>
<!-- Modal -->
<div class="modal fade" id="modalUpload" aria-hidden="true"  role="dialog" style="overflow-y: auto!important">
    <div class="modal-dialog modal-simple modal-lg">
        <div class="modal-content">
            <form id="formUpload" enctype="multipart/form-data" method="post">
                <div class="modal-header bg-success">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                    <h4 class="modal-title text-white">Upload Bukti Dukung</h4>
                </div>
                <div class="modal-body">
                    <p>Silakan lengkapi form berikut.</p>
                    <!-- Example Wizard Tabs -->
                    <div class="mb-30">

                        <div class="form-group">
                            <label class="form-label">Dokumen pendukung</label>
                            <input type="hidden" name="id_evaluasi">
                            <input type="hidden" name="periode">
                            <input type="hidden" name="id_unit">
                            <input id="dokumen" name="dokumen" type="file" class="form-control">
                            <small><i class="fa fa-info-circle" style="color:#004678;"></i> &nbsp;
                                Tipe File atau Ekstensi Untuk dokumen bukti pendukung: pdf, jpeg atau jpg dan Ukuran File Maksimal 5Mb
                            </small>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Link File</label>
                        <input type="text" name="url" class="form-control" placeholder="Ketikkan link url file jika ada">
                    </div>
                    <!-- End Example Wizard Tabs -->
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
