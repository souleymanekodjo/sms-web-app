<?php
session_start();
if (isset($_SESSION['User']) && isset($_SESSION['UserPass']) && $_SESSION['role']=='administrateur' || $_SESSION['role']=='super admin') 
{ 
?>
<?php include ('config/app_2024.php'); ?>
<?php include ('layouts/head.php'); ?>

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
           <?php include ('contents/content-dashboard-2024.php'); ?>
            <!--app-content close-->
    </div>

        <!-- Sidebar-right -->
        <?php include ('layouts/rightbar.php'); ?>
        <!--/Sidebar-right-->

        <!-- FOOTER -->
        <?php include ('layouts/footer.php'); ?>

        <!-- FOOTER END -->

    </div>

<?php include ('libs/js-dashboard.php'); ?>


</body>

</html>
<?php } else {header('Location: ../decisionnel');}  ?>