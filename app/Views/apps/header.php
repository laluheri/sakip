<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta http-equiv='cache-control' content='no-cache'>
    <meta http-equiv='expires' content='0'>
    <meta http-equiv='pragma' content='no-cache'>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>SAKIP LOTARA VERSI 2</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="<?php echo base_url("assets/css/bootstrap.min.css") ?>">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700' rel='stylesheet' type='text/css'>

    <!-- End layout styles -->
    <!-- endinject -->
    <!-- Plugin css for this page -->

    <link rel="stylesheet" href="<?php echo base_url("assets/plugins/jquery-toast-plugin/jquery.toast.min.css") ?>">
    <link rel="stylesheet" href="<?php echo base_url("assets/plugins/pace/pace.min.css") ?>">
    <link rel="stylesheet" href="<?php echo base_url("assets/plugins/select2/css/select2.min.css") ?>">
    <link href="<?php echo base_url("assets/plugins/font-awesome/css/font-awesome.min.css") ?>" rel="stylesheet">
    <link href="<?php echo base_url("assets/plugins/jquery-loading/loading.css") ?>" rel="stylesheet">

    <style>
        .progress{
            height: 25px;
            background: #eee;
            border-radius: 20px;
            overflow: visible;
            line-height: 15px;
            margin: 20px 0 0px 0;
        }
        .progress .progress-bar{
            border-radius: 20px;
            position: relative;
            animation: animate-positive 2s;
        }
        .progress .progress-value{
            position: absolute;
            top: -19px;
            left:80%;
            font-size: 13px;
            color: #fff;
            padding: 3px 7px;
            background: #191919;
            border: 1px solid #000;
        }
        .progress .progress-value:after{
            content: "";
            border-top: 10px solid #191919;
            border-left: 10px solid transparent;
            border-right: 10px solid transparent;
            position: absolute;
            bottom: -6px;
            left: 25%;
        }
        @-webkit-keyframes animate-positive{
            0% { width: 0%; }
        }
        @keyframes animate-positive{
            0% { width: 0%; }
        }

        tr.odd td:first-child,
        tr.even td:first-child {
            padding-left: 4em!important;
        }
        table.dataTable tr.dtrg-group.dtrg-level-0 td {
            font-weight: bold;
        }
        table.dataTable tr.dtrg-group td {
            color:#333!important;
        }
        table.dataTable tr.dtrg-group.dtrg-level-1 td:first-child{
            padding-left: 2em;
        }
        table.dataTable tr.dtrg-group.dtrg-level-1 td{
            background-color: #f0f0f0;
            padding-top: 0.25em;
            padding-bottom: 0.25em;
        }
        table.dataTable tr.dtrg-group.dtrg-level-2 td:first-child {
            padding-left: 3em;
        }
        table.dataTable tr.dtrg-group.dtrg-level-2 td {
            background-color: #fff0f0;
        }
        table.dataTable.compact tbody tr td.order_id {
            padding-left: 4em;
        }

    </style>
    <!-- End plugin css for this page -->
    <!-- inject:css -->

    <?php
    if(isset($styles)){
        $select2Style = base_url('assets/plugins/select2/css/select2.min.css');
        foreach (array_diff(array_unique($styles), [$select2Style]) as $value) { ?>
            <link rel="stylesheet" href="<?php echo $value; ?>" type="text/css">
        <?php }
    } ?>
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="<?php echo base_url("assets/css/nifty.min.css") ?>">
    <link rel="stylesheet" href="<?php echo base_url("assets/css/demo/nifty-demo.min.css") ?>">
    <link rel="stylesheet" href="<?php echo base_url("assets/css/demo/nifty-demo-icons.min.css") ?>">
    <!-- End layout styles -->
    <style>
        #navbar .brand-title{height:59px;padding-left:20px;display:flex;flex-direction:column;justify-content:center;align-items:flex-start;gap:2px;padding-right:4px;white-space:nowrap}
        #navbar .brand-text{font-size:16px;line-height:19px;font-weight:700}
        #navbar .brand-version{font-size:8px;line-height:12px;font-weight:700;letter-spacing:.35px;background:#ffe68a;color:#183e2c;border-radius:2px;padding:0 3px}
        #container.mainnav-sm #navbar .navbar-brand{display:none}
    </style>
    <link rel="icon" href="<?= esc(base_url('favicon.ico')) ?>?v=lotara">
    <script>
        base_url = "<?php echo base_url(); ?>";
    </script>
</head>
<body>
<div id="container" class="effect aside-float aside-bright mainnav-lg">
    <?php echo view('apps/navbar') ?>
    <!-- partial -->
    <div class="boxed">
        <div id="content-container">
