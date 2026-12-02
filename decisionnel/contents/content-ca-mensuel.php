<?php
$display=0;
if (isset($_GET['mois'])) 
{
    $display=1;
    $mois=$_GET['mois'];
}
else
{
    $dateDuJour = date("Y-m-d");
    $moisJ= date("m");

    switch($moisJ) {
        case 11: $mois='Novembre'; break;
        case 12: $mois='Decembre'; break;
        case 01: $mois='Janvier'; break;
        case 02: $mois='Fevrier'; break;
        case 03: $mois='Mars'; break;
        case 04: $mois='Avril'; break;
        case 05: $mois='Mai'; break;
        case 06: $mois='Juin'; break;
        case 07: $mois='Juillet'; break;
        }
}
    // CAP global
    $getCap_mens= mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_mensuel_ref` WHERE mois='$mois'");
    $getCap_trim= mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_trimestriel_ref` WHERE mois='$mois'");
    $getCap_ann= mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_annuel_ref` WHERE mois='$mois'");

    while ($row = mysqli_fetch_array($getCap_mens)) { 
        $cap_mens=$row['t_mens'];
        $cap_cantine_mens=$row['t_mens_cantine'];
        $cap_transport_mens=$row['t_mens_transport'];
        $cap_scolarite_mens=$row['t_mens_scolarite'];
    }
    while ($row = mysqli_fetch_array($getCap_trim)) { 
        $cap_trim=$row['t_mens'];
        $cap_cantine_trim=$row['t_mens_cantine'];
        $cap_transport_trim=$row['t_mens_transport'];
        $cap_scolarite_trim=$row['t_mens_scolarite'];
    }
    while ($row = mysqli_fetch_array($getCap_ann)) { 
        $cap_ann=$row['t_mens'];
        $cap_cantine_ann=$row['t_mens_cantine'];
        $cap_transport_ann=$row['t_mens_transport'];
        $cap_scolarite_ann=$row['t_mens_scolarite'];
    }

    $cap=$cap_mens+$cap_trim+$cap_ann;

    $cap_cantine=$cap_cantine_mens+$cap_cantine_trim+$cap_cantine_ann;
    $cap_transport=$cap_transport_mens+$cap_transport_trim+$cap_transport_ann;
    $cap_scolarite=$cap_scolarite_mens+$cap_scolarite_trim+$cap_scolarite_ann;

    // echo $cap.'</br>';
    // echo $cap_cantine.'</br>';
    // echo $cap_transport.'</br>';
    // echo $cap_scolarite.'</br>';die;


    // CAP cycle
// Prescolaire
    $getCap_pres_mens=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_mensuel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_mensuel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=1 AND mois='$mois'");
    $getCap_pres_trim=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_trimestriel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_trimestriel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=1 AND mois='$mois'");
    $getCap_pres_ann=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_annuel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_annuel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=1 AND mois='$mois'");
    
    while ($row = mysqli_fetch_array($getCap_pres_mens)) { 
        $cap_pres_mens=$row['t_mens'];
    }
    while ($row = mysqli_fetch_array($getCap_pres_trim)) { 
        $cap_pres_trim=$row['t_mens'];
    }
    while ($row = mysqli_fetch_array($getCap_pres_ann)) { 
        $cap_pres_ann=$row['t_mens'];
    }

    $cap_pres=$cap_pres_mens+$cap_pres_trim+$cap_pres_ann;

    // ELementaire
    $getCap_elem_mens=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_mensuel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_mensuel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=2 AND mois='$mois'");
    $getCap_elem_trim=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_trimestriel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_trimestriel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=2 AND mois='$mois'");
    $getCap_elem_ann=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_annuel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_annuel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=2 AND mois='$mois'");

    while ($row = mysqli_fetch_array($getCap_elem_mens)) { 
        $cap_elem_mens=$row['t_mens'];
    }
    while ($row = mysqli_fetch_array($getCap_elem_trim)) { 
        $cap_elem_trim=$row['t_mens'];
    }
    while ($row = mysqli_fetch_array($getCap_elem_ann)) { 
        $cap_elem_ann=$row['t_mens'];
    }

    $cap_elem=$cap_elem_mens+$cap_elem_trim+$cap_elem_ann;


    // Moyen
    $getCap_moy_mens=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_mensuel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_mensuel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=3 AND mois='$mois'");
    $getCap_moy_trim=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_trimestriel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_trimestriel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=3 AND mois='$mois'");
    $getCap_moy_ann=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_annuel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_annuel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=3 AND mois='$mois'");

    while ($row = mysqli_fetch_array($getCap_moy_mens)) { 
        $cap_moy_mens=$row['t_mens'];
    }
    while ($row = mysqli_fetch_array($getCap_moy_trim)) { 
        $cap_moy_trim=$row['t_mens'];
    }
    while ($row = mysqli_fetch_array($getCap_moy_ann)) { 
        $cap_moy_ann=$row['t_mens'];
    }

    $cap_moy=$cap_moy_mens+$cap_moy_trim+$cap_moy_ann;

    // Secondaire
    $getCap_sec_mens=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_mensuel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_mensuel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=4 AND mois='$mois'");
    $getCap_sec_trim=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_trimestriel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_trimestriel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=4 AND mois='$mois'");
    $getCap_sec_ann=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_annuel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_annuel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=4 AND mois='$mois'");
   
    while ($row = mysqli_fetch_array($getCap_sec_mens)) { 
        $cap_sec_mens=$row['t_mens'];
    }
    while ($row = mysqli_fetch_array($getCap_sec_trim)) { 
        $cap_sec_trim=$row['t_mens'];
    }
    while ($row = mysqli_fetch_array($getCap_sec_ann)) { 
        $cap_sec_ann=$row['t_mens'];
    }

    $cap_sec=$cap_sec_mens+$cap_sec_trim+$cap_sec_ann;
// end details niveaux

    // $cap = $cap_pres+$cap_elem+$cap_moy+$cap_sec;

    // pourcentages CAP
    $p_cap_cantine=0;
    $p_cap_transport=0;
    $p_cap_scolarite=0;

    $p_cap_cantine=round((($cap_cantine/$cap)*100),1);
    $p_cap_transport=round((($cap_transport/$cap)*100),1);
    $p_cap_scolarite=round((($cap_scolarite/$cap)*100),1);

    // CAR 
    $getCar_mens= mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_paye_scolarite_mensuel` WHERE mois='$mois'");
    $getCar_trim= mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_paye_scolarite_trimestriel` WHERE mois='$mois'");
    $getCar_ann= mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_paye_scolarite_annuel` WHERE mois='$mois'");

    while ($row = mysqli_fetch_array($getCar_mens)) { 
        $car_mens=$row['t_mens'];
        $car_cantine_mens=$row['t_mens_cantine'];
        $car_transport_mens=$row['t_mens_transport'];
        $car_scolarite_mens=$row['t_mens_scolarite'];
    }
    while ($row = mysqli_fetch_array($getCar_trim)) { 
        $car_tim=$row['t_mens'];
        $car_cantine_trim=$row['t_mens_cantine'];
        $car_transport_trim=$row['t_mens_transport'];
        $car_scolarite_trim=$row['t_mens_scolarite'];
    }
    while ($row = mysqli_fetch_array($getCar_ann)) { 
        $car_ann=$row['t_mens'];
        $car_cantine_ann=$row['t_mens_cantine'];
        $car_transport_ann=$row['t_mens_transport'];
        $car_scolarite_ann=$row['t_mens_scolarite'];
    }

    $car=$car_mens+$car_trim+$car_ann;

    $car_cantine=$car_cantine_mens+$car_cantine_trim+$car_cantine_ann;
    $car_transport=$car_transport_mens+$car_transport_trim+$car_transport_ann;
    $car_scolarite=$car_scolarite_mens+$car_scolarite_trim+$car_scolarite_ann;


    // CAR cycle
// Prescolaire
    $getCar_pres_mens=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_paye_scolarite_mensuel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_mensuel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=1 AND mois='$mois'");
    $getCar_pres_trim=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_paye_scolarite_trimestriel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_trimestriel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=1 AND mois='$mois'");
    $getCar_pres_ann=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_paye_scolarite_annuel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_annuel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=1 AND mois='$mois'");
    
    while ($row = mysqli_fetch_array($getCar_pres_mens)) { 
        $car_pres_mens=$row['t_mens'];
    }
    while ($row = mysqli_fetch_array($getCar_pres_trim)) { 
        $car_pres_trim=$row['t_mens'];
    }
    while ($row = mysqli_fetch_array($getCar_pres_ann)) { 
        $car_pres_ann=$row['t_mens'];
    }

    $car_pres=$car_pres_mens+$car_pres_trim+$car_pres_ann;

    // ELementaire
    $getCar_elem_mens=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_paye_scolarite_mensuel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_mensuel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=2 AND mois='$mois'");
    $getCar_elem_trim=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_paye_scolarite_trimestriel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_trimestriel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=2 AND mois='$mois'");
    $getCar_elem_ann=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_paye_scolarite_annuel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_annuel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=2 AND mois='$mois'");

    while ($row = mysqli_fetch_array($getCar_elem_mens)) { 
        $car_elem_mens=$row['t_mens'];
    }
    while ($row = mysqli_fetch_array($getCar_elem_trim)) { 
        $car_elem_trim=$row['t_mens'];
    }
    while ($row = mysqli_fetch_array($getCar_elem_ann)) { 
        $car_elem_ann=$row['t_mens'];
    }

    $car_elem=$car_elem_mens+$car_elem_trim+$car_elem_ann;


    // Moyen
    $getCar_moy_mens=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_paye_scolarite_mensuel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_mensuel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=3 AND mois='$mois'");
    $getCar_moy_trim=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_paye_trimestriel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_trimestriel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=3 AND mois='$mois'");
    $getCar_moy_ann=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_paye_scolarite_annuel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_annuel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=3 AND mois='$mois'");

    while ($row = mysqli_fetch_array($getCar_moy_mens)) { 
        $car_moy_mens=$row['t_mens'];
    }
    while ($row = mysqli_fetch_array($getCar_moy_trim)) { 
        $car_moy_trim=$row['t_mens'];
    }
    while ($row = mysqli_fetch_array($getCar_moy_ann)) { 
        $car_moy_ann=$row['t_mens'];
    }

    $car_moy=$car_moy_mens+$car_moy_trim+$car_moy_ann;

    // Secondaire
    $getCar_sec_mens=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_paye_scolarite_mensuel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_mensuel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=4 AND mois='$mois'");
    $getCar_sec_trim=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_paye_scolarite_trimestriel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_trimestriel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=4 AND mois='$mois'");
    $getCar_sec_ann=mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_payer_scolarite_annuel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_annuel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=4 AND mois='$mois'");
   
    while ($row = mysqli_fetch_array($getCar_sec_mens)) { 
        $car_sec_mens=$row['t_mens'];
    }
    while ($row = mysqli_fetch_array($getCar_sec_trim)) { 
        $car_sec_trim=$row['t_mens'];
    }
    while ($row = mysqli_fetch_array($getCar_sec_ann)) { 
        $car_sec_ann=$row['t_mens'];
    }

    $car_sec=$car_sec_mens+$car_sec_trim+$car_sec_ann;

    $car = $car_pres+$car_elem+$car_moy+$car_sec;
// end niveau car


    // pourcentages CAR
    $p_car_cantine=0;
    $p_car_transport=0;
    $p_car_scolarite=0;

    $p_car_cantine=round((($car_cantine/$car)*100),1);
    $p_car_transport=round((($car_transport/$car)*100),1);
    $p_car_scolarite=round((($car_scolarite/$car)*100),1);

    // pourcentage 

    $p_g_r=0;
    $p_g_r=round((($car/$cap)*100),1);

?>
<div class="main-content app-content mt-0">
                <div class="side-app">

                    <!-- CONTAINER -->
                    <div class="main-container container-fluid">

                        

                        <!-- PAGE-HEADER -->
                        <div class="page-header">
                            <h1 class="page-title">Chiffre d'affaires Mensuel</h1>
                            <div>
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">Accueil</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Tableau de bord</li>
                                </ol>
                            </div>
                        </div>
                        <!-- PAGE-HEADER END -->
                        <!-- ROW OPEN -->
                
                            <form action="server_ca.php" method="POST">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <!-- <label><strong>Selectionner un mois ?</strong></label> -->
                                        <select name="mois" class="form-control form-select">
                                            <option value="" selected disabled>Selectioner un mois</option>
                                            <option value="Octobre">Octobre</option>
                                            <option value="Novembre">Novembre</option>
                                            <option value="Decembre">Decembre</option>
                                            <option value="Janvier">Janvier</option>     
                                            <option value="Fevrier">Fevrier</option>     
                                            <option value="Mars">Mars</option>
                                            <option value="Avril">Avril</option>
                                            <option value="Mai">Mai</option>

                                        </select>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <!-- <label><strong>&nbsp;</strong></label> -->
                                        <button type="submit" style="color:black; font-weight:bold"  class="btn btn-success" name="voirCamois">Voir le chiffre</button>
                                    </div>
                                </div>
                            </form>
                           
                            <div class="row"><p></p></div> 
                            <!-- Previsionnel -->
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title fw-semibold">Prévisionnel</h4>
                                            </div>
                                            <div class="card-body pb-0" style="background-color:#F7F7F7">
                                                <div class="col-xl-12 col-md-12 col-lg-12">
                                                    <div class="card">
                                                        <div class="card-body text-center">
                                                            <h4 style="color:darkred; font-weight:bold" class="">Prévision <?php echo $mois;?></h4>
                                                            <h3 class="text-dark counter mt-0 mb-3 number-font"><?php echo number_format($cap, 0, ',', ' ').' XOF';?></h3>
                                                            <div class="progress h-1 mt-0 mb-2">
                                                                <div class="progress-bar progress-bar-striped bg-primary" style="width: 100%;" role="progressbar"></div>
                                                            </div>
                                                            <!-- <div class="row mt-4">
                                                                <div class="col text-center"> <span class="text-muted"><b>Scolarite</b></span>
                                                                    <h6 class="fw-normal mt-2 mb-0 number-font1"><b><?php //echo number_format($cap_scolarite, 0, ',', ' ');?></b></h6>
                                                                </div>
                                                                <div class="col text-center"> <span class="text-muted"><b>Cantine</b></span>
                                                                    <h6 class="fw-normal mt-2 mb-0 number-font2"><b><?php //echo number_format($cap_cantine, 0, ',', ' ');?></b></h6>
                                                                </div>
                                                                <div class="col text-center"> <span class="text-muted"><b>Transport</b></span>
                                                                    <h6 class="fw-normal mt-2 mb-0 number-font3"><b><?php //echo number_format($cap_transport, 0, ',', ' ');?></b></h6>
                                                                </div>
                                                            </div> -->
                                                        </div>
                                                        <div class="container">

                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <div class="card" style="background-color:#F7F7F7">
                                                                        <div class="card-body p-4">
                                                                            <h4 class="mb-2 fw-normal mt-2"><?php echo number_format($cap_cantine, 0, ',', ' ').' F CFA';?></h4>
                                                                            <h6 class="fw-normal mb-0"><b> Cantine (<strong style="color:brown"><?php echo $p_cap_cantine.'%';?></strong>)</b></h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="card" style="background-color:#F7F7F7">
                                                                        <div class="card-body p-4">
                                                                        <h4 class="mb-2 fw-normal mt-2"><?php echo number_format($cap_transport, 0, ',', ' ').' F CFA';?></h4>
                                                                            <h6 class="fw-normal mb-0"><b> Transport (<strong style="color:brown"><?php echo $p_cap_transport.'%';?></strong>)</b></h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12 text-center">
                                                                    <div class="card" style="background-color:#F7F7F7">
                                                                        <div class="card-body p-4">
                                                                        <h4 class="mb-2 fw-normal mt-2"><?php echo number_format($cap_scolarite, 0, ',', ' ').' F CFA';?></h4>
                                                                            <h6 class="fw-normal mb-0"><b> Scolarite (<strong style="color:brown"><?php echo $p_cap_scolarite.'%';?></strong>)</b></h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                              
                                                            </div>
                                                
                                                        </div>
                                                        
                                                        
                                                        </div>
                                                    
                                                </div>
                                            </div>

                                            <!-- cycle -->
                                   

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title fw-semibold">Réalisé</h4>
                                            </div>
                                            <div class="card-body pb-0" style="background-color:#F7F7F7">
                                                <div class="col-xl-12 col-md-12 col-lg-12">
                                                    <div class="card">
                                                        <div class="card-body text-center">
                                                            <h4 style="color:green; font-weight:bold" class="">Réalisé <?php echo $mois;?></h4>
                                                            <h3 class="text-dark counter mt-0 mb-3 number-font"><?php echo number_format($car, 0, ',', ' ').' XOF';?></h3>
                                                            <div class="progress h-1 mt-0 mb-2">
                                                                <div class="progress-bar progress-bar-striped bg-success" style="width: <?php echo $p_g_r.'%';?>;" role="progressbar"></div>
                                                            </div>
                                                            <!-- <div class="row mt-4">
                                                                <div class="col text-center"> <span class="text-muted"><b>Scolarite</b></span>
                                                                    <h6 class="fw-normal mt-2 mb-0 number-font1"><b><?php //echo number_format($car_scolarite, 0, ',', ' ');?></b></h6>
                                                                </div>
                                                                <div class="col text-center"> <span class="text-muted"><b>Cantine</b></span>
                                                                    <h6 class="fw-normal mt-2 mb-0 number-font2"><b><?php //echo number_format($car_cantine, 0, ',', ' ');?></b></h6>
                                                                </div>
                                                                <div class="col text-center"> <span class="text-muted"><b>Transport</b></span>
                                                                    <h6 class="fw-normal mt-2 mb-0 number-font3"><b><?php //echo number_format($car_transport, 0, ',', ' ');?></b></h6>
                                                                </div>
                                                            </div> -->
                                                        </div>

                                                        <div class="container">

                                                        <div class="row">
                                                                <div class="col-6">
                                                                    <div class="card" style="background-color:#F7F7F7">
                                                                        <div class="card-body p-4">
                                                                            <h4 class="mb-2 fw-normal mt-2"><?php echo number_format($car_cantine, 0, ',', ' ').' F CFA';?></h4>
                                                                            <h6 class="fw-normal mb-0"><b> Cantine (<strong style="color:brown"><?php echo $p_car_cantine.'%';?></strong>)</b></h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="card" style="background-color:#F7F7F7">
                                                                        <div class="card-body p-4">
                                                                        <h4 class="mb-2 fw-normal mt-2"><?php echo number_format($car_transport, 0, ',', ' ').' F CFA';?></h4>
                                                                            <h6 class="fw-normal mb-0"><b> Transport (<strong style="color:brown"><?php echo $p_car_transport.'%';?></strong>)</b></h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12 text-center">
                                                                    <div class="card" style="background-color:#F7F7F7">
                                                                        <div class="card-body p-4">
                                                                        <h4 class="mb-2 fw-normal mt-2"><?php echo number_format($car_scolarite, 0, ',', ' ').' F CFA';?></h4>
                                                                            <h6 class="fw-normal mb-0"><b> Scolarite (<strong style="color:brown"><?php echo $p_car_scolarite.'%';?></strong>)</b></h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                              
                                                            </div>
                                                
                                                        </div>

                                                    </div>
                                                    
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Realise -->
                        </div>
                            </div>
                            <!-- COL END -->
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xl-3">
                                <div class="card overflow-hidden">
                                    <!-- <div class="card-body pb-0 bg-recentorder">
                                         <h3 class="card-title text-white">Suivi indicateur </h3> -->
                                        <!-- <div class="chartjs-wrapper-demo">
                                            <canvas id="recentorders"></canvas>
                                        </div> 
                                    </div> -->
                                    <div id="flotback-chart" class="flot-background"></div>
                                    <!-- <div class="card-body">
                                        <div class="d-flex mb-4 mt-3">
                                            <div
                                                class="avatar avatar-md bg-secondary-transparent text-secondary bradius me-3">
                                                <i class="fe fe-check"></i>
                                            </div>
                                            <div class="">
                                                <h6 class="mb-1 fw-semibold">Indicateur 1</h6>
                                                <p class="fw-normal fs-12"> <span class="text-success">6.5%</span>
                                                    evolution </p>
                                            </div>
                                            <div class=" ms-auto my-auto">
                                                <p class="fw-bold fs-20"> Chiffre </p>
                                            </div>
                                        </div>
                                        <div class="d-flex">
                                            <div class="avatar  avatar-md bg-pink-transparent text-pink bradius me-3">
                                                <i class="fe fe-x"></i>
                                            </div>
                                            <div class="">
                                                <h6 class="mb-1 fw-semibold">Indicateur 2</h6>
                                                <p class="fw-normal fs-12"> <span class="text-success">22%</span>
                                                    evolution </p>
                                            </div>
                                            <div class=" ms-auto my-auto">
                                                <p class="fw-bold fs-20 mb-0"> Chiffre </p>
                                            </div>
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                            <!-- COL END -->
                        </div>
                        <!-- ROW-2 END

                    </div>
                     CONTAINER END -->
                </div>
            </div>