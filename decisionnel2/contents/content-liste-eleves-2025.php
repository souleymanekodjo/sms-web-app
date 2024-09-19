<?php

$centres= mysqli_query($con, "SELECT * FROM centres");
$queryGetInscripts = "SELECT matricule, prenomEleve, nomEleve, dateNaissanceEleve, nom_classe FROM `eleves25` INNER JOIN classes ON classes.idClasse=eleves25.idClasse WHERE eleves25.anneeScolaire='2024-2025'";

$getInscrits= mysqli_query($con, $queryGetInscripts);

$update=0;

// Nb Inscrits
$getNbInscrits = mysqli_query($con, "SELECT COUNT(matricule) as nbInscrits FROM eleves25 where anneeScolaire='$anneeScolaire'");
while ($row = mysqli_fetch_array($getNbInscrits)) {

    $nbInscrits=$row['nbInscrits'];
}

// Filles garcons
 // Effectifs garcons et filles
 $getEffGetF = mysqli_query($con, "SELECT COUNT(matricule) as eff, sexe FROM `eleves25` WHERE anneeScolaire='$anneeScolaire' GROUP BY sexe");
 $nbGarcons=0;
 $nbFilles=0;

 while ($row = mysqli_fetch_array($getEffGetF)) { 
     if ($row['sexe']=='g') 
     {
         $nbGarcons=$row['eff'];
     }
     else
     {
         $nbFilles=$row['eff'];
     }
 }

 // Pourcentages...
if ($nbInscrits==0) {
    $p_garcons=0;
    $p_filles=0;
} else {
 $p_garcons=round((($nbGarcons/$nbInscrits)*100),1);
 $p_filles=round((($nbFilles/$nbInscrits)*100),1);
}


// NB classe
$getNbClasse = mysqli_query($con, "SELECT COUNT(idClasse) as nbClasses FROM classes");
while ($row = mysqli_fetch_array($getNbClasse)) { 
    $nbClasses=$row['nbClasses'];
}


if (isset($_GET['edit'])) {
    $codeSalle=$_GET['edit'];
    $update=1;
    $reqCandidat= mysqli_query($con, "SELECT 
    salles.codeSalle,
    salles.nom as nomSalle,
    salles.capacite,
    centres.nom as nomCentre,
    centres.codeCentre
    FROM salles inner join centres on centres.codeCentre=salles.codeCentre WHERE salles.codeSalle='$codeSalle'");

    while ($row = mysqli_fetch_array($reqCandidat)) {
        $nomSalle=$row['nomSalle'];
        $capacite=$row['capacite'];
        $codeCentre=$row['codeCentre'];
        $nomCentre=$row['nomCentre'];
     
  
    }


}
if (isset($_GET['delete'])) {
    $codeSalle=$_GET['delete'];
    $update=2;
    $reqCandidat= mysqli_query($con, "SELECT 
    salles.codeSalle,
    salles.nom as nomSalle,
    salles.capacite,
    centres.nom as nomCentre,
    centres.codeCentre
    FROM salles inner join centres on centres.codeCentre=salles.codeCentre WHERE salles.codeSalle='$codeSalle'");

    while ($row = mysqli_fetch_array($reqCandidat)) {
        $nomSalle=$row['nomSalle'];
        $capacite=$row['capacite'];
        $codeCentre=$row['codeCentre'];
        $nomCentre=$row['nomCentre'];
     
    }


}
?>
    <div class="main-content app-content mt-0">
                <div class="side-app">

                    <!-- CONTAINER -->
                    <div class="main-container container-fluid">

                        <!-- PAGE-HEADER -->
                        <div class="page-header">
                            <h1 class="page-title">Suivi Inscription</h1>
                            <div>
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">Inscriptions</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Liste</li>
                                </ol>
                            </div>
                        </div>

                        <!-- Edit END -->
                        <!-- PAGE-HEADER END -->
                        <div class="row row-sm">
                            <!-- ROW OPEN -->
                        <div class="row">
                            <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-order">
                                            <!-- <h6 class="mb-2">Orders</h6> -->
                                            <h2 class="text-end"><i class="fa fa-users icon-size float-start text-danger text-danger-shadow border-danger brround p-3"></i><span style="font-weight:bold"><?php echo $nbInscrits;?></span></h2>
                                            <p class="mb-0 pt-5"><strong>Effectif Total</strong></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                           
                            <!-- COL END -->
                            <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-widget">
                                            <!-- <h6 class="mb-2">Total Profit</h6> -->
                                            <h2 class="text-end"><i class="fa fa-male float-start text-primary text-primary-shadow border-solid border-primary brround p-3"></i><span style="font-weight:bold"><?php echo $nbGarcons;?></span></h2>
                                            <p class="mb-0 pt-5"><strong>Garcons</strong><span class="float-end" style="font-weight:bold; color:red"><?php echo $p_garcons;?>% (CA)</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- COL END -->
                            <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-widget">
                                            <!-- <h6 class="mb-2">Total Sales</h6> -->
                                            <h2 class="text-end"><i class="fa fa-female icon-size float-start text-pink border-solid border-pink brround p-3"></i><span style="font-weight:bold"><?php echo $nbFilles;?></span></h2>
                                            <p class="mb-0 pt-5"><strong>Filles</strong><span class="float-end" style="font-weight:bold; color:red"><?php echo $p_filles;?>% (CA)</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- COL END -->
                             <!-- COL END -->
                             <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-widget">
                                            <!-- <h6 class="mb-2">Total Tax</h6> -->
                                            <h2 class="text-end"><i class="fa fa-cube float-start text-warning text-warning-shadow border-solid border-warning brround p-3"></i><span style="font-weight:bold"><?php echo $nbClasses;?></span></h2>
                                            <p class="mb-0 pt-5"><strong>Classes</strong></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                                <!-- EDIT -->
                                <!-- Modification Eleve -->
                                <?php if ($annulerInscription==1) { ?>
                                    <div class="col-lg-12">
                                        <div class="card" style="background-color:#F7F7F7">
                                            <div class="card-header">
                                                <div class="card-title">Annulation d'inscription</div>
                                            </div>
                                            <div class="card-body">
                                                <form class="form" action="controllers/annuler_inscription_2024.php" method="POST">
                                                        <div class="row">
                                                            <div class="col-4">
                                                                <label class="form-label">Prenom</label>
                                                                <input style="color:black; font-size:16px; background-color:#F1F6F5; font-weight:bold" type="text" class="form-control" name="prenom" value="<?php echo $prenomEleve;?>" disabled>
                                                            </div>
                                                            <div class="col-4">
                                                                <label class="form-label">Nom</label>
                                                                <input style="color:black; font-size:16px; background-color:#F1F6F5; font-weight:bold" type="text" class="form-control" name="nom" value="<?php echo $nomEleve;?>" disabled>
                                                            </div>
                                                            <div class="col-4">
                                                                <label class="form-label">Genre</label>
                                                                <select style="color:black; font-size:16px; background-color:#F1F6F5; font-weight:bold" name="sexe" class="form-control" disabled>    
                                                                    <option value="<?php echo $sexe;?>"><?php if ($sexe=='g') { echo utf8_decode('Garcon');} else {echo utf8_decode('Fille');} ?></option>
                                                                    <?php if ($sexe == 'g') { ?>
                                                                        <option value="f">Fille</option>
                                                                    <?php } else { ?>
                                                                        <option value="g">Garcon</option>
                                                                    <?php } ?>
                                                                </select>
                                                                <!-- <input style="color:black; font-size:16px; background-color:#F1F6F5; font-weight:bold" type="text" class="form-control" name="sexe" value="<?php //echo $sexe;?>" required> -->
                                                            </div>
                                                            <div class="col-6">
                                                                <label class="form-label">Date de Naissance</label>
                                                                <input style="color:black; font-size:16px; background-color:#F1F6F5; font-weight:bold" type="date" class="form-control" name="dateN" value="<?php echo $dateN;?> " disabled>
                                                                <input type="hidden" name="matricule" value="<?php echo $matricule;?>">
                                                            </div>
                                                            <div class="col-6">
                                                                <label class="form-label">Lieu de Naissance</label>
                                                                <input style="color:black; font-size:16px; background-color:#F1F6F5; font-weight:bold" type="text" class="form-control" name="lieuN" value="<?php echo $lieuN;?>" disabled>
                                                            </div>
                                                            <div class="row">&nbsp;</div>
                                                            <div class="row text-center">
                                                                <div class="col-xl-12">
                                                                <button class="btn btn-danger" style="color:black" type="submit" name="cancelInscription"><strong style="font-size:14px;color:white; font-weight:bold;font-size:16px">Confirmer l'annulation de l'inscription</strong></button>
                                                                </div>
                                                            </div>
                                                        
                                                        </div>
                                                    
                                                    </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                                <!-- end Modification -->
                                 
                            <div class="col-lg-12">
                                 <!-- confirmation -->
                                 <?php include('confirmation.php'); ?>
                                <!-- end confirmation -->
                                <div class="card">

                                    <div class="card-header">
                                    <h3 class="page-title" >Liste des eleves inscrits (2024-2025)</h3>
                                    <!-- <button class="btn btn-success bg-success-gradient mt-3" data-bs-toggle="modal" data-bs-target="#largemodal">large Modal</button> -->

                                    </div>
                                    <!-- <div class="card-header text-right">
                                    <h3 style="text-align:right" class="text-right">Liste des candidats $anneeScolaire</h3>
                                    </div> -->
                                    <div class="card-body">
                                             <!-- Success Message -->
                                        <div class="table-responsive">
                                            <table class="table table-bordered text-nowrap border-bottom" id="responsive-datatable">
                                                <thead style="color:black; font-size:16px; background-color:#F1F6F5; font-weight:bold">
                                                    <tr>
                                                        <th class="wd-15p border-bottom-0">Prenom</th>
                                                        <th class="wd-15p border-bottom-0">Nom</th>
                                                        <th class="wd-15p border-bottom-0">Matricule</th>
                                                        <th class="wd-15p border-bottom-0">Date de Naissance</th>
                                                        <th class="wd-20p border-bottom-0">Classe</th>
                                            
                                                        <th class="wd-25p border-bottom-0" style="width:15%;text-align:center">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php while ($row = mysqli_fetch_array($getInscrits)) {

                                                    ?>

                                                    <tr>
                                                        <td><?php echo $row['prenomEleve'];?></td>
                                                        <td><?php echo $row['nomEleve'];?></td>
                                                        <td><?php echo $row['matricule'];?></td>
                                                        <td><?php echo date('d/m/Y', strtotime($row['dateNaissanceEleve']));?></td>
                                                        <td><?php echo $row['nom_classe'];?></td>

                                          
                                                        <td style="text-align:center">
                                                            <div class=" d-flex g-2" style="text-align:center">
                                                                <a href="dossier_eleve_2025?matricule=<?php echo $row['matricule']; ?>" class="btn text-primary bg-primary-transparent btn-icon py-1 me-2" data-bs-toggle="tooltip" data-bs-original-title="Voir dossier"><span class="bi bi-eye fs-16"></span></a>
                                                                <a href="liste_eleves_2024_2025?annuler=<?php echo $row['matricule']; ?>" class="btn text-danger bg-danger-transparent btn-icon py-1" data-bs-toggle="tooltip" data-bs-original-title="Annuler"><span class="bi bi-trash fs-16"></span></a>
                                                            </div>
                                                         
                                                             </div>
                                                        </td>
                                                        <?php } ?>
                                                    </tr>
                                                  
                                                    </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Row -->
                    </div>
                </div>
</div>