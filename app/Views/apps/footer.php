<footer id="footer">
    <p class="pad-lft">&#0169; 2021 SmartID</p>
</footer>
<!--===================================================-->
<!-- END FOOTER -->


<!-- SCROLL PAGE BUTTON -->
<!--===================================================-->
<button class="scroll-top btn">
    <i class="pci-chevron chevron-up"></i>
</button>
<input type="hidden" id="idtmpset" value="0">
<input type="hidden" id="idtmpprogress" value="0">
<!--===================================================-->
</div>
<!--===================================================-->
<!-- END OF CONTAINER -->

<script src="<?php echo base_url("assets/js/jquery.min.js") ?>"></script>
<script src="<?php echo base_url("assets/js/bootstrap.min.js") ?>"></script>
<script src="<?php echo base_url("assets/js/nifty.min.js") ?>"></script>
<script src="<?php echo base_url("assets/js/common.js") ?>"></script>
<?php
if(isset($scripts)){
    $commonScript = base_url('assets/js/common.js');
    foreach (array_diff(array_unique($scripts), [$commonScript]) as $value) { ?>
        <script src="<?php echo $value; ?>"></script>
    <?php }
} ?>
<!-- endinject -->
<!-- Plugin js for this page -->

<script src="<?php echo base_url("assets/plugins/jquery-toast-plugin/jquery.toast.min.js") ?>"></script>
<script src="<?php echo base_url("assets/plugins/bootbox/bootbox.min.js") ?>"></script>
<script src="<?php echo base_url("assets/plugins/jquery-loading/loading.min.js") ?>"></script>
<!--Demo script [ DEMONSTRATION ]-->

<!-- End plugin js for this page -->
</body>
</html>
