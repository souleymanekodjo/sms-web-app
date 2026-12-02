<?php

$getHistoGroupe = mysqli_query($con, "SELECT * FROM `historique_sms_groupe_classe` INNER JOIN ref_classes on ref_classes.code_classe=historique_sms_groupe_classe.code_classe;");

?>
<div class="main-content app-content mt-0">
                <div class="side-app">

                    <!-- CONTAINER -->
                    <div class="main-container container-fluid">

                        <!-- PAGE-HEADER -->
                        <div class="page-header">
                            <h1 class="page-title">Suivi des SMS envoyés par Groupe de classe</h1>
                            <div>
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">Communications</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Suivi</li>
                                </ol>
                            </div>
                        </div>
                    
                        <!-- Edit END -->
                        <!-- PAGE-HEADER END -->
                        <div id="app">
                        <div class="row row-sm">
                            <div class="col-lg-12">
                                <div class="card">

                            
                                    <div class="card-body">
                                        <!-- confirmation -->
                                            <?php include('confirmation.php'); ?>
                                        <!-- end confirmation -->
                                        <div class="table-responsive">
                                            <table class="table table-bordered text-nowrap border-bottom" id="responsive-datatable">
                                                <thead style="background-color:#F0F0F5">
                                                    <tr>
                                                        <th class="wd-15p border-bottom-0">Groupe de classe</th>
                                                        <th class="wd-15p border-bottom-0">Message</th>
                                                        <th class="wd-15p border-bottom-0">Date</th>
                                            
                                                        <!-- <th class="wd-25p border-bottom-0" style="width:15%;text-align:center">Action</th> -->
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php while ($row = mysqli_fetch_array($getHistoGroupe)) { ?>

                                                    <tr>
                                                        <td><?php echo $row['classe'];?></td>
                                                        <td><?php echo $row['message'];?></td>
                                                        <td><?php echo date('d-m-Y', strtotime($row['date_msg'])).' à '.date('H:i:s', strtotime($row['date_msg']));?></td>
                                          
                                                        <!-- <td style="text-align:center">
                                                            <div class=" d-flex g-2" style="text-align:center"> -->
                                                                <!-- <a class="btn text-secondary bg-secondary-transparent btn-icon py-1 me-2" data-bs-toggle="tooltip" data-bs-original-title="Voir dossier"><span class="bi bi-eye fs-16"></span></a> -->
                                                                <!-- <a href="classes?edit=<?php //echo $row['idClasse']; ?>" class="btn text-warning bg-warning-transparent btn-icon py-1 me-2" data-bs-toggle="tooltip" data-bs-original-title="Editer"><span class="bi bi-pen fs-16"></span></a> -->
                                                                <!-- <a href="salles.php?delete=<?php //echo $row['codeSalle']; ?>" class="btn text-danger bg-danger-transparent btn-icon py-1" data-bs-toggle="tooltip" data-bs-original-title="Supprimer"><span class="bi bi-trash fs-16"></span></a> -->
                                                                
                                                            <!-- </div>
                                                         
                                                    </div>
                                                        </td> -->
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