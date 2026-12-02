<?php
session_start();
if (isset($_SESSION['User']) && isset($_SESSION['UserPass']) && $_SESSION['role']=='administrateur') 
{ 
?>
<?php include ('layouts/head.php'); ?>
<link rel="stylesheet" type="text/css" href="../assets/css/jsgrid.css">
  <body>
    <!-- Loader starts-->
    <?php include ('layouts/loader.php'); ?>
    <!-- Loader ends-->
    <!-- page-wrapper Start       -->
    <div class="page-wrapper compact-wrapper" id="pageWrapper">
      <!-- Page Header Start-->
      <?php include ('layouts/header.php'); ?>
      <!-- Page Header Ends                              -->
      <!-- Page Body Start-->
      <div class="page-body-wrapper sidebar-icon">
        <!-- Page Sidebar Start-->
        <?php include ('layouts/sidebar.php'); ?>
        <!-- Page Sidebar Ends-->
        <div class="page-body">
          <!-- contenu - Container-fluid starts-->
          <?php include ('content-jsgrid.php'); ?>
          <!-- Container-fluid Ends-->
        </div>
        <!-- footer start-->
        <?php include ('layouts/footer.php'); ?>
         <!-- footer Ends-->
      </div>
    </div>
    <?php include ('layouts/home-lib.php'); ?>
    <script src="../assets/js/jsgrid/jsgrid.min.js"></script>
    <script src="../assets/js/jsgrid/griddata.js"></script>
    <script src="../assets/js/jsgrid/jsgrid.js"></script>
  </body>
</html>
<?php } else {header('Location: index.php');}  ?>