<?php
// Remplissage des classes...
$getEffectifAbonnes = mysqli_query($con, "SELECT abonnements_transport.bus, bus.nom_bus, COUNT(matricule) as nbEleve, bus.capacite FROM abonnements_transport INNER JOIN bus ON bus.code_bus=abonnements_transport.bus GROUP BY abonnements_transport.bus, capacite, nom_bus");


// STATISTIQUES 

$nbInscrits=0;
$nbAbonnesTransport=0;
$nbBus=0;
$capacite_cumulee=0;
$taux_remplissage=0;
$nb_localite=0;

// Nb Inscrits
$getNbInscrits = mysqli_query($con, "SELECT COUNT(matricule) as nbInscrits FROM eleves24 where anneeScolaire='$anneeScolaire'");
while ($row = mysqli_fetch_array($getNbInscrits)) { 
    $nbInscrits=$row['nbInscrits'];
}

// Transport abonnement
$getAbonnementTransport = mysqli_query($con, "SELECT COUNT(matricule) as nbAbTransport FROM `abonnements_transport` WHERE abonnement=1");
while ($row = mysqli_fetch_array($getAbonnementTransport)) { 
    $nbAbonnesTransport=$row['nbAbTransport'];
}

// BUS
$getBus= mysqli_query($con, "SELECT COUNT(id) as nbBus FROM `bus`");
while ($row = mysqli_fetch_array($getBus)) { 
    $nbBus=$row['nbBus'];
}

// BUS
$getLocalites= mysqli_query($con, "SELECT COUNT(id) as nbL FROM `localites`");
while ($row = mysqli_fetch_array($getLocalites)) { 
    $nb_localite=$row['nbL'];
}

// CC
$getCc= mysqli_query($con, "SELECT SUM(capacite) as cc FROM `bus`");
while ($row = mysqli_fetch_array($getCc)) { 
    $capacite_cumulee=$row['cc'];
}

$taux_remplissage=round((($nbAbonnesTransport/$capacite_cumulee)*100),1);


// Scolarite
    // Mensuel
    $cible_scolarite_mensuel=0;
    $getCaCibleScolariteMensuel= mysqli_query($con, "SELECT SUM(total) as t_mens FROM `m_a_payer_scolarite_mensuel_ref`");

    while ($row = mysqli_fetch_array($getCaCibleScolariteMensuel)) { 
        $cible_scolarite_mensuel=$row['t_mens'];
    }

     // Trimestre
     $cible_scolarite_trimestre=0;
     $getCaCibleScolariteTrimestre= mysqli_query($con, "SELECT SUM(total) as t_trim FROM `m_a_payer_scolarite_trimestriel_ref`");
 
     while ($row = mysqli_fetch_array($getCaCibleScolariteTrimestre)) { 
        $cible_scolarite_trimestre=$row['t_trim'];
     }
      // Annuel
      $cible_scolarite_annuel=0;
      $getCaCibleScolariteAnnuel= mysqli_query($con, "SELECT SUM(total) as t_ann FROM `m_a_payer_scolarite_annuel_ref`");
  
      while ($row = mysqli_fetch_array($getCaCibleScolariteAnnuel)) { 
        $cible_scolarite_annuel=$row['t_ann'];
      }

// Chiffre d'affaire Cible 
$ca_cible=$cible_inscription+$cible_scolarite_mensuel+$cible_scolarite_trimestre+$cible_scolarite_annuel;


// Encaissement total
    // Encaissement Inscription
    $encaissement_inscription=0;
    $getEncaissementInscription= mysqli_query($con, "SELECT SUM(total) as t_enc_ins FROM `m_paye_inscription`;");

    while ($row = mysqli_fetch_array($getEncaissementInscription)) { 
        $encaissement_inscription=$row['t_enc_ins'];
    }

    // encaissement droit d'inscription
    $encaissement_droit_inscription = 0;
    $getEncaissementDroitInscription= mysqli_query($con, "SELECT SUM(frais_inscription) as d_ins FROM `m_paye_inscription`;");

    while ($row = mysqli_fetch_array($getEncaissementDroitInscription)) { 
        $encaissement_droit_inscription=$row['d_ins'];
    }

      // encaissement tenue
      $encaissement_tenue=0;
      $getEncaissementTenue= mysqli_query($con, "SELECT SUM(tenue) as tenue FROM `m_paye_inscription`;");
  
      while ($row = mysqli_fetch_array($getEncaissementTenue)) { 
          $encaissement_tenue=$row['tenue'];
      }

    // Encaissement Frais de service
 
    $getEncaissementFs= mysqli_query($con, "SELECT SUM(frais_service) as f_s FROM `m_paye_inscription`;");

    while ($row = mysqli_fetch_array($getEncaissementFs)) { 
        $total_f_service=$row['f_s'];
    }

    // Scolarite

    // Mensuel
    $encaissement_scolarite_mensuel=0;
    $getEncaissementScolariteMensuel= mysqli_query($con, "SELECT SUM(total) as t_mens FROM `m_paye_scolarite_mensuel`");

    while ($row = mysqli_fetch_array($getEncaissementScolariteMensuel)) { 
        $encaissement_scolarite_mensuel=$row['t_mens'];
    }

     // Trimestre
     $encaissement_scolarite_trimestriel=0;
     $getEncaissementScolariteTrimestre= mysqli_query($con, "SELECT SUM(total) as t_trim FROM `m_paye_scolarite_trimestriel`");
 
     while ($row = mysqli_fetch_array($getEncaissementScolariteTrimestre)) { 
         $encaissement_scolarite_trimestriel=$row['t_trim'];
     }
      // Annuel
      $encaissement_scolarite_annuel=0;
    $getEncaissementScolariteAnnuel= mysqli_query($con, "SELECT SUM(total) as t_ann FROM `m_paye_scolarite_annuel`");

    while ($row = mysqli_fetch_array($getEncaissementScolariteAnnuel)) { 
        $encaissement_scolarite_annuel=$row['t_ann'];
    }

// Encaissement frais de scolarite mensuel
  // Mensuel
  $encaissement_scol_mensuel=0;
  $getEncaissementScolMensuel= mysqli_query($con, "SELECT SUM(scolarite) as t_mens FROM `m_paye_scolarite_mensuel`");

  while ($row = mysqli_fetch_array($getEncaissementScolMensuel)) { 
      $encaissement_scol_mensuel=$row['t_mens'];
  }

   // Trimestre
   $encaissement_scol_trimestriel=0;
   $getEncaissementScolTrimestre= mysqli_query($con, "SELECT SUM(scolarite) as t_trim FROM `m_paye_scolarite_trimestriel`");

   while ($row = mysqli_fetch_array($getEncaissementScolTrimestre)) { 
       $encaissement_scol_trimestriel=$row['t_trim'];
   }
    // Annuel
    $encaissement_scol_annuel=0;
  $getEncaissementScolAnnuel= mysqli_query($con, "SELECT SUM(scolarite) as t_ann FROM `m_paye_scolarite_annuel`");

  while ($row = mysqli_fetch_array($getEncaissementScolAnnuel)) { 
      $encaissement_scol_annuel=$row['t_ann'];
  }

//Encaissement total scolarite
$total_f_scolarite=$encaissement_scolarite_mensuel+$encaissement_scolarite_trimestriel+$encaissement_scolarite_annuel;
$total_f_mensualite=$encaissement_scol_mensuel+ $encaissement_scol_trimestriel+$encaissement_scol_annuel;
//Encaissement Total
$total_encaissements=$encaissement_inscription+ $encaissement_scolarite_mensuel+$encaissement_scolarite_trimestriel+$encaissement_scolarite_annuel;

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

 while ($row = mysqli_fetch_array($getEncaissementCantineMensuel)) { 
     $encaissement_cantine_mensuel=$row['t_cantine'];
 }

  // Trimestre
  $encaissement_cantine_trimestriel=0;
  $getEncaissementCantineTrimestre= mysqli_query($con, "SELECT SUM(cantine) as t_cantine FROM `m_paye_scolarite_trimestriel`");

  while ($row = mysqli_fetch_array($getEncaissementCantineTrimestre)) { 
      $encaissement_cantine_trimestriel=$row['t_cantine'];
  }
   // Annuel
   $encaissement_cantine_annuel=0;
 $getEncaissementCantineAnnuel= mysqli_query($con, "SELECT SUM(cantine) as t_cantine FROM `m_paye_scolarite_annuel`");

 while ($row = mysqli_fetch_array($getEncaissementCantineAnnuel)) { 
     $encaissement_cantine_annuel=$row['t_cantine'];
 }
  // Mensuel
  $encaissement_cantine_mensuel=0;
  $getEncaissementCantineMensuel= mysqli_query($con, "SELECT SUM(cantine) as t_cantine FROM `m_paye_scolarite_mensuel`");
 
  while ($row = mysqli_fetch_array($getEncaissementCantineMensuel)) { 
      $encaissement_cantine_mensuel=$row['t_cantine'];
  }

// Cumule Revenu Transport
 // Mensuel
 $encaissement_transport_mensuel=0;
 $getEncaissementTransportMensuel= mysqli_query($con, "SELECT SUM(transport) as t_transport FROM `m_paye_scolarite_mensuel`");

 while ($row = mysqli_fetch_array($getEncaissementTransportMensuel)) { 
     $encaissement_transport_mensuel=$row['t_transport'];
 }

   // Trimestre
   $encaissement_transport_trimestriel=0;
   $getEncaissementTransportTrimestre= mysqli_query($con, "SELECT SUM(transport) as t_transport FROM `m_paye_scolarite_trimestriel`");
 
   while ($row = mysqli_fetch_array($getEncaissementTransportTrimestre)) { 
       $encaissement_transport_trimestriel=$row['t_transport'];
   }
    // Annuel
    $encaissement_transport_annuel=0;
  $getEncaissementTransportAnnuel= mysqli_query($con, "SELECT SUM(transport) as t_transport FROM `m_paye_scolarite_annuel`");
 
  while ($row = mysqli_fetch_array($getEncaissementTransportAnnuel)) { 
      $encaissement_transport_annuel=$row['t_transport'];
  }

  // Cumule Cantine et Transport
  $total_f_cantine=$encaissement_cantine_mensuel+$encaissement_cantine_trimestriel+$encaissement_cantine_annuel;
  $total_f_transport=$encaissement_transport_mensuel+$encaissement_transport_trimestriel+$encaissement_transport_annuel;

  // Encaissement droit inscription
  // Pourcentages
  // Encaissement globale
  // pourcentage CA
    $p_encaissements=0;
    $p_dettes=0;
    $p_f_inscription=0;
    $p_f_scolarite=0;
    $p_f_service=0;
    $p_f_transport=0;
    $p_f_cantine=0;
    $p_f_d_inscription=0;
    $p_f_mensualite=0;
   
    if ($ca_cible==0) $ca_cible=1;
    $p_encaissements=round((($total_encaissements/$ca_cible)*100),1);
    $p_dettes=round((($total_dettes/$ca_cible)*100),1);
    $p_f_inscription=round((($total_f_inscription/$ca_cible)*100),1);
    $p_f_scolarite=round((($total_f_scolarite/$ca_cible)*100),1);
    $p_f_service=round((($total_f_service/$ca_cible)*100),1);
    $p_f_transport=round((($total_f_transport/$ca_cible)*100),1);
    $p_f_cantine=round((($total_f_cantine/$ca_cible)*100),1);
    $p_f_d_inscription=round((($encaissement_droit_inscription/$ca_cible)*100),1);
    $p_f_mensualite=round((($total_f_mensualite/$ca_cible)*100),1);
    $p_f_tenue=round((($encaissement_tenue/$ca_cible)*100),1);
    if ($ca_cible==1) $ca_cible=0;
?>
<div class="main-content app-content mt-0">
                <div class="side-app">

                    <!-- CONTAINER -->
                    <div class="main-container container-fluid">

                        <!-- PAGE-HEADER -->
                        <div class="page-header">
                            <h1 class="page-title">Tableau de bord Transport</h1>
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
                            <div class="col-sm-12 col-md-6 col-lg-6 col-xl-4">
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
                            <div class="col-sm-12 col-md-6 col-lg-6 col-xl-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-order">
                                            <!-- <h6 class="mb-2">Orders</h6> -->
                                            <h2 class="text-end"><i class="fa fa-tags float-start text-warning text-warning-shadow border-solid border-warning brround p-3"></i><span><?php echo $nbAbonnesTransport; ?></span></h2>
                                            <p class="mb-0 pt-5"><strong>Nombre d'abonnès</strong></p>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                            <!-- COL END -->
                            <div class="col-sm-12 col-md-6 col-lg-6 col-xl-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-widget">
                                            <!-- <h6 class="mb-2">Total Profit</h6> -->
                                            <h2 class="text-end"><i class="fa fa-bus icon-size float-start text-success text-success-shadow border-solid border-success brround p-3"></i><span><?php echo $nbBus;?></span></h2>
                                            <p class="mb-0 pt-5"><strong>Nombre de Bus</strong></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ROW END -->
                        <!-- ROW-2 -->
                        <!-- ROW-1 -->
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xl-12">
                                <div class="row">
                                    <div class="col-lg-6 col-md-12 col-sm-12 col-xl-4">
                                        <div class="card overflow-hidden">
                                            <div class="card-body">
                                                <div class="d-flex">
                                                    <div class="mt-2">
                                                        <h6 class=""><strong>Capacité cumulée des bus</strong></br></h6>
                                                        <h3 class="mb-0 number-font"><?php echo $capacite_cumulee;?> </h3>
                                                        <div class="progress h-2 mt-2 mb-2">
                                                        <div class="progress-bar bg-primary" style="width: <?php echo $p_f_d_inscription;?>%;" role="progressbar"></div>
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
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xl-4">
                                        <div class="card overflow-hidden">
                                            <div class="card-body">
                                                <div class="d-flex">
                                                    <div class="mt-2">
                                                        <h6 class=""><strong>Remplissage</strong></br><small style="font-weight:bold; color:red; font-size:14px"><?php echo $taux_remplissage;?>%</small></h6>
                                                        <h5 class="mb-0 number-font"><?php echo $nbAbonnesTransport. ' eleves';?></h5>
                                                        <div class="progress h-2 mt-2 mb-2">
                                                        <div class="progress-bar" style="width: <?php echo $taux_remplissage;?>%;"></div>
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
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xl-4">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="card-widget">
                                                    <!-- <h6 class="mb-2">Total Profit</h6> -->
                                                    <h2 class="text-end"><i class="fa fa-map-marker float-start text-primary text-primary-shadow border-solid border-primary brround p-3"></i><span><?php echo $nb_localite;?></span></h2>
                                                    <p class="mb-0 pt-5"><strong>Nombre de Localités</strong></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title fw-semibold">Taux de remplissage des bus</h4>
                                            </div>
                                            <div class="card-body pb-0" style="background-color:#F7F7F7">
                                                <!-- <h2 class="card-title fw-semibold" style="text-align:center">Secondaire</h2> -->
                                                </br>
                                                <?php include ('remplissage_bus.php');?>
                                                    <hr style="background-color:#444444">                 
                                                </br>
                                            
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