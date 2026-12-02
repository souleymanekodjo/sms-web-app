<?php


// Remplissage des classes...
$getEffectifSecondaire = mysqli_query($con, "SELECT COUNT(matricule) as nbEleve, classes.nom_classe, eleves25.idClasse, ref_classes.effectif_max FROM `eleves25` INNER JOIN classes ON classes.idClasse=eleves25.idClasse INNER JOIN ref_classes on ref_classes.code_classe=classes.code_classe INNER JOIN niveau ON niveau.idNiveau=ref_classes.niveau WHERE eleves25.anneeScolaire='2024-2025' and niveau.idNiveau=2 GROUP BY classes.nom_classe, eleves25.idClasse;");
$getEffectifMoyen = mysqli_query($con, "SELECT COUNT(matricule) as nbEleve, classes.nom_classe, eleves25.idClasse, ref_classes.effectif_max FROM `eleves25` INNER JOIN classes ON classes.idClasse=eleves25.idClasse INNER JOIN ref_classes on ref_classes.code_classe=classes.code_classe INNER JOIN niveau ON niveau.idNiveau=ref_classes.niveau WHERE eleves25.anneeScolaire='2024-2025' and niveau.idNiveau=1 GROUP BY classes.nom_classe, eleves25.idClasse;");
// STATISTIQUES 

$nbInscrits=0;
$nbClasses=0;
$nbAbonnesCantine=0;
$nbAbonnesTransport=0;
$ca_cible=0;
$total_encaissements=0;
$total_dettes=0;
$total_f_inscription;
$total_f_service=0;
$total_f_scolarite=0;
$total_f_cantine=0;
$total_f_transport=0;
if ($ca_cible==0) $ca_cible=1;


// Nb Inscrits
$getNbInscrits = mysqli_query($con, "SELECT COUNT(matricule) as nbInscrits FROM eleves25 where anneeScolaire='$anneeScolaire'");
if ($getNbInscrits)
while ($row = mysqli_fetch_array($getNbInscrits)) { 
    $nbInscrits=$row['nbInscrits'];
}

// NB classe
$getNbClasse = mysqli_query($con, "SELECT COUNT(idClasse) as nbClasses FROM classes");
while ($row = mysqli_fetch_array($getNbClasse)) { 
    $nbClasses=$row['nbClasses'];
}

// Chiffre d'affaire cible
// Inscription
$cible_inscription = 0;
$getCaCibleInscription = mysqli_query($con, "SELECT SUM(droit_inscription) as t_inscription, SUM(pharmacie) as t_pharmacie, SUM(tenue) as t_tenue, SUM(repro) as t_repro FROM `m_a_payer_inscription`;");
if ($getCaCibleInscription && mysqli_num_rows($getCaCibleInscription) > 0) {
    while ($row = mysqli_fetch_array($getCaCibleInscription)) {
        $cible_d_inscription = $row['t_inscription'];
        $cible_tenue = $row['t_tenue'];
        $cible_pharmacie = $row['t_pharmacie'];
        $cible_repro = $row['t_repro'];
    }
} else {
    $cible_d_inscription = 0;
    $cible_tenue = 0;
    $cible_pharmacie = 0;
    $cible_repro = 0;
}
$cible_inscription=$cible_d_inscription+$cible_tenue+$cible_pharmacie+$cible_repro;


// Scolarite
    // Mensuel
    $cible_scolarite_mensuel=0;
    $getCaCibleScolariteMensuel= mysqli_query($con, "SELECT SUM(total) as t_mens FROM `m_a_payer_scolarite_mensuel_ref`");

    while ($row = mysqli_fetch_array($getCaCibleScolariteMensuel)) { 
        $cible_scolarite_mensuel=$row['t_mens'];
    }


// Chiffre d'affaire Cible 
$ca_cible=$cible_inscription+$cible_scolarite_mensuel;


// Encaissement total (droit inscription, tenue, pharmacie, repro)
$cum_inscription = 0;
$getPayementsWs = mysqli_query($con, "SELECT SUM(frais_inscription) as t_inscription from `m_paye_inscription`;");

if ($getPayementsWs) {
    if (mysqli_num_rows($getPayementsWs) > 0) {
        while ($row = mysqli_fetch_array($getPayementsWs)) {
            $cumule_inscription = isset($row['t_inscription']) ? $row['t_inscription'] : 0;
            $cumule_tenue = isset($row['t_tenue']) ? $row['t_tenue'] : 0;
            $cumule_pharmacie = isset($row['t_pharmacie']) ? $row['t_pharmacie'] : 0;
            $cumule_repro =  isset($row['t_repro']) ? $row['t_repro'] : 0;

        }
    } else {
        $cumule_inscription = 0;
        $cumule_tenue = 0;
        $cumule_pharmacie = 0;
        $cumule_repro = 0;
    }
} else {
    //echo "Error: " . mysqli_error($con);
}

$encaissements_inscription=$cumule_inscription+$cumule_tenue+$cumule_pharmacie+$cumule_repro;

// Encaissement frais de scolarite mensuel
  // Mensuel
  // cible   
  $scolarite_mensuel_cible = 0;
  $getScolMensuelCible = mysqli_query($con, "SELECT SUM(scolarite) as t_mens FROM `m_a_payer_scolarite_mensuel_ref`");

  while ($row = mysqli_fetch_array($getScolMensuelCible)) { 
    $scolarite_mensuel_cible=$row['t_mens'];
  }
 // Encaissement
 $encaissement_scol_mensuel=0;
 $getEncaissementScolMensuel= mysqli_query($con, "SELECT SUM(scolarite) as t_mens FROM `m_paye_scolarite_mensuel`");

 while ($row = mysqli_fetch_array($getEncaissementScolMensuel)) { 
     $encaissement_scol_mensuel=$row['t_mens'];
 }   
// Pourcentage scolarite
$p_encaissements_scolarite=0;
 if ($scolarite_mensuel_cible==0) $scolarite_mensuel_cible=1;
$p_encaissements_scolarite=round((($encaissement_scol_mensuel/$scolarite_mensuel_cible)*100),2);

// Pourcentage tenues
$p_encaissements_tenue=0;
if ($cible_tenue==0) $cible_tenue=1;
$p_encaissements_tenue = round((($cumule_tenue/$cible_tenue)*100),2);

//Encaissement Total

$total_encaissements = $encaissements_inscription + $encaissement_scol_mensuel;

// pourcentage encaissements par rapport au CA
$p_encaissements=0;
if ($ca_cible==0) $ca_cible=1;
$p_encaissements=round((($total_encaissements/$ca_cible)*100),2);
$p_f_inscription=0;
if ($cible_d_inscription==0) $cible_d_inscription=1;
$p_f_inscription=round((($cumule_inscription/$cible_d_inscription)*100),2);
// Cumule des dettes

// Inscription
$dettes_inscription=0;
$getDettesInscription= mysqli_query($con, "SELECT SUM(total) as t_dettes_ins FROM `dettes_inscription`");

while ($row = mysqli_fetch_array($getDettesInscription)) { 
    $dettes_inscription=$row['t_dettes_ins'];
}

// Scolarite
$dettes_scolarite=0;
$getDettesScolarite= mysqli_query($con, "SELECT SUM(total) as t_dettes_sco FROM `dettes_scolarite`");

while ($row = mysqli_fetch_array($getDettesScolarite)) { 
    $dettes_scolarite=$row['t_dettes_sco'];
}

$total_dettes=$dettes_inscription+$dettes_scolarite;

// Cumule Revenu Cantine
 // Mensuel
 $encaissement_cantine_mensuel=0;
 $getEncaissementCantineMensuel= mysqli_query($con, "SELECT SUM(cantine) as t_cantine FROM `m_paye_scolarite_mensuel`");
 if ($getEncaissementCantineMensuel) {

     while ($row = mysqli_fetch_array($getEncaissementCantineMensuel)) {
         $encaissement_cantine_mensuel=$row['t_cantine'];

     }
    }

  // Trimestre
  $encaissement_cantine_trimestriel=0;
  $getEncaissementCantineTrimestre= mysqli_query($con, "SELECT SUM(cantine) as t_cantine FROM `m_paye_scolarite_trimestriel`");
if ($getEncaissementCantineTrimestre) {
  while ($row = mysqli_fetch_array($getEncaissementCantineTrimestre)) { 
      $encaissement_cantine_trimestriel=$row['t_cantine'];
  }
}
   // Annuel
   $encaissement_cantine_annuel=0;
 $getEncaissementCantineAnnuel= mysqli_query($con, "SELECT SUM(cantine) as t_cantine FROM `m_paye_scolarite_annuel`");

 if ($getEncaissementCantineAnnuel) {
 while ($row = mysqli_fetch_array($getEncaissementCantineAnnuel)) {
     $encaissement_cantine_annuel=$row['t_cantine'];
 }
}
  // Mensuel
  $encaissement_cantine_mensuel=0;
  $getEncaissementCantineMensuel= mysqli_query($con, "SELECT SUM(cantine) as t_cantine FROM `m_paye_scolarite_mensuel`");
 if ($getEncaissementCantineMensuel) {
  while ($row = mysqli_fetch_array($getEncaissementCantineMensuel)) { 
      $encaissement_cantine_mensuel=$row['t_cantine'];
  }
}

// Cumule Revenu Transport
 // Mensuel
 $encaissement_transport_mensuel=0;
 $getEncaissementTransportMensuel= mysqli_query($con, "SELECT SUM(transport) as t_transport FROM `m_paye_scolarite_mensuel`");
if ($getEncaissementTransportMensuel) {
 while ($row = mysqli_fetch_array($getEncaissementTransportMensuel)) { 
     $encaissement_transport_mensuel=$row['t_transport'];
 }
}

   // Trimestre
   $encaissement_transport_trimestriel=0;
   $getEncaissementTransportTrimestre= mysqli_query($con, "SELECT SUM(transport) as t_transport FROM `m_paye_scolarite_trimestriel`");
 if ($getEncaissementTransportTrimestre) {
   while ($row = mysqli_fetch_array($getEncaissementTransportTrimestre)) { 
       $encaissement_transport_trimestriel=$row['t_transport'];
   }
    }
    // Annuel
    $encaissement_transport_annuel=0;
  $getEncaissementTransportAnnuel= mysqli_query($con, "SELECT SUM(transport) as t_transport FROM `m_paye_scolarite_annuel`");
 if ($getEncaissementTransportAnnuel) {
  while ($row = mysqli_fetch_array($getEncaissementTransportAnnuel)) { 
      $encaissement_transport_annuel=$row['t_transport'];
  }
}

  // Cumule Cantine et Transport
  $total_f_cantine=$encaissement_cantine_mensuel+$encaissement_cantine_trimestriel+$encaissement_cantine_annuel;
  $total_f_transport=$encaissement_transport_mensuel+$encaissement_transport_trimestriel+$encaissement_transport_annuel;

  // Encaissement droit inscription2023-2024
  // Pourcentages
  // Encaissement globale
  // pourcentage CA
    $p_dettes=0;
    $p_f_scolarite=0;
    $p_f_service=0;
    $p_f_transport=0;
    $p_f_cantine=0;
    $p_f_d_inscription=0;
    $p_f_mensualite=0;

    $encaissement_droit_inscription = 0 ;
   
    if ($ca_cible==0) $ca_cible=1;
    $p_dettes=round((($total_dettes/$ca_cible)*100),1);
    if (isset($total_f_scolarite))
    $p_f_scolarite=round((($total_f_scolarite/$ca_cible)*100),1);
    if (isset($total_f_service))
    $p_f_service=round((($total_f_service/$ca_cible)*100),1);
    if (isset($total_f_transport))
    $p_f_transport=round((($total_f_transport/$ca_cible)*100),1);
    if (isset($total_f_cantine))
    $p_f_cantine=round((($total_f_cantine/$ca_cible)*100),1);
    if (isset($cumule_inscription))
    $p_f_d_inscription=round((($encaissement_droit_inscription/$ca_cible)*100),1);
    if (isset($total_f_mensualite))
    $p_f_mensualite=round((($total_f_mensualite/$ca_cible)*100),1);
    if (isset($encaissement_tenue)) {
        $p_f_tenue = round((($encaissement_tenue / $ca_cible) * 100), 1);
    }
    if ($ca_cible==1) $ca_cible=0;
?>
<div class="main-content app-content mt-0">
                <div class="side-app">

                    <!-- CONTAINER -->
                    <div class="main-container container-fluid">

                        <!-- PAGE-HEADER -->
                        <div class="page-header">
                            <h1 class="page-title">Tableau de bord Erudits (2024-2025)</h1>
                            <div>
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">Accueil</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Tableau de bord</li>
                                </ol>
                            </div>
                        </div>
                        <!-- PAGE-HEADER END -->
                        <!-- ROW OPEN -->
                        <div class="row">
                            <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-order">
                                            <!-- <h6 class="mb-2">Orders</h6> -->
                                            <h2 class="text-end"><i class="fa fa-users icon-size float-start text-danger text-danger-shadow border-danger brround p-3"></i><span><?php echo $nbInscrits; ?></span></h2>
                                            <p class="mb-0 pt-5"><strong>Nombre d'inscrits</strong></p>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                            <!-- COL END -->
                            <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-widget">
                                            <!-- <h6 class="mb-2">Total Tax</h6> -->
                                            <h2 class="text-end"><i class="mdi mdi-bank icon-size float-start text-warning text-warning-shadow border-solid border-warning brround p-3"></i><span><?php echo $nbClasses; ?></span></h2>
                                            <p class="mb-0 pt-5"><strong>Nombre de classes</strong></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 col-sm-12 col-xl-3">
                                        <div class="card overflow-hidden">
                                            <div class="card-body">
                                                <div class="d-flex">
                                                    <div class="mt-2">
                                                        <h6 class=""><strong>CA (Cible)</strong></br><small>&nbsp;</small></h6>
                                                        <h5 class="mb-0 number-font"><?php echo number_format($ca_cible, 0, ',', ' ').' XOF';?></h5>
                                                        <div class="progress h-2 mt-2 mb-2">
                                                        <div class="progress-bar" style="width: 100%;"></div>
                                                        </div>
                                                    </div>
                                                    <div class="ms-auto">
                                                        <div class="chart-wrapper mt-1">
                                                            <canvas id="saleschart" class="h-8 w-9 chart-dropshadow">
                                                            </canvas>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                                <!-- <span class="text-muted fs-12"><span class="text-secondary"><i
                                                            class="fe fe-arrow-up-circle  text-secondary"></i> 5%</span>
                                                    Semaine derniere</span> -->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-12 col-xl-3">
                                        <div class="card overflow-hidden">
                                            <div class="card-body">
                                                <div class="d-flex">
                                                    <div class="mt-2">
                                                        <h6 class=""><strong>Encaissements</strong></br><small style="font-weight:bold; color:red"><?php echo $p_encaissements;?>% (CA)</small></h6>
                                                        <h5 class="mb-0 number-font"><?php echo number_format($total_encaissements, 0, ',', ' ').' XOF';?></h5>
                                                        <div class="progress h-2 mt-2 mb-2">
                                                        <div class="progress-bar bg-success" style="width: <?php echo $p_encaissements;?>%;" role="progressbar"></div>
                                                        </div>
                                                    </div>
                                                    <div class="ms-auto">
                                                        <div class="chart-wrapper mt-1">
                                                            <canvas id="leadschart"
                                                                class="h-8 w-9 chart-dropshadow"></canvas>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- <span class="text-muted fs-12"><span class="text-pink"><i
                                                            class="fe fe-arrow-down-circle text-pink"></i> 10%</span>
                                                    Mois dernier</span> -->
                                            </div>
                                        </div>
                                    </div>
                            <!-- COL END -->
                          
                            <!-- COL END -->
                        </div>
                        <!-- ROW END -->
                        <!-- ROW-2 -->
                        <!-- ROW-1 -->
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xl-12">
                                <div class="row">
                                    <!-- FI -->
                                    <div class="col-lg-6 col-md-12 col-sm-12 col-xl-3">
                                        <div class="card overflow-hidden">
                                            <div class="card-body">
                                                <div class="d-flex">
                                                    <div class="mt-2">
                                                        <h6 class=""><strong >Frais Inscription</strong></br><small style="font-weight:bold; color:red"><?php echo $p_f_inscription;?>% (cible)</small></h6>
                                                        <h5 class="mb-0 number-font"><?php echo number_format($cumule_inscription, 0, ',', ' ').' XOF';?> </h5>
                                                        <div class="progress h-2 mt-2 mb-2">
                                                        <div class="progress-bar bg-primary" style="width: <?php echo $p_f_inscription;?>%;" role="progressbar"></div>
                                                        </div>
                                                    </div>
                                                    <div class="ms-auto">
                                                        <div class="chart-wrapper mt-1">
                                                            <canvas id="recentorders"
                                                                class="h-8 w-9 chart-dropshadow"></canvas>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- <span class="text-muted fs-12"><span class="text-warning"><i
                                                            class="fe fe-arrow-up-circle text-warning"></i> 13%</span>
                                                    semaine derniere</span> -->
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Sco -->
                                    <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="card-order">
                                                    <!-- <h6 class="mb-2">Orders</h6> -->
                                                    <h4 class="text-end"><i class="fa fa-graduation-cap icon-size float-start text-danger text-danger-shadow border-danger brround p-3"></i><span style="font-weight:bold"><?php echo number_format($encaissement_scol_mensuel, 0, ',', ' ').' XOF';?></span></h4>
                                                    <p class="mb-0 pt-5"><strong style="font-weight:bold;font-size:20px">Scolarite</strong><span class="float-end" style="font-weight:bold; color:red; font-size:18px"><?php echo $p_encaissements_scolarite;?>%</span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Tenue -->
                                    <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="card-widget">
                                                    <!-- <h6 class="mb-2">Total Tax</h6> -->
                                                    <h4 class="text-end"><i class="fa fa-tags float-start text-warning text-warning-shadow border-solid border-warning brround p-3"></i><span style="font-weight:bold"><?php echo number_format($cumule_tenue, 0, ',', ' ').' XOF';?></span></h4>
                                                    <p class="mb-0 pt-5"><strong style="font-weight:bold;font-size:20px">Tenue</strong><span class="float-end" style="font-weight:bold; color:red; font-size:18px"><?php echo $p_encaissements_tenue;?>%</span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Dettes -->
                                    <div class="col-lg-6 col-md-12 col-sm-12 col-xl-3">
                                        <div class="card overflow-hidden">
                                            <div class="card-body">
                                                <div class="d-flex">
                                                    <div class="mt-2">
                                                        <h6 class=""><strong>Cumule dettes</strong></br><small style="font-weight:bold; color:red"><?php echo $p_dettes;?>% (CA)</small></h6>
                                                        <h5 class="mb-0 number-font"><?php echo number_format($total_dettes, 0, ',', ' ').' XOF';?></h5>
                                                        <div class="progress h-2 mt-2 mb-2">
                                                        <div class="progress-bar bg-danger" style="width: <?php echo $p_dettes;?>%;" role="progressbar"></div>
                                                        </div>
                                                    </div>
                                                    <div class="ms-auto">
                                                        <div class="chart-wrapper mt-1">
                                                            <canvas id="profitchart"
                                                                class="h-8 w-9 chart-dropshadow"></canvas>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- <span class="text-muted fs-12"><span class="text-green"><i
                                                            class="fe fe-arrow-up-circle text-green"></i> 20%</span>
                                                    10 derniers jours</span> -->
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <!-- ROW-1 END -->

                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title fw-semibold">Taux de remplissage des classes (2024-2025)</h4>
                                            </div>
                                            <div class="card-body pb-0" style="background-color:#F7F7F7">
                                                <h2 class="card-title fw-semibold" style="text-align:center">Moyen</h2>
                                                </br>
                                                <?php include ('remplissage_moyen_2025.php'); ?>
                                                </br>  
                                                <hr style="background-color:#444444">                 
                                                </br>
                                                <h2 class="card-title fw-semibold" style="text-align:center">Secondaire</h2>
                                                </br>                             
                                                    
                                                <?php
                                                include ('remplissage_secondaire_2024.php');?>
                                                    <hr style="background-color:#444444">                 
                        
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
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