<?php include ('config/app.php'); ?>

<head>

    <!-- META DATA -->
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- FAVICON -->
    <link rel="shortcut icon" type="image/x-icon" href="img/favicon.ico" />

    <!-- TITLE -->
    <title>COPAK - Envoi des Factures par SMS</title>

    <!-- BOOTSTRAP CSS -->
    <link id="style" href="../assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" />

    <!-- STYLE CSS -->
    <link href="../assets/css/style.css" rel="stylesheet" />
    <link href="../assets/css/dark-style.css" rel="stylesheet" />
    <link href="../assets/css/transparent-style.css" rel="stylesheet">
    <link href="../assets/css/skin-modes.css" rel="stylesheet" />

    <!--- FONT-ICONS CSS -->
    <link href="../assets/css/icons.css" rel="stylesheet" />

    <!-- COLOR SKIN CSS -->
    <link id="theme" rel="stylesheet" type="text/css" media="all" href="../assets/colors/color1.css" />

</head>

 <!-- BOOTSTRAP CSS -->
 <link id="style" href="../assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" />

<!-- STYLE CSS -->
<link href="../assets/css/style.css" rel="stylesheet" />
<link href="../assets/css/dark-style.css" rel="stylesheet" />
<link href="../assets/css/transparent-style.css" rel="stylesheet">
<link href="../assets/css/skin-modes.css" rel="stylesheet" />

<!--- FONT-ICONS CSS -->
<link href="../assets/css/icons.css" rel="stylesheet" />

<!-- COLOR SKIN CSS -->
<link id="theme" rel="stylesheet" type="text/css" media="all" href="../assets/colors/color1.css" />


<body class="app sidebar-mini ltr light-mode">

    <!-- GLOBAL-LOADER -->
    <div id="global-loader">
        <img src="../assets/images/loader.svg" class="loader-img" alt="Loader">
    </div>
    <!-- /GLOBAL-LOADER -->

    <!-- PAGE -->
    <div class="page">
        <div class="page-main">

            <!-- app-Header -->
          <?php include ('layouts/header.php'); ?>
            <!-- /app-Header -->

            <!--APP-SIDEBAR-->
           <?php include ('layouts/sidebar.php');?>
            <!--/APP-SIDEBAR-->
         </div>
            <!--app-content open-->
           <?php include ('contents/content-envoi-facture-sms.php'); ?>
            <!--app-content close-->
    </div>

        <!-- Sidebar-right -->
        <?php include ('layouts/rightbar.php'); ?>
        <!--/Sidebar-right-->

        <!-- FOOTER -->
        <?php include ('layouts/footer.php'); ?>

        <!-- FOOTER END -->

        <!-- Vue & Axios -->
        <?php include ('lib.php'); ?>

        <!--  VUE JS -->
        <?php include ('vuejs/scriptFacturesSms.php'); ?>

        <!-- VUE JS -->
    </div>

 <!-- JQUERY JS -->
 <script src="../assets/js/jquery.min.js"></script>

<!-- BOOTSTRAP JS -->
<script src="../assets/plugins/bootstrap/js/popper.min.js"></script>
<script src="../assets/plugins/bootstrap/js/bootstrap.min.js"></script>

<!-- INPUT MASK JS-->
<script src="../assets/plugins/input-mask/jquery.mask.min.js"></script>

<!-- SIDE-MENU JS-->
<script src="../assets/plugins/sidemenu/sidemenu.js"></script>

<!-- SIDEBAR JS -->
<script src="../assets/plugins/sidebar/sidebar.js"></script>

<!-- Perfect SCROLLBAR JS-->
<script src="../assets/plugins/p-scroll/perfect-scrollbar.js"></script>
<script src="../assets/plugins/p-scroll/pscroll.js"></script>
<script src="../assets/plugins/p-scroll/pscroll-1.js"></script>

<!-- FILE UPLOADES JS -->
<script src="../assets/plugins/fileuploads/js/fileupload.js"></script>
<script src="../assets/plugins/fileuploads/js/file-upload.js"></script>

<!-- INTERNAL Bootstrap-Datepicker js-->
<script src="../assets/plugins/bootstrap-daterangepicker/daterangepicker.js"></script>

<!-- INTERNAL File-Uploads Js-->
<script src="../assets/plugins/fancyuploder/jquery.ui.widget.js"></script>
<script src="../assets/plugins/fancyuploder/jquery.fileupload.js"></script>
<script src="../assets/plugins/fancyuploder/jquery.iframe-transport.js"></script>
<script src="../assets/plugins/fancyuploder/jquery.fancy-fileupload.js"></script>
<script src="../assets/plugins/fancyuploder/fancy-uploader.js"></script>

<!-- SELECT2 JS -->
<script src="../assets/plugins/select2/select2.full.min.js"></script>
<script src="../assets/js/select2.js"></script>

<!-- BOOTSTRAP-DATERANGEPICKER JS -->
<script src="../assets/plugins/bootstrap-daterangepicker/moment.min.js"></script>
<script src="../assets/plugins/bootstrap-daterangepicker/daterangepicker.js"></script>

<!-- INTERNAL Bootstrap-Datepicker js-->
<script src="../assets/plugins/bootstrap-datepicker/bootstrap-datepicker.js"></script>

<!-- INTERNAL Sumoselect js-->
<script src="../assets/plugins/sumoselect/jquery.sumoselect.js"></script>

<!-- TIMEPICKER JS -->
<script src="../assets/plugins/time-picker/jquery.timepicker.js"></script>
<script src="../assets/plugins/time-picker/toggles.min.js"></script>

<!-- INTERNAL intlTelInput js-->
<script src="../assets/plugins/intl-tel-input-master/intlTelInput.js"></script>
<script src="../assets/plugins/intl-tel-input-master/country-select.js"></script>
<script src="../assets/plugins/intl-tel-input-master/utils.js"></script>

<!-- INTERNAL jquery transfer js-->
<script src="../assets/plugins/jQuerytransfer/jquery.transfer.js"></script>

<!-- INTERNAL multi js-->
<script src="../assets/plugins/multi/multi.min.js"></script>

<!-- DATEPICKER JS -->
<script src="../assets/plugins/date-picker/date-picker.js"></script>
<script src="../assets/plugins/date-picker/jquery-ui.js"></script>
<script src="../assets/plugins/input-mask/jquery.maskedinput.js"></script>

<!-- COLOR PICKER JS -->
<script src="../assets/plugins/pickr-master/pickr.es5.min.js"></script>
<script src="../assets/js/picker.js"></script>

<!-- MULTI SELECT JS-->
<script src="../assets/plugins/multipleselect/multiple-select.js"></script>
<script src="../assets/plugins/multipleselect/multi-select.js"></script>

<!-- FORMELEMENTS JS -->
<script src="../assets/js/formelementadvnced.js"></script>
<script src="../assets/js/form-elements.js"></script>

<!-- Color Theme js -->
<script src="../assets/js/themeColors.js"></script>

<!-- Sticky js -->
<script src="../assets/js/sticky.js"></script>

<!-- CUSTOM JS -->
<script src="../assets/js/custom.js"></script>
<!-- DATA TABLE JS-->
<script src="../assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
<script src="../assets/plugins/datatable/js/dataTables.bootstrap5.js"></script>
<script src="../assets/plugins/datatable/js/dataTables.buttons.min.js"></script>
<script src="../assets/plugins/datatable/js/buttons.bootstrap5.min.js"></script>
<script src="../assets/plugins/datatable/js/jszip.min.js"></script>
<script src="../assets/plugins/datatable/pdfmake/pdfmake.min.js"></script>
<script src="../assets/plugins/datatable/pdfmake/vfs_fonts.js"></script>
<script src="../assets/plugins/datatable/js/buttons.html5.min.js"></script>
<script src="../assets/plugins/datatable/js/buttons.print.min.js"></script>
<script src="../assets/plugins/datatable/js/buttons.colVis.min.js"></script>
<script src="../assets/plugins/datatable/dataTables.responsive.min.js"></script>
<script src="../assets/plugins/datatable/responsive.bootstrap5.min.js"></script>
<script src="../assets/js/table-data.js"></script>

</body>

</html>