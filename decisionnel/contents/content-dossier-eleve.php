 <!--app-content open-->
 <div class="main-content app-content mt-0">
                <div class="side-app">

                    <!-- CONTAINER -->
                    <div class="main-container container-fluid">

                        <!-- PAGE-HEADER -->
                        <div class="page-header">
                            <h1 class="page-title">Dossier Eleve</h1>
                            <div>
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">Eleves</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Dossier</li>
                                </ol>
                            </div>
                        </div>
                        <!-- PAGE-HEADER END -->

                        <!-- ROW-1 OPEN -->
                        <div class="row" id="user-profile">
                            <div class="col-lg-12">
                                <!-- Titre -->
                                <div class="card" style="background-color:#F7F7F7">
                                    <div class="card-body">
                                        <div class="wideget-user mb-2">
                                            <div class="row">
                                                <div class="col-lg-12 col-md-12">
                                                    <div class="row">
                                                        <div class="panel profile-cover">
                                                            <div class="profile-cover__action bg-img" style="background-image:url('img/23.jpg')"></div>
                                                            <div class="profile-cover__img">
                                                                <div class="profile-img-1">
                                                                    <img src="img/default_pp.jpeg" alt="img">
                                                                </div>
                                                                <div class="profile-img-content text-dark text-start">
                                                                    <div class="text-dark">
                                                                        <h3 class="h3 mb-2"><?php echo utf8_decode($eleve); ?></h3>
                                                                        <h5 style="font-weight:bold; color:forestgreen"><?php echo utf8_decode($classe); ?></h5>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="btn-profile">
                                                                <button class="btn btn-primary mt-1 mb-1"> <i class="fa fa-rss"></i> <span>Envoyer SMS</span></button>
                                                                <button class="btn btn-secondary mt-1 mb-1"> <i class="fa fa-envelope"></i> <span>Envoyer Email</span></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="">
                                                            <div class="social social-profile-buttons mt-5 float-end">
                                                                <div class="mt-3">
                                                                    <a href="">&nbsp;</a>
                                                                    <!-- <a class="social-icon text-primary" href=""><i class="fa fa-twitter"></i></a>
                                                                    <a class="social-icon text-primary" href=""><i class="fa fa-youtube"></i></a>
                                                                    <a class="social-icon text-primary" href=""><i class="fa fa-rss"></i></a>
                                                                    <a class="social-icon text-primary" href=""><i class="fa fa-linkedin"></i></a>
                                                                    <a class="social-icon text-primary" href=""><i class="fa fa-google-plus"></i></a> -->
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End titre -->
                                <!-- confirmation -->
                                <?php include('confirmation.php'); ?>
                                <!-- end confirmation -->
                                <div class="row">
                                <!-- Modification Eleve -->
                                <?php if ($editionEleve==1) { 
                                ?>
                                    <div class="col-xl-12">
                                        <div class="card" style="background-color:#F7F7F7">
                                            <div class="card-header">
                                                <div class="card-title">Modifications Informations Eleve</div>
                                            </div>
                                            <div class="card-body">
                                                <form class="form" action="controllers/dossier_eleve_controller.php" method="POST">
                                                        <div class="row">
                                                            <div class="col-4">
                                                                <label class="form-label"><b>Prenom</b></label>
                                                                <input style="background-color:#F0F0F5" type="text" class="form-control" name="prenom" value="<?php echo $prenomEleve;?>" required>
                                                            </div>
                                                            <div class="col-4">
                                                                <label class="form-label"><b>Nom</b></label>
                                                                <input style="background-color:#F0F0F5" type="text" class="form-control" name="nom" value="<?php echo $nomEleve;?>" required>
                                                            </div>
                                                            <div class="col-4">
                                                                <label class="form-label"><b>Genre</b></label>
                                                                <select style="background-color:#F0F0F5" name="sexe" class="form-control" required>    
                                                                    <option value="<?php echo $sexe;?>"><?php if ($sexe=='g') { echo utf8_decode('Garcon');} else {echo utf8_decode('Fille');} ?></option>
                                                                    <?php if ($sexe == 'g') { ?>
                                                                        <option value="f">Fille</option>
                                                                    <?php } else { ?>
                                                                        <option value="g">Garcon</option>
                                                                    <?php } ?>
                                                                </select>
                                                                <!-- <input style="background-color:#F0F0F5" type="text" class="form-control" name="sexe" value="<?php echo $sexe;?>" required> -->
                                                            </div>
                                                            <div class="col-4">
                                                                <label class="form-label"><b>Date de Naissance</b></label>
                                                                <input style="background-color:#F0F0F5" type="date" class="form-control" name="dateN" value="<?php echo $dateN;?>">
                                                                <input type="hidden" name="matricule" value="<?php echo $matricule;?>">
                                                            </div>
                                                            <div class="col-4">
                                                                <label class="form-label"><b>Lieu de Naissance</b></label>
                                                                <input style="background-color:#F0F0F5" type="text" class="form-control" name="lieuN" value="<?php echo $lieuN;?>">
                                                            </div>
                                                              <div class="col-4">
                                                                <label class="form-label"><b>Classe</b></label>
                                                                <select style="background-color:#F0F0F5" name="id_classe" class="form-control" required>    
                                                                    <option value="<?php echo $idClasse;?>"><?php echo $classe; ?></option>
                                                                      <?php 
                                                                        $getClassesNiveau = mysqli_query($con, "SELECT * FROM classes WHERE idNiveau='$niveau_classe'");
                                                                        while ($row = mysqli_fetch_array($getClassesNiveau)) { 
                                                                            $id_classeR=$row['idClasse']; 
                                                                            $classeR=$row['nom_classe']; 
                                                                            if ($idClasse != $id_classeR) { ?>
                                                                        <option value="<?php echo $id_classeR; ?>"><?php echo $classeR; ?></option>?>
                                                                        <?php } } ?>
                                                                </select>
                                                                <!-- <input style="background-color:#F0F0F5" type="text" class="form-control" name="sexe" value="<?php echo $sexe;?>" required> -->
                                                            </div>
                                                            <div class="row">&nbsp;</div>
                                                            <div class="row text-center">
                                                                <div class="col-xl-12">
                                                                <button class="btn btn-warning" style="color:black" type="submit" name="editInfosEleve"><strong style="font-size:14px;color:black">Modifier les informations de l'eleve</strong></button>
                                                                </div>
                                                            </div>
                                                        
                                                        </div>
                                                    
                                                    </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                                </div>
                                <!-- end Modification -->
                                <div class="row">
                                 <!-- Modification Parent -->
                                 <!-- <?php if ($editionParent==1) { ?> -->
                                    <div class="col-xl-12">
                                        <div class="card" style="background-color:#F7F7F7">
                                            <div class="card-header">
                                                <div class="card-title">Modifications Informations Parent</div>
                                            </div>
                                            <div class="card-body">
                                                <form class="form" action="controllers/dossier_eleve_controller.php" method="POST">
                                                        <div class="row">
                                                            <div class="col-3">
                                                                <label class="form-label">Prenom</label>
                                                                <input style="background-color:#F0F0F5" type="text" class="form-control" name="prenom" value="<?php echo utf8_decode($prenomParent);?>" required>
                                                            </div>
                                                            <div class="col-3">
                                                                <label class="form-label">Nom</label>
                                                                <input style="background-color:#F0F0F5" type="text" class="form-control" name="nom" value="<?php echo utf8_decode($nomParent);?>" required>
                                                            </div>
                                                            <div class="col-3">
                                                                <label class="form-label">Telephone</label>
                                                                <input style="background-color:#F0F0F5" type="text" class="form-control" name="telephone" value="<?php echo $telephone;?>" required>
                                                            </div>
                                                            <div class="col-3">
                                                                <label class="form-label">Email</label>
                                                                <input style="background-color:#F0F0F5" type="text" class="form-control" name="email" value="<?php echo $email;?>" required>
                                                                <input type="hidden" name="original_email" value="<?php echo $email;?>">
                                                                <input type="hidden" name="matricule" value="<?php echo $matricule;?>">

                                                            </div>
                                                            <div class="row">&nbsp;</div>
                                                            <div class="row text-center">
                                                                <div class="col-xl-12">
                                                                <button class="btn btn-warning" style="color:black" type="submit" name="editInfosParent"><strong style="font-size:14px;color:black">Modifier les informations du Parent</strong></button>
                                                                </div>
                                                            </div>
                                                        
                                                        </div>
                                                    
                                                    </form>
                                            </div>
                                        
                                        </div>
                                    </div>
                                    <?php } ?>
                                </div>
                            </div>
                                <!-- end Modification Parent -->
                                    <div class="col-xl-4">
                                        <div class="card" style="background-color:#F7F7F7">
                                            <div class="card-header">
                                                <div class="card-title">Eleve</div>
                                                <div class="ms-auto mt-1 file-dropdown">
                                                    <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fe fe-more-vertical fs-18"></i></a>
                                                    <div class="dropdown-menu dropdown-menu-start">
                                                        <a class="dropdown-item" href="dossier_eleve_2024?matricule=<?php echo $matricule; ?>&editEleve=1"><i class="fe fe-edit me-2"></i>Modifier</a>
                                                        <!-- <a class="dropdown-item" href="javascript:void(0)"><i class="fe fe-share me-2"></i> Partager</a>
                                                        <a class="dropdown-item" href="javascript:void(0)"><i class="fe fe-download me-2"></i> Telecharger</a> -->
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <table class="table border text-nowrap text-md-nowrap table-bordered mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 30%;">Prenom</td>
                                                            <td style="width: 70%;"><?php echo utf8_decode($prenomEleve); ?> </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 30%;">Nom</td>
                                                            <td style="width: 70%;"><?php echo utf8_decode($nomEleve); ?> </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 30%;">Classe</td>
                                                            <td style="width: 70%;"><?php echo utf8_decode($classe); ?> </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 30%;">Genre</td>
                                                            <td style="width: 70%;"><?php if ($sexe=='g') { echo utf8_decode('Garcon');} else {echo utf8_decode('Fille');} ?> </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 30%;"><?php if ($sexe=='g') echo 'Né le '; else echo 'Née le '; ?></td>
                                                            <td style="width: 70%;"><?php echo date('d/m/Y', strtotime($dateN)); ?> </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 30%;">Lieu</td>
                                                            <td style="width: 70%;"><?php echo utf8_decode($lieuN); ?> </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="card" style="background-color:#F7F7F7">
                                            <div class="card-header">
                                                <div class="card-title">Parent</div>
                                                    <div class="ms-auto mt-1 file-dropdown">
                                                        <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fe fe-more-vertical fs-18"></i></a>
                                                        <div class="dropdown-menu dropdown-menu-start">
                                                            <a class="dropdown-item" href="dossier_eleve_2024?matricule=<?php echo $matricule; ?>&editParent=1"><i class="fe fe-edit me-2"></i>Modifier</a>
                                                            <!-- <a class="dropdown-item" href="javascript:void(0)"><i class="fe fe-share me-2"></i> Partager</a>
                                                            <a class="dropdown-item" href="javascript:void(0)"><i class="fe fe-download me-2"></i> Telecharger</a> -->
                                                        </div>
                                                    </div>
                                            </div>
                                            <div class="card-body">
                                                <div>
                                                    <h4><?php echo utf8_decode($prenomParent).' '.utf8_decode($nomParent);?> </h4>
                                                </div>
                                                <hr>
                                                    
                                                    <div class="d-flex align-items-center mb-3 mt-3">
                                                        <div class="me-4 text-center text-primary">
                                                            <span><i class="fe fe-phone fs-20"></i></span>
                                                        </div>
                                                        <div>
                                                            <strong><?php echo utf8_decode($telephone); ?></strong>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center mb-3 mt-3">
                                                        <div class="me-4 text-center text-primary">
                                                            <span><i class="fe fe-mail fs-20"></i></span>
                                                        </div>
                                                        <div>
                                                            <strong><?php echo utf8_decode($email); ?></strong>
                                                        </div>
                                                    </div>
                                            </div>
   
                                    </div>
                                    </div>
                                    <div class="col-xl-8">
                                    <div class="row">
                                        <!-- Administratif -->
                                        <div class="col-xl-4 col-md-6 col-sm-6">
                                                <div class="card pos-relative" style="background-color:#F7F7F7">
                                                    <a href="documents_eleve_2024?type=administratifs&matricule=<?php echo $matricule?>" class="open-file"></a>
                                                    <div class="card-body px-4 pt-4 pb-2">
                                                        <div class="d-flex">
                                                            <span class="bg-warning-transparent border border-warning brround">
                                                                <svg style="width:24px;height:24px" viewBox="0 0 24 24">
                                                                    <path fill="#f7b731" d="M19,20H4C2.89,20 2,19.1 2,18V6C2,4.89 2.89,4 4,4H10L12,6H19A2,2 0 0,1 21,8H21L4,8V18L6.14,10H23.21L20.93,18.5C20.7,19.37 19.92,20 19,20Z" />
                                                                </svg>
                                                            </span>
                                                            <div class="ms-auto mt-1 file-dropdown">
                                                                <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fe fe-more-vertical fs-18"></i></a>
                                                                <div class="dropdown-menu dropdown-menu-start">
                                                                    <a class="dropdown-item" href="javascript:void(0)"><i class="fe fe-edit me-2"></i> Ouvrir</a>
                                                                    <a class="dropdown-item" href="javascript:void(0)"><i class="fe fe-share me-2"></i> Partager</a>
                                                                    <a class="dropdown-item" href="javascript:void(0)"><i class="fe fe-download me-2"></i> Telecharger</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer border-top-0">
                                                        <div class="d-flex">
                                                            <div>
                                                                <h5 class="text-danger" style="font-weight:bold">Administratifs</h5>
                                                                <!-- <p class="text-muted fs-13 mb-0">0 Fichier</p> -->
                                                            </div>
                                                            <!-- <div class="ms-auto mt-4">
                                                                <h6 class="">15 MB</h6>
                                                            </div> -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <!-- Bulletins -->
                                        <div class="col-xl-4 col-md-6 col-sm-6">
                                                <div class="card pos-relative" style="background-color:#F7F7F7">
                                                    <a href="#" class="open-file"></a>
                                                    <div class="card-body px-4 pt-4 pb-2">
                                                        <div class="d-flex">
                                                            <span class="bg-warning-transparent border border-warning brround">
                                                                <svg style="width:24px;height:24px" viewBox="0 0 24 24">
                                                                    <path fill="#f7b731" d="M19,20H4C2.89,20 2,19.1 2,18V6C2,4.89 2.89,4 4,4H10L12,6H19A2,2 0 0,1 21,8H21L4,8V18L6.14,10H23.21L20.93,18.5C20.7,19.37 19.92,20 19,20Z" />
                                                                </svg>
                                                            </span>
                                                            <div class="ms-auto mt-1 file-dropdown">
                                                                <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fe fe-more-vertical fs-18"></i></a>
                                                                <div class="dropdown-menu dropdown-menu-start">
                                                                <a class="dropdown-item" href="javascript:void(0)"><i class="fe fe-edit me-2"></i> Ouvrir</a>
                                                                    <a class="dropdown-item" href="javascript:void(0)"><i class="fe fe-share me-2"></i> Partager</a>
                                                                    <a class="dropdown-item" href="javascript:void(0)"><i class="fe fe-download me-2"></i> Telecharger</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer border-top-0">
                                                        <div class="d-flex">
                                                            <div>
                                                                <h5 class="text-danger" style="font-weight:bold">Bulletins</h5>
                                                                <!-- <p class="text-muted fs-13 mb-0">0 Fichier</p> -->
                                                            </div>
                                                            <!-- <div class="ms-auto mt-4">
                                                                <h6 class="">15 MB</h6>
                                                            </div> -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                           
                                            
                                            <!-- Finances -->
                                            <div class="col-xl-4 col-md-6 col-sm-6">
                                                <div class="card pos-relative" style="background-color:#F7F7F7">
                                                    <a href="documents_eleve_2024?type=finances&matricule=<?php echo $matricule?>" class="open-file"></a>
                                                    <div class="card-body px-4 pt-4 pb-2">
                                                        <div class="d-flex">
                                                            <span class="bg-warning-transparent border border-warning brround">
                                                                <svg style="width:24px;height:24px" viewBox="0 0 24 24">
                                                                    <path fill="#f7b731" d="M19,20H4C2.89,20 2,19.1 2,18V6C2,4.89 2.89,4 4,4H10L12,6H19A2,2 0 0,1 21,8H21L4,8V18L6.14,10H23.21L20.93,18.5C20.7,19.37 19.92,20 19,20Z" />
                                                                </svg>
                                                            </span>
                                                            <div class="ms-auto mt-1 file-dropdown">
                                                                <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fe fe-more-vertical fs-18"></i></a>
                                                                <div class="dropdown-menu dropdown-menu-start">
                                                                    <a class="dropdown-item" href="javascript:void(0)"><i class="fe fe-edit me-2"></i> Ouvrir</a>
                                                                    <a class="dropdown-item" href="javascript:void(0)"><i class="fe fe-share me-2"></i> Partager</a>
                                                                    <a class="dropdown-item" href="javascript:void(0)"><i class="fe fe-download me-2"></i> Telecharger</a>
                                                                    <!-- <a class="dropdown-item" href="javascript:void(0)"><i class="fe fe-trash me-2"></i> Delete</a> -->
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer border-top-0">
                                                        <div class="d-flex">
                                                            <div>
                                                                <h5 class="text-danger" style="font-weight:bold">Finances</h5>
                                                                <!-- <p class="text-muted fs-13 mb-0">1 Fichier</p> -->
                                                            </div>
                                                            <!-- <div class="ms-auto mt-4">
                                                                <h6 class="">15 MB</h6>
                                                            </div> -->
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                                
                                            </div>
                                            
                                          </div>

                                        <div class="card border p-0 shadow-none" style="background-color:#F7F7F7">
                                            <div class="card-header">
                                                <div class="card-title">Paiements Inscription</div>
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                <table class="table table-bordered text-nowrap border-bottom">
                                                    <thead style="background-color:#F0F0F5">
                                                        <tr>
                                                            <th class="wd-15p border-bottom-0">Inscription</th>
                                                            <th class="wd-15p border-bottom-0">Scolarite</th>
                                                            <th class="wd-15p border-bottom-0">Tenue</th>
                                            
                                                            <th class="wd-20p border-bottom-0">Total</th>
                                                
                                                            <!-- <th class="wd-25p border-bottom-0" style="width:15%;text-align:center">Action</th> -->
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php while ($row = mysqli_fetch_array($getPaiementsInscription)) { ?>

                                                        <tr>
                                                            <td><?php echo $row['frais_inscription'];?></td>
                                                            <td><?php echo $row['scolarite'];?></td>
                                                            <td><?php echo $row['tenue'];?></td>
                                                            <td><?php echo $row['total'];?></td>

                                            
                                                            <!-- <td style="text-align:center">
                                                                <div class=" d-flex g-2" style="text-align:center">
                                                                    <a href="dossier_scolaire?edit=<?php //echo $row['matricule']; ?>" class="btn text-primary bg-primary-transparent btn-icon py-1 me-2" data-bs-toggle="tooltip" data-bs-original-title="Voir dossier"><span class="bi bi-eye fs-16"></span></a>
                                                                    <a href="liste_eleves?edit=<?php //echo $row['matricule']; ?>" class="btn text-warning bg-warning-transparent btn-icon py-1 me-2" data-bs-toggle="tooltip" data-bs-original-title="Editer"><span class="bi bi-pen fs-16"></span></a>
                                                                    <a href="liste_eleves?delete=<?php //echo $row['matricule']; ?>" class="btn text-danger bg-danger-transparent btn-icon py-1" data-bs-toggle="tooltip" data-bs-original-title="Annuler"><span class="bi bi-trash fs-16"></span></a>
                                                                    
                                                                </div>
                                                            
                                                                </div>
                                                            </td> -->
                                                            <?php } ?>
                                                        </tr>
                                                    
                                                        </tbody>
                                                </table>
                                            </div>
                                            </div>
                                            <div class="card-footer">
                                                <div class="media mt-0">
                                                    <div class="media-user me-2">
                                                        <!-- <div class="avatar-list avatar-list-stacked">
                                                            <span class="avatar brround" style="background-image: url(../assets/images/users/12.jpg)"></span>
                                                            <span class="avatar brround" style="background-image: url(../assets/images/users/2.jpg)"></span> -->
                                                            <!-- <span class="avatar brround" style="background-image: url(../assets/images/users/9.jpg)"></span>
                                                            <span class="avatar brround" style="background-image: url(../assets/images/users/2.jpg)"></span>
                                                            <span class="avatar brround" style="background-image: url(../assets/images/users/4.jpg)"></span>
                                                            <span class="avatar brround text-primary">+28</span>
                                                        </div> -->
                                                    </div>
                                                    <!-- <div class="media-body">
                                                        <h6 class="mb-0 mt-2 ms-2">28 people like your photo</h6>
                                                    </div> -->
                                                    <div class="ms-auto">
                                                        <div class="d-flex mt-1">
                                                            <!-- <a class="new me-2 text-muted fs-16" href="JavaScript:void(0);"><span class=""><i class="fe fe-heart"></i></span></a> -->
                                                            <!-- <a class="new me-2 text-muted fs-16" href="JavaScript:void(0);"><span class=""><i class="fe fe-message-square"></i></span></a> -->
                                                            <a class="new text-muted fs-16" href="JavaScript:void(0);"><span class=""><i class="fe fe-share-2"></i></span></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="card border p-0 shadow-none" style="background-color:#F7F7F7">
                                            <div class="card-header">
                                                <div class="card-title">Paiements Scolarite</div>
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                <table class="table table-bordered text-nowrap border-bottom" id="responsive-datatable">
                                                    <thead style="background-color:#F0F0F5">
                                                        <tr>
                                                            <th class="wd-15p border-bottom-0">Mois</th>
                                                            <th class="wd-15p border-bottom-0">Scolarite</th>
                                                            <th class="wd-15p border-bottom-0">Reliquat</th>
                                                            <th class="wd-20p border-bottom-0">Total</th>
                                                
                                                            <!-- <th class="wd-25p border-bottom-0" style="width:15%;text-align:center">Action</th> -->
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php while ($row = mysqli_fetch_array($getPaiementsScolarite)) { ?>

                                                        <tr>
                                                            <td><?php echo $row['mois'];?></td>
                                                            <td><?php echo $row['scolarite'];?></td>
                                                        
                                                            <td><?php echo $row['reliquat'];?></td>
                                                            <td><?php echo $row['total'];?></td>

                                            
                                                            <!-- <td style="text-align:center">
                                                                <div class=" d-flex g-2" style="text-align:center">
                                                                    <a href="dossier_scolaire?edit=<?php //echo $row['matricule']; ?>" class="btn text-primary bg-primary-transparent btn-icon py-1 me-2" data-bs-toggle="tooltip" data-bs-original-title="Voir dossier"><span class="bi bi-eye fs-16"></span></a>
                                                                    <a href="liste_eleves?edit=<?php //echo $row['matricule']; ?>" class="btn text-warning bg-warning-transparent btn-icon py-1 me-2" data-bs-toggle="tooltip" data-bs-original-title="Editer"><span class="bi bi-pen fs-16"></span></a>
                                                                    <a href="liste_eleves?delete=<?php //echo $row['matricule']; ?>" class="btn text-danger bg-danger-transparent btn-icon py-1" data-bs-toggle="tooltip" data-bs-original-title="Annuler"><span class="bi bi-trash fs-16"></span></a>
                                                                    
                                                                </div>
                                                            
                                                                </div>
                                                            </td> -->
                                                            <?php } ?>
                                                        </tr>
                                                    
                                                        </tbody>
                                                </table>
                                            </div>
                                            </div>
                                            <div class="card-footer">
                                                <div class="media mt-0">
                                                    <div class="media-user me-2">
                                                        <!-- <div class="avatar-list avatar-list-stacked">
                                                            <span class="avatar brround" style="background-image: url(../assets/images/users/12.jpg)"></span>
                                                            <span class="avatar brround" style="background-image: url(../assets/images/users/2.jpg)"></span> -->
                                                            <!-- <span class="avatar brround" style="background-image: url(../assets/images/users/9.jpg)"></span>
                                                            <span class="avatar brround" style="background-image: url(../assets/images/users/2.jpg)"></span>
                                                            <span class="avatar brround" style="background-image: url(../assets/images/users/4.jpg)"></span>
                                                            <span class="avatar brround text-primary">+28</span>
                                                        </div> -->
                                                    </div>
                                                    <!-- <div class="media-body">
                                                        <h6 class="mb-0 mt-2 ms-2">28 people like your photo</h6>
                                                    </div> -->
                                                    <div class="ms-auto">
                                                        <div class="d-flex mt-1">
                                                            <!-- <a class="new me-2 text-muted fs-16" href="JavaScript:void(0);"><span class=""><i class="fe fe-heart"></i></span></a> -->
                                                            <!-- <a class="new me-2 text-muted fs-16" href="JavaScript:void(0);"><span class=""><i class="fe fe-message-square"></i></span></a> -->
                                                            <a class="new text-muted fs-16" href="JavaScript:void(0);"><span class=""><i class="fe fe-share-2"></i></span></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    
                                            </div>

                                </div>
</div>
                            </div>
                            <!-- COL-END -->
                        </div>
                        <!-- ROW-1 CLOSED -->
                    </div>
                    <!-- CONTAINER CLOSED -->

                </div>
            </div>
            <!--app-content closed-->