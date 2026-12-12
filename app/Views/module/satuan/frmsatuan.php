<?php
/**
 * Created by PhpStorm.
 * User: tusti
 * Date: 9/28/2018
 * Time: 3:35 PM
 */
?>
<div class="col-md-12">
    <form id="formsatuan" method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-12">
                <h6 class="card-subtitle">Silakan lengkapi informasi satuan dibawah ini.</h6>
                <br>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label>Satuan</label>
                    <input name="satuan" class="form-control" required/>
                    <input type="hidden" name="satuan_lama" class="form-control" required/>
                    <small><code>(*Unik</code></small>
                </div>
                <div class="form-group">
                    <label>Uraian/Penjelasan</label>
                    <div class="controls">
                        <input type="text" class="form-control" name="uraian_satuan" required>
                    </div>
                </div>

                <div class="form-group">
                    <div class="col-md-12">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" name="is_aktif" id="is_aktif" value="1">
                            <label class="custom-control-label" for="is_aktif">Aktif?</label>
                        </div>
                    </div>
                </div>

                <div class="pull-right">
                    <a href="<?php echo base_url('module/master/satuan') ?>" class="btn btn-white btn-cons btn-cancel">Cancel</a>
                    <button type="submit" class="btn btn-primary btn-cons btn-biodata">Simpan</button>
                </div>

            </div>

        </div>
    </form>
</div>
<div id="tmp-satuan" style="display: none"></div>
