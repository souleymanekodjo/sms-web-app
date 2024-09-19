<?php 
include ('config/app.php'); 
$editionEleve=0;
$editionParent=0;
if (isset($_GET['matricule'])) 
{
    $matricule=$_GET['matricule'];

    // Eleve
    $getInfosEleve = mysqli_query($con,"SELECT eleves25.prenomEleve, eleves25.nomEleve, eleves25.idClasse, eleves25.sexe, eleves25.dateNaissanceEleve, eleves25.lieuN, eleves25.anneeScolaire, classes.nom_classe, classes.code_classe, classes.idNiveau FROM eleves25 inner join classes on classes.idClasse=eleves25.idClasse WHERE matricule='$matricule' and anneeScolaire='2024-2025';");

    while ($row = mysqli_fetch_array($getInfosEleve)) 
    {
        $prenomEleve = $row['prenomEleve'];
        $nomEleve= $row['nomEleve'];
        $dateN= $row['dateNaissanceEleve'];
        $lieuN= $row['lieuN'];
        $sexe= $row['sexe'];
        $classe=$row['nom_classe'];
        $eleve=$prenomEleve.' '.$nomEleve;
        $niveau_classe=$row['idNiveau'];
        $idClasse=$row['idClasse'];

    }


    //Parents
    $getInfosParents = mysqli_query($con,"SELECT * FROM parents WHERE matriculeEleve='$matricule'");
    
    while ($row = mysqli_fetch_array($getInfosParents)) 
    {

        $prenomParent= $row['prenomParent'];
        $nomParent= $row['nomParent'];
        $telephone= $row['telephone'];
        $email= $row['email'];
        $parent=$prenomParent.' '.$nomParent;
    }

    // Paiements scolarite
    $getPaiementsInscription=mysqli_query($con,"SELECT * FROM m_ref_paye_inscription WHERE matricule='$matricule'");

    // Scolarite
    $getPaiementsScolarite=mysqli_query($con,"SELECT * FROM m_paye_scolarite_mensuel WHERE matricule='$matricule'");


    // Abonnements
    $getAbonnements = mysqli_query($con,"SELECT 
    abonnements_transport.matricule,
    abonnements_transport.abonnement as abnT,
    abonnements_transport.zone,
    abonnements_cantine.abonnement as abnC
    FROM `abonnements_transport` INNER JOIN abonnements_cantine ON abonnements_transport.matricule=abonnements_cantine.matricule WHERE abonnements_transport.matricule='$matricule';");
    
    while ($row = mysqli_fetch_array($getAbonnements)) 
    {
        $cantine= $row['abnC'];
        $transport= $row['abnT'];
        $zone=$row['zone'];
    }
   
    // Paiements
     // Abonnements
     $getReduction = mysqli_query($con,"SELECT * FROM beneficiaires_reduction WHERE matricule='$matricule'");
     while ($row = mysqli_fetch_array($getReduction)) 
     {
        $reduction = $_POST['reduction'];
     }

     // Frequences
     $getFrequences = mysqli_query($con,"SELECT frequence, frequences_paiements.code_frequence  FROM `frequences_paiements` INNER JOIN frequence_paiement_eleves on frequence_paiement_eleves.code_frequence=frequences_paiements.code_frequence where frequence_paiement_eleves.matricule='$matricule'");
     while ($row = mysqli_fetch_array($getFrequences)) 
     {
        $frequence = $_POST['frequence'];
        $code_frequence=$_POST['code_frequence'];
     }

    // Edition Infos Eleves
    if (isset($_GET['editEleve'])) 
    {
        $editionEleve=1;
    }

    // Edition Infos Parents
    if (isset($_GET['editParent'])) 
    {
        $editionParent=1;
    }
}
?>

<head>

    <!-- META DATA -->
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- FAVICON -->
    <link rel="shortcut icon" type="image/x-icon" href="img/favicon.ico" />

    <!-- TITLE -->
    <title>Les Erudit | Dossier Eleve</title>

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
            <!--The content here !!! -->
              <!--app-content open-->
              <?php include ('contents/content-dossier-eleve.php'); ?>
            <!--app-content close-->
            <!--app-content close-->
    </div>

        <!-- Sidebar-right -->
        <?php include ('layouts/rightbar.php'); ?>
        <!--/Sidebar-right-->

        <!-- FOOTER -->
        <?php include ('layouts/footer.php'); ?>

        <!-- FOOTER END -->

    </div>
    <a href="#top" id="back-to-top"><i class="fa fa-angle-up"></i></a>

    <!-- JQUERY JS -->
    <script src="../assets/js/jquery.min.js"></script>

    <!-- BOOTSTRAP JS -->
    <script src="../assets/plugins/bootstrap/js/popper.min.js"></script>
    <script src="../assets/plugins/bootstrap/js/bootstrap.min.js"></script>

    <!-- SPARKLINE JS-->
    <script src="../assets/js/jquery.sparkline.min.js"></script>

    <!-- CHART-CIRCLE JS-->
    <script src="../assets/js/circle-progress.min.js"></script>

    <!-- C3 CHART JS -->
    <script src="../assets/plugins/charts-c3/d3.v5.min.js"></script>
    <script src="../assets/plugins/charts-c3/c3-chart.js"></script>

    <!-- INPUT MASK JS-->
    <script src="../assets/plugins/input-mask/jquery.mask.min.js"></script>

    <!-- SIDE-MENU JS -->
    <script src="../assets/plugins/sidemenu/sidemenu.js"></script>

    <!-- INTERNAL SELECT2 JS -->
    <script src="../assets/plugins/select2/select2.full.min.js"></script>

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

    <!-- SIDEBAR JS -->
    <script src="../assets/plugins/sidebar/sidebar.js"></script>

    <!-- Perfect SCROLLBAR JS-->
    <script src="../assets/plugins/p-scroll/perfect-scrollbar.js"></script>
    <script src="../assets/plugins/p-scroll/pscroll.js"></script>
    <script src="../assets/plugins/p-scroll/pscroll-1.js"></script>

    <!-- Color Theme js -->
    <script src="../assets/js/themeColors.js"></script>

    <!-- Sticky js -->
    <script src="../assets/js/sticky.js"></script>

    <!-- CUSTOM JS -->
    <script src="../assets/js/custom.js"></script>


</body>

</html>