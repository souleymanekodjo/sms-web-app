<?php

$centres= mysqli_query($con, "SELECT * FROM centres");


$salles= mysqli_query($con, "SELECT 
salles.codeSalle,
salles.nom as nomSalle,
salles.capacite,
centres.nom as nomCentre,
centres.codeCentre
FROM salles inner join centres on centres.codeCentre=salles.codeCentre");

$update=0;

if (isset($_GET['edit'])) {
    $update=1;
    $code_localite=$_GET['edit'];

    $editLocalite = mysqli_query($con, "SELECT * FROM localites WHERE code_localite='$code_localite'");
    
    while ($row = mysqli_fetch_array($editLocalite)) 
    {
        $nom_localite=$row['nom_localite'];
    }


}
if (isset($_GET['delete'])) {
    $update=2;
    $code_localite=$_GET['delete'];

    $editLocalite = mysqli_query($con, "SELECT * FROM localites WHERE code_localite='$code_localite'");
    
    while ($row = mysqli_fetch_array($editLocalite)) 
    {
        $nom_localite=$row['nom_localite'];
    }


}
?>
<div class="main-content app-content mt-0">
                <div class="side-app">

                    <!-- CONTAINER -->
                    <div class="main-container container-fluid">

                        <!-- PAGE-HEADER -->
                        <div class="page-header">
                            <h1 class="page-title">Referentiel des localités</h1>
                            <div>
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">Referentiels</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Localités</li>
                                </ol>
                            </div>
                        </div>
                         <!-- EDIT -->
                         <?php if ($update!=0) { ?>
                         <div class="row row-sm">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="container-fluid">
                                            <form class="form" action="controllers/gestionReferentiel_2024.php" method="POST">
                                                <div class="row">
                                                    <div class="col-3">
                                                    <label class="form-label" style="color:black; font-size:18px; font-weight:bold">Numero <span class="text-red">*</span></label>
                                                    <input style="color:black; font-size:16px; background-color:#F1F6F5; font-weight:bold" type="text" class="form-control" name="nom" value="<?php echo $code_localite;?>" disabled>
                                                    </div>
                                                  
                                                    <div class="col-6">
                                                    <label class="form-label" style="color:black; font-size:18px; font-weight:bold">Localité<span class="text-red">*</span></label>
                                                    <input style="color:black; font-size:16px; background-color:#F1F6F5; font-weight:bold" type="text" class="form-control" name="nom_localite" value="<?php echo $nom_localite;?>" <?php if ($update==2) echo 'disabled'; ?>>
                                                    <input type="hidden" name ="code_localite" value="<?php echo $code_localite;?>">
                                                    </div>
                                                    <div class="col-3">
                                                    <label class="form-label" style="color:black; font-size:18px; font-weight:bold">&nbsp;</label>
                                                        <?php if ($update==1) { ?>
                                                        <button class="btn btn-warning" style="color:black" type="submit" name="modifierLocalite"><strong style="font-size:15px; font-weight:bold;color:black">Modifier la localite</strong></button>
                                                        <?php } if ($update==2) {?>
                                                        <button class="btn btn-danger" style="color:black" type="submit" name="supprimerLocalite"><strong style="font-size:15px; font-weight:bold;color:white">Supprimer la localite</strong></button>
                                                        <?php } ?>

                                                    </div>
                                                </div>
                                            
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                        <!-- Edit END -->
                        <!-- PAGE-HEADER END -->
                        <div id="app">
                        <div class="row row-sm">
                            <div class="col-lg-12">
                                <div class="card">

                                    <div class="card-header">
                                    <button type="button" style="background-color:#025464" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#largemodal"><i style="font-size:18px;" class="fe fe-plus-circle me-1"></i><strong  style="font-size:18px;">Ajouter une localité</strong></button>
                                    <!-- <button class="btn btn-success bg-success-gradient mt-3" data-bs-toggle="modal" data-bs-target="#largemodal">large Modal</button> -->

                                        <!-- Modal -->
                                            <div class="modal fade" id="largemodal" tabindex="-1" role="dialog">
                                                <div class="modal-dialog modal-lg " role="document">
                                                    <div class="modal-content">
                                                    <div class="modal-header" style="background-color:#F0F0F5">
                                                            <h5 class="modal-title"><strong style="color:black; font-size:18px; font-weight:bold">Ajouter une localité</strong></h5>
                                                            <button class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">×</span>
                                                                </button>
                                                        </div>
                                                        <div class="modal-body" style="background-color:#F6F6F6">
                                                            <form class="form-horizontal" action="controllers/gestionReferentiel_2024.php" method="POST">
                                                                 
                                                                    <div class=" row mb-4">
                                                                        <label class="col-md-3 form-label"  style="color:black; font-size:18px; font-weight:bold"><strong>Nom de la localité :</strong></label>
                                                                        <div class="col-md-9">
                                                                            <input  style="color:black; font-size:16px; background-color:#FFFFFF; font-weight:bold" type="text" class="form-control" name="nom_localite" required>
                                                                        </div>
                                                                    </div>
                                                 <div class="modal-footer" >
                                                            <button class="btn btn-danger" data-bs-dismiss="modal"><strong style="font-size:16px;">Annuler</strong></button>
                                                            <button class="btn btn-success" type="submit" name="ajouterLocalite"><strong style="font-size:16px;">Ajouter la classe</strong></button>
                                                            <!-- <a class="btn btn-primary" data-bs-target="#modaldemo4" data-bs-toggle="modal" href="">View Live Demo</a> -->
                                                        </div>
                                                        </div>
                                                       
                                                    </div>
                                                </div>
                                                </form>
                                            </div>
                                                <!-- MODAL ALERT MESSAGE -->
                                                <div class="modal fade" id="modaldemo4">
                                                    <div class="modal-dialog modal-dialog-centered text-center " role="document">
                                                        <div class="modal-content tx-size-sm">
                                                            <div class="modal-body text-center p-4 pb-5">
                                                                <button aria-label="Close" class="btn-close position-absolute" data-bs-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                                                                <i class="icon icon-check fs-70 text-success lh-1 my-5 d-inline-block"></i>
                                                                <h4 class="text-success tx-semibold">Congratulations!</h4>
                                                                <p class="mg-b-20 mg-x-20">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration.</p><button aria-label="Close" class="btn btn-success pd-x-25" data-bs-dismiss="modal">Continue</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                        
                                      

                                    </div>
                                    <!-- <div class="card-header text-right">
                                    <h3 style="text-align:right" class="text-right">Liste des candidats 2022-2023</h3>
                                    </div> -->
                                    <div class="card-body">
                                        <!-- confirmation -->
                                            <?php include('confirmation.php'); ?>
                                        <!-- end confirmation -->
                                        <div class="table-responsive">
                                            <table class="table table-bordered text-nowrap border-bottom" id="responsive-datatable">
                                                <thead style="background-color:#025464">
                                                    <tr>
                                                        <th class="wd-15p border-bottom-0" style="width:15%; color:white; font-weight:bold; font-size:18px">No Localite</th>
                                                        <th class="wd-15p border-bottom-0" style="width:75%; color:white; font-weight:bold; font-size:18px">Nom de la localite</th>
                                                        <th class="wd-15p border-bottom-0" style="width:10%; color:white; font-weight:bold; font-size:18px">Action</th>
                                                        <!-- <th class="wd-25p border-bottom-0" style="width:15%;text-align:center">Action</th> -->
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php while ($row = mysqli_fetch_array($getLocalites)) { ?>

                                                    <tr style="color:black; font-size:16px; background-color:#F8F6F4; font-weight:bold">
                                                        <td style="text-align:center"><?php echo $row['code_localite'];?></td>
                                                        <td><?php echo $row['nom_localite'];?></td>
                                          
                                                        <td style="text-align:center">
                                                            <div class="d-flex g-2" style="text-align:center">
                                                                <a href="localites?edit=<?php echo $row['code_localite']; ?>" class="btn text-warning bg-warning-transparent btn-icon py-1 me-2" data-bs-toggle="tooltip" data-bs-original-title="Editer"><span class="bi bi-pen fs-16"></span></a>
                                                                <a href="localites?delete=<?php echo $row['code_localite']; ?>" class="btn text-danger bg-danger-transparent btn-icon py-1" data-bs-toggle="tooltip" data-bs-original-title="Supprimer"><span class="bi bi-trash fs-16"></span></a>                                                               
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
                </div>
                        <!-- End Row -->
                                                </div>
                                                </div>     