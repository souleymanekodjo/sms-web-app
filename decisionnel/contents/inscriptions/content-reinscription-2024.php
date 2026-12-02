
<div class="main-content app-content mt-0">
                <div class="side-app">

                    <!-- CONTAINER -->
                    <div class="main-container container-fluid">

                        <!-- PAGE-HEADER -->
                        <div class="page-header">
                            <h1 class="page-title">Reinscriptions</h1>
                            <div>
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">Inscriptions</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Reinscription</li>
                                </ol>
                            </div>
                        </div>
                         <!-- Success Message -->
                        
                         <!-- EDIT -->
                    <div id="app">
                    <div class="container-fluid">
                    <?php include('confirmation.php'); ?>
                        <div class="row">
                            <!-- 12 -->
                            <div class="col-md-12 col-xl-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Interface des reinscriptions 2023-2024</h3>
                                    </div>
                                    <div class="card-body" style="background-color:#F5F5F5">
                                        <form action="notifications/reInscriptionController_2024.php" method="POST">
                                             <div class="container-fluid">
                                                <div class="row">
                                                    <div class="col-4">
                                                        <div class="form-group">
                                                            <label class="form-label" style="color:blue; font-size:14px; font-weight:bold">Niveau <span class="text-red"></span></label>
                                                                <select name="niveau" style="color:black; font-size:14px; font-weight:bold" class="form-control" v-model="newReinscription.id_niveau" required>
                                                                    <option v-for="niveau in niveaux" :value="niveau.idNiveau">{{niveau.nomNiveau}}</option>
                                                                </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="form-group">
                                                            <label class="form-label" style="color:blue; font-size:14px; font-weight:bold">Classe <span class="text-red"></span></label>
                                                                <select name="id_classe" style="color:black; font-size:14px; font-weight:bold" id="classe" class="form-control" v-model="newReinscription.id_classe" required>
                                                                    <option v-for="classe in classeByNiveau" :value="classe.idClasse">{{classe.nom_classe}}</option>
                                                                </select>     
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="form-group">
                                                            <label class="form-label" style="color:blue; font-size:14px; font-weight:bold">Eleve<span class="text-red"></span></label>
                                                                <select name="matricule" style="color:black; font-size:14px; font-weight:bold" id="eleve" class="form-control" v-model="newReinscription.matricule" required>
                                                                    <option v-for="eleve in elevesByClasse" :value="eleve.matricule">{{eleve.prenomEleve}} {{eleve.nomEleve}}</option>
                                                                </select>   
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12" >
                                                        </br>
                                                <!-- Infos eleves -->
                                                <div class="row">
                                                        </br>
                                                    <div class="col-md-12 col-xl-12" v-for="infos in infosElevesSelected">
                                                        <div class="card card m-b-20" style="background-color: #F1F6F9">
                                                            <div class="card-header"  style="background-color: #FFFFFF">
                                                                <h3 class="card-title" style="color:black; font-size:16px; font-weight:bold">Mise a jour des informations</h3>
                                                                <div class="card-options">
                                                                    <a href="javascript:void(0)" class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                                                                </div>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row" v-if="newReinscription.matricule">
                                                                    <div style="width: 100%; height: 20px; border-bottom: 1px solid; color:#DFDFDE; text-align: center">
                                                                        <span style="font-size: 20px; background-color: #FBFBFB; color: #283F8B; padding: 0 10px;">
                                                                            Eleve
                                                                        </span>
                                                                    </div>
                                                                    </br>
                                                                </div>
                                                                <!-- Row Eleve -->
                                                                <div class="row" >
                                                                   
                                                                    <div class="col-sm-4 col-md-4" >
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:blue; font-size:14px; font-weight:bold">Matricule<span class="text-red">*</span></label>
                                                                            <input type="text" style="color:black; font-size:14px; font-weight:bold" class="form-control" name="matricule" v-model="infos.matricule" disabled>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-4 col-md-4">
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:blue; font-size:14px; font-weight:bold">Prenom<span class="text-red">*</span></label>
                                                                            <input type="text" style="color:black; font-size:14px; font-weight:bold" class="form-control" name="prenomEleve" v-model="infos.prenomEleve" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-4 col-md-4">
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:blue; font-size:14px; font-weight:bold">NOM<span class="text-red">*</span></label>
                                                                            <input type="text" style="color:black; font-size:14px; font-weight:bold" class="form-control" name="nomEleve" v-model="infos.nomEleve" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-4 col-md-4">
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:blue; font-size:14px; font-weight:bold">Genre<span class="text-red">*</span></label>
                                                                            <input type="text" style="color:black; font-size:14px; font-weight:bold" class="form-control" name="sexe" v-model="infos.sexe" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-4 col-md-4">
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:blue; font-size:14px; font-weight:bold">Classe <span class="text-red">*</span></label>
                                                                            <input type="text" style="color:black; font-size:14px; font-weight:bold" class="form-control" name="nom_classe" v-model="infos.nom_classe" disabled>
                                                                            <!-- <input type="email" class="form-control" name="nom_classe" v-model="infos.nom_classe" disabled> -->

                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-4 col-md-4" >
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:blue; font-size:14px; font-weight:bold">Date de naissance <span class="text-red">*</span></label>
                                                                            <input type="text" style="color:black; font-size:14px; font-weight:bold" class="form-control" name="ddn" v-model="infos.dateNaissanceEleve" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-4 col-md-4" >
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:blue; font-size:14px; font-weight:bold">Lieu de naissance <span class="text-red">*</span></label>
                                                                            <input type="text" style="color:black; font-size:14px; font-weight:bold" class="form-control" name="lieuN" v-model="infos.lieuN" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-4 col-md-4" >
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:blue; font-size:14px; font-weight:bold">Localité (Adresse a jour)<span class="text-red">*</span></label>
                                                                            <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold" name="localite" id="" class="form-control" v-model="newReinscription.localite" required>
                                                                                <!-- <option >Selectionner la nouvelle classe</option> -->
                                                                                <option v-for="localite in localites" :value="localite.code_localite">{{localite.nom_localite}}</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>   
                                                                     <div class="col-sm-4 col-md-4" >
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:blue; font-size:14px; font-weight:bold">Photo d'identite</label>
                                                                            <input class="form-control" style="color:black; font-size:14px; font-weight:bold" type="file" name="file"/>
                                                                        </div>
                                                                    </div>    
                                                                    <!-- <div class="col-sm-12 col-md-12" >
                                                                        <div class="form-group mb-0">
                                                                            <input id="demo" type="file" name="files" accept=".jpg, .png, image/jpeg, image/png" multiple>
                                                                        </div>
                                                                    </div> -->
                                                                                                                     
                                                                    
                                                                   
                                                                </div>
                                                                </br>

                                                                <!-- Row Parent -->
                                                                <div class="row" >
                                                                    <div style="width: 100%; height: 20px; border-bottom: 1px solid; color:#DFDFDE; text-align: center">
                                                                        <span style="font-size: 20px; background-color: #FBFBFB; color: #283F8B; padding: 0 10px;">
                                                                            Parent
                                                                        </span>
                                                                    </div>
                                                                    </br>
                                                                </div>
                                                                <div class="row" >
                                                                    </br>

                                                                    <div class="col-sm-3 col-md-3" >
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:blue; font-size:14px; font-weight:bold">Prenom <span class="text-red">*</span></label>
                                                                            <input type="text" style="color:black; font-size:14px; font-weight:bold" class="form-control" name="prenomParent" v-model="infos.prenomParent" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-3 col-md-3">
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:blue; font-size:14px; font-weight:bold">Nom <span class="text-red">*</span></label>
                                                                            <input type="text" class="form-control" style="color:black; font-size:14px; font-weight:bold" name="nomParent" v-model="infos.nomParent" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-3 col-md-3">
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:blue; font-size:14px; font-weight:bold">Telephone <span class="text-red">*</span></label>
                                                                            <input type="text" class="form-control" style="color:black; font-size:14px; font-weight:bold" name="telephone" v-model="infos.telephone" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-3 col-md-3" >
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:blue; font-size:14px; font-weight:bold">Email</label>
                                                                            <input type="email" class="form-control" style="color:black; font-size:14px; font-weight:bold" name="email" v-model="infos.email">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                               
                                                            </div>
                                                        </div>      
                                                    </div>              
                                                </div>
                                                <!-- Paiements... v-if="newReinscription.matricule"-->
                                                <div class="row" v-if="newReinscription.matricule">
                                             
                                                    <div class="col-md-12 col-xl-12">
                                                        <div class="card card m-b-20" style="background-color: #FFFBF5">
                                                            <div class="card-header" style="background-color: #FFFFFF">
                                                                <h3 class="card-title" style="color:red; font-size:16px; font-weight:bold">Reinscription <strong style="color:red; font-size:16px; font-weight:bold">2023-2024</strong></h3>
                                                                <div class="card-options">
                                                                    <a href="javascript:void(0)" class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                                                                </div>
                                                            </div>
                                                            <div class="card-body">
                                                                <!-- classe, exemptions, choix cours -->
                                                                <div class="row">
                                                                    <!-- classe... -->
                                                                    <div class="col-6">
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:blue; font-size:14px; font-weight:bold">Niveau</label>
                                                                            <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold" name="nNiveau" id="" class="form-control" v-model="newReinscription.nNiveau" required>
                                                                                <!-- <option >Selectionner la nouvelle classe</option> -->
                                                                                <option v-for="niveau in niveaux" :value="niveau.idNiveau">{{niveau.nomNiveau}}</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-6">
                                                                        <div class="form-group">
                                                                            <label class="form-label"  style="color:blue; font-size:14px; font-weight:bold">Preciser la classe</label>
                                                                            <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold" name="idNouvelleClasse" id="" class="form-control" v-model="newReinscription.id_nouvelle_classe" required>
                                                                                <!-- <option >Selectionner la nouvelle classe</option> -->
                                                                                <option v-for="classe in selectedNewClasse" :value="classe.idClasse">{{classe.nom_classe}}</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                 
                                                                    <div class="row" v-if="newReinscription.id_nouvelle_classe">
                                                                
                                                              
                                                                        <div class="row">
                                                                        </br>
                                                                            <div style="width: 100%; height: 20px; border-bottom: 1px solid; color:#DFDFDE; text-align: center">
                                                                                <span style="font-size: 20px; background-color: #FBFBFB; color: #283F8B; padding: 0 10px;">
                                                                                    Tarification
                                                                                </span>
                                                                            </div>
                                                                            </br>
                                                                        </div>
                                                                    </br>
                                                           
                                                                    <!-- Reduction -->
                                                                        <!-- classe... -->
                                                                        <div class="col-xl-12">
                                                                            <div class="form-group">
                                                                                <label class="form-label" style="color:blue; font-size:14px; font-weight:bold;text-align:center">Reduction</label>
                                                                                <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold; text-align:center" name="reduction" class="form-control" v-model="newReinscription.reduction" required>
                                                                                    <option value="0">NON</option>
                                                                                    <option value="1">OUI</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-xl-12" v-if="newReinscription.reduction==1">
                                                                            <div class="form-group">
                                                                                <label class="form-label" style="color:blue; font-size:14px; font-weight:bold;text-align:center">Montant de la reduction</label>
                                                                                <input type="text" class="form-control" style="color:black; font-size:14px; font-weight:bold; text-align:center" name="telephone" v-model="newReinscription.montant_reduction" required>
                                                                            </div>
                                                                        </div>
                                                                    
                                                                    <div class="col-lg-12 col-xl-12 col-sm-12 col-md-12 text-center" v-if="newReinscription.reduction==0 || newReinscription.reduction==1 && newReinscription.montant_reduction">
                                                                            <div class="card" style="background-color: #F1F6F9">
                                                                                <div class="card-header">
                                                                                    <div class="card-title">Recapitulatif des frais </div>
                                                                                </div>
                                                                                <div class="card-body py-2">

                                                                                    <div class="table-responsive">
                                                                                        <table class="table table-borderless text-nowrap mb-0">
                                                                                            <tbody>
                                                                                                <tr>
                                                                                                <!-- <td class="text-start">Droit d'inscription</td> -->
                                                                                                    <div class="row">
                                                                                                        <!-- Frais inscription -->
                                                                                                        <div class="card card-collapsed" v-for="fraisIncription in fraisInscriptionClasse">
                                                                                                            <div class="card-header" style="background-color:#FFFFFF; width:100%">

                                                                                                                <h3 class="card-title">Frais d'inscription</h3>
                                                                                                                <div class="card-options">
                                                                                                                <h3 class="card-title" style="color:black">{{fraisIncription.total}} F</h3>
                                                                                                                    <a href="javascript:void(0)" class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="card-body" style="background-color:#FBFBFB">
                                                                                                                <div class="row">
                                                                                                                    <div class="col">Droit d'inscription</div>
                                                                                                                    <div class="col">Pharmacie</div>
                                                                                                                    <div class="col">Total</div>
                                                                                                                </div>
                                                                                                                <div class="row">
                                                                                                                    <div class="col">{{fraisIncription.droit_inscription}} F</div>
                                                                                                                    <div class="col">{{fraisIncription.pharmacie}} F</div>
                                                                                                                    <div class="col">{{fraisIncription.total}} F</div>
                                                                                                                </div>
                                                                                                        
                                                                                                                </div>                                                                                                                    <!-- details -->
                                                                                                                
                                                                                                            </div> 
                                                                                                        </div>
                                                                                                        <!-- Tenue -->
                                                                                                        <div class="card card-collapsed" v-for="fraisIncription in fraisInscriptionClasse">
                                                                                                            <div class="card-header" style="background-color:#FFFFFF; width:100%">

                                                                                                                <h3 class="card-title">Tenues</h3>
                                                                                                                <div class="card-options">
                                                                                                                <h3 class="card-title" style="color:black">75 000 F</h3>
                                                                                                                    <a href="javascript:void(0)" class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="card-body" style="background-color:#FBFBFB">
                                                                                                                <div class="row">
                                                                                                                    <div class="col">Trois uniformes</div>
                                                                                                                    <div class="col">Sport</div>
                                                                                                                    <div class="col">Blouson</div>
                                                                                                                    <div class="col">Pull</div>
                                                                                                                    <div class="col">Total</div>
                                                                                                                </div>
                                                                                                                <div class="row">
                                                                                                                    <div class="col">35 000 F</div>
                                                                                                                    <div class="col">10 000 F</div>
                                                                                                                    <div class="col">10 000 F</div>
                                                                                                                    <div class="col">20 000 F</div>
                                                                                                                    <div class="col">75 000 F</div>
                                                                                                                </div>
                                                                                                        
                                                                                                                </div>                                                                                                                    <!-- details -->
                                                                                                                
                                                                                                            </div> 
                                                                                                        </div>
                                                                                                        <div class="row">
                                                                                                        
                                                                                                        <div class="card card-collapsed">
                                                                                                            <div class="card-header" style="background-color:#FFFFFF; width:100%">
                                                                                                                <h3 class="card-title">Frais de scolarite Octobre</h3>
                                                                                                                <div class="card-options">
                                                                                                                <h3 class="card-title" style="color:black" v-if="newReinscription.reduction==0">{{fraisScolariteTarifNormal}} F</h3>
                                                                                                                <h3 class="card-title" style="color:black" v-if="newReinscription.reduction==1">{{fraisScolariteTarifReduit}} F</h3>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="card card-collapsed">
                                                                                                            <div class="card-header" style="background-color:#FFFFFF; width:100%">
                                                                                                                <h3 class="card-title">Frais de scolarite Juillet</h3>
                                                                                                                <div class="card-options">
                                                                                                                <h3 class="card-title" style="color:black" v-if="newReinscription.reduction==0">{{fraisScolariteTarifNormal}} F</h3>
                                                                                                                <h3 class="card-title" style="color:black" v-if="newReinscription.reduction==1">{{fraisScolariteTarifReduit}} F</h3>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div> 
                                                                                                        <div class="card card-collapsed" v-if="newReinscription.id_nouvelle_classe == 12 || newReinscription.id_nouvelle_classe ==13 || newReinscription.id_nouvelle_classe == 14">
                                                                                                            <div class="card-header" style="background-color:#FFFFFF; width:100%">
                                                                                                                <h3 class="card-title">Reprographie</h3>
                                                                                                                <div class="card-options">
                                                                                                                <h3 class="card-title" style="color:black">3 000 F</h3>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div> 
                                                                                                    </div>
                                                                                              
                                                                                                </tr>
                                                                                               
                                                                                                <tr>
                                                                                                    <td class="text-start fs-18">Total a payer</td>
                                                                                                    <td class="text-end" v-if="totalApayer"><span class="ms-2 fw-bold fs-23">{{totalApayer}} F CFA</span></td>
                                                                                                </tr>
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="card-footer">
                                                                                    <div class="btn-list" style="color:white; font-weight:bold; font-size:18px">
                                                                                        <!-- <a href="shop.html" class="btn btn-primary"><i class="fa fa-arrow-left me-1"></i>Continue Shopping</a> -->
                                                                                        <a class="btn btn-success float-sm-end" @click="encaissement=true" ><strong style="font-size:16px; font-weight:bold">Encaisser le paiement</strong><i class="fa fa-arrow-right ms-1"></i></a>
                                                                                    </div>
                                                                                </div>
                                                                                </div>
                                                                                <div class="col-lg-12 col-xl-2 col-sm-12 col-md-12 text-center"></div>
                                                                            </div>
                                                                            
                                                                      
                                                                    </div>
                                                            </div>
                                                        </div>      
                                                               
                                                    </div>
                                                </div>
                                                <!-- Fin inscription -->
                                            </div>
                                            
                                            </div>
                                                       <!-- Encaissement -->
                                            <div class="row" v-if="encaissement">
                                                    <div class="container-fluid">
                                                        <div class="card" style="background-color: #FBFBFB">
                                                            <div class="card-header"  style="background-color: #FFFFFF">
                                                                <h3 class="card-title">Encaissement</h3>
                                                                <div class="card-options">
                                                                    <a href="javascript:void(0)" class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                                                                </div>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div style="width: 100%; height: 20px; border-bottom: 1px solid; color:#DFDFDE; text-align: center">
                                                                        <pan style="font-size: 20px; background-color: #FBFBFB; color: #283F8B; padding: 0 10px;">
                                                                            Reglement integrale du montant ?
                                                                        </pan>
                                                                    </div>
                                                                    </br> </br>
                                                                        <div class="row text-center">
                                                                            <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold; text-align:center" name="paiement_integrale" id="" class="form-control" v-model="newReinscription.reglement_integrale" required>
                                                                                <option value="1">OUI</option>
                                                                                <!-- <option value="0">NON</option> -->
                                                                            </select>
                                                                        </div>
                                                                        </br> </br>
                                                                     <!-- Reglement integralement -->
                                                                    <div class="row" v-if="newReinscription.reglement_integrale==1">
                                                                    </br>    
                                                                    <div style="width: 100%; height: 20px; border-bottom: 1px solid; color:#DFDFDE; text-align: center">
                                                                            <span style="font-size: 20px; background-color: #FBFBFB; color: #283F8B; padding: 0 10px;">
                                                                                Montants encaissés
                                                                            </span>
                                                                        </div>
                                                                        </br> </br>
                                                                        <!-- Terminal -->
                                                                        <div class="row" v-if="newReinscription.id_nouvelle_classe == 12 || newReinscription.id_nouvelle_classe ==13 || newReinscription.id_nouvelle_classe == 14">
                                                                            <div class="col-sm-3 col-md-3" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Frais d'inscription</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalInscription" class="form-control" name="fraisInscriptionVerse" disabled>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3 col-md-3" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Scolarite</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalFraisScolariteAverser" class="form-control" name="fraisScolariteVerse" disabled>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3 col-md-3">
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Tenues</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="tenueAverser" class="form-control" name="fraisTenueVerse" disabled>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3 col-md-3">
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Reprographie</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="reproAverser" class="form-control" name="fraisReprographieVerse" disabled>
                                                                                </div>
                                                                            </div>
                                                                            
                                                                       
                                                                        </div>
                                                                        <!-- others classes -->
                                                                        <div class="row" v-if="newReinscription.id_nouvelle_classe != 12 && newReinscription.id_nouvelle_classe !=13 && newReinscription.id_nouvelle_classe != 14">
                                                                            <div class="col-sm-4 col-md-4" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Frais d'inscription</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalInscription" class="form-control" name="fraisInscriptionVerse" disabled>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4 col-md-4" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Scolarite</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalFraisScolariteAverser" class="form-control" name="fraisScolariteVerse" disabled>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4 col-md-4">
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Tenues</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="tenueAverser" class="form-control" name="fraisTenueVerse" disabled>
                                                                                </div>
                                                                            </div>
                                                                       
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-sm-4 col-md-4" >
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Total a payer</label>
                                                                                        <input type="text" style="background-color:#F6FBF4; font-size:17px; color:blue; font-weight:bold" class="form-control" v-model="totalApayer" disabled>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-4 col-md-4" >
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Total reglé</label>
                                                                                        <input type="text" style="background-color:#FEFBE7; font-size:17px; color:green; font-weight:bold" v-model="totalApayer" class="form-control" name="totalPaye" disabled>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-4 col-md-4" >
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Reste a payer</label>
                                                                                        <input type="text" style="background-color:#FFEEEE; font-size:17px; color:red; font-weight:bold" value="0" class="form-control" name="resteApayer" disabled>
                                                                                    </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Reglement partiel -->
                                                                        <div class="row" v-if="newReinscription.reglement_integrale==0">
                                                                        <div style="width: 100%; height: 20px; border-bottom: 1px solid; color:#DFDFDE; text-align: center">
                                                                            <span style="font-size: 20px; background-color: #FBFBFB; color: #283F8B; padding: 0 10px;">
                                                                                Montants versés
                                                                            </span>
                                                                        </div>
                                                                        </br> </br>
                                                                         <!-- Terminal -->
                                                                         <div class="row" v-if="newReinscription.id_nouvelle_classe == 12 || newReinscription.id_nouvelle_classe ==13 || newReinscription.id_nouvelle_classe == 14">
                                                                            <div class="col-sm-3 col-md-3" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Frais d'inscription</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalverseFi" class="form-control" name="fraisInscriptionVerse">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3 col-md-3" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Scolarite</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalverseScolarite" class="form-control" name="fraisScolariteVerse">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3 col-md-3">
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Tenues</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalverseTenue" class="form-control" name="fraisTenueVerse">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3 col-md-3">
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Reprographie</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalverseRepro" class="form-control" name="fraisReprographieVerse">
                                                                                </div>
                                                                            </div>
                                                                            
                                                                       
                                                                        </div>
                                                                        <!-- others classes -->
                                                                        <div class="row" v-if="newReinscription.id_nouvelle_classe != 12 && newReinscription.id_nouvelle_classe !=13 && newReinscription.id_nouvelle_classe != 14">
                                                                            <div class="col-sm-4 col-md-4" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Frais d'inscription</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalverseFi"     class="form-control" name="fraisInscriptionVerse">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4 col-md-4" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Scolarite</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalverseScolarite" class="form-control" name="fraisScolariteVerse">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4 col-md-4">
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Tenues</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalverseTenue" class="form-control" name="fraisTenueVerse">
                                                                                </div>
                                                                            </div>
                                                                       
                                                                        </div>

                                                                        <div class="row">
                                                                            <div class="col-sm-4 col-md-4" >
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Total a payer</label>
                                                                                        <input type="text" min="0" style="background-color:#F6FBF4; font-size:17px; color:blue; font-weight:bold" class="form-control" v-model="totalApayer">
                                                                                    </div>
                                                                                </div>
                                                                                <!-- Total verser en attente de calcul -->
                                                                                <div class="col-sm-4 col-md-4" v-if="!totalVersePartiel">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Total versé</label>
                                                                                        <input type="text" min="0" style="background-color:#FEFBE7; font-size:17px; color:green; font-weight:bold" value="0" class="form-control" name="totalPaye">
                                                                                    </div>
                                                                                </div>
                                                                                <!-- Total verse calculé -->
                                                                                <div class="col-sm-4 col-md-4" v-if="totalVersePartiel && totalVersePartiel !=0">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Total versé</label>
                                                                                        <input type="text" min="0" style="background-color:#FEFBE7; font-size:17px; color:green; font-weight:bold" v-model="totalVersePartiel" class="form-control" name="totalApayer">
                                                                                    </div>
                                                                                </div>
                                                                                <!-- Reste a payer en attente de calcul -->
                                                                                <div class="col-sm-4 col-md-4" v-if="!totalVersePartiel">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Reste a payer</label>
                                                                                        <input type="text" min="0" style="background-color:#FFEEEE; font-size:17px; color:red; font-weight:bold" v-model="totalApayer" class="form-control" name="montant_total_verse">
                                                                                    </div>
                                                                                </div>
                                                                                <!-- Reste a payer calculé -->
                                                                                <div class="col-sm-4 col-md-4" v-if="totalVersePartiel && totalVersePartiel !=0">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Reste a payer</label>
                                                                                        <input type="text" min="0" style="background-color:#FFEEEE; font-size:17px; color:red; font-weight:bold" v-model="restant_a_verser" class="form-control" name="reste_a_payer">
                                                                                    </div>
                                                                                </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row"></br> </br></div>

                                                                <!-- Recuperation des attributs -->
                                                                        <!-- Eleve -->
                                                                        <input type="hidden" name="matricule" :value="infosElevesSelected[0].matricule">
                                                                        <input type="hidden" name="prenomEleve" :value="infosElevesSelected[0].prenomEleve">
                                                                        <input type="hidden" name="nomEleve" :value="infosElevesSelected[0].nomEleve">
                                                                        <input type="hidden" name="dateN" :value="infosElevesSelected[0].dateNaissanceEleve">
                                                                        <input type="hidden" name="lieuN" :value="infosElevesSelected[0].lieuN">
                                                                        <input type="hidden" name="localite" :value="newReinscription.localite">
                                                                        <input type="hidden" name="sexe" :value="infosElevesSelected[0].sexe">
                                                                        <!-- Classe -->
                                                                        <input type="hidden" name="code_classe" :value="newReinscription.code_classe">                                                                       
                                                                        <input type="hidden" name="id_nouvelle_classe" :value="newReinscription.id_nouvelle_classe">
                                                                        <input type="hidden" name="id_ancienne_classe" :value="newReinscription.id_classe">




                                                                        
                                                                        <!-- Parent -->
                                                                        <input type="hidden" name="prenomParent" :value="infosElevesSelected[0].prenomParent">
                                                                        <input type="hidden" name="nomParent" :value="infosElevesSelected[0].nomParent">
                                                                        <input type="hidden" name="telephone" :value="infosElevesSelected[0].telephone">
                                                                        <input type="hidden" name="email" :value="infosElevesSelected[0].email">
                                                                        
                                                                        <!-- Montants a payer -->
                                                                        <input type="hidden" name="fraisInscriptionApayer" :value="totalInscription">
                                                                        <input type="hidden" name="fraisScolariteApayer" :value="totalScolariteAverser">
                                                                        <input type="hidden" name="fraisTenueApayer" :value="tenueAverser">
                                                                        <input type="hidden" name="fraisReproApayer" :value="reproAverser">
                                                                        <input type="hidden" name="totalApayer" :value="totalApayer">
                                                                        <input type="hidden" name="fraisService" :value="fraisServiceTotal">

                                                                        <!-- Paiements integrales -->
                                                                        <input type="hidden" name="p_i_inscription" :value="totalInscription">
                                                                        <input type="hidden" name="p_i_scolarite" :value="totalFraisScolariteAverser">
                                                                        <input type="hidden" name="p_i_tenue" :value="tenueAverser">
                                                                        <input type="hidden" name="p_i_repro" :value="reproAverser">

                                                                        <!-- Paiements partiels -->
                                                                        <input type="hidden" name="p_p_inscription" :value="totalverseFi">
                                                                        <!-- <input type="hidden" name="p_p_droit_inscription" :value="montant_droit_inscription_verse"> -->
                                                                        <input type="hidden" name="p_p_tenue" :value="totalverseTenue">
                                                                        <input type="hidden" name="p_p_scolarite" :value="totalverseScolarite">
                                                                        <input type="hidden" name="p_p_repro" :value="totalverseRepro">


                                                                        <!-- Montants payes -->
                                                                        <input type="hidden" name="fraisInscriptionVerse" :value="fInscriptionVerse">
                                                                        <input type="hidden" name="fraisScolariteVerse" :value="fScolariteVerse">
                                                                        <input type="hidden" name="fraisCantineVerse" :value="fCantineVerse">
                                                                        <input type="hidden" name="fraisTransportVerse" :value="fTransportVerse">
                                                                        <input type="hidden" name="totalVerse" :value="totalVerse">

                                                                        <!-- <input type="hidden" name="resteApayer" :value="resteApayer"> -->

                                                                        <!-- Paiements partiel -->
                                                                        <input type="hidden" name="montant_total_verse_partiel" :value="totalVersePartiel">
                                                                        <input type="hidden" name="reste_a_payer" :value="restant_a_verser">

                                                                        
                                                                        








                                                                <!-- Fin recup -->
                                                                <div class="row">
                                                                <!-- <input type="hidden" name="salles[]" value="selectedSalles"> -->
                                                                    <button type="submit" name="validerReinscription" class="btn btn-success-light"><strong style="color: black; font-size:18px">Valider la reinscription</strong> </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <!-- Epreuves -->

                                        
                                        </form>
                                             </div> </div>
                                         
                                    </div>
                                </div>
                            </div>     </div>
                            </div>
                            <!-- <div class="col-md-12 col-xl-3">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Candidats</h3>
                                    </div>
                                    <div class="card-body" style="background-color:#F5F5F5">
                                        <div class="form-row">
                                        <div class="card-body pb-0">
                                        <ul class="task-list">
                                            <li v-for=" c in selectedCandidats" class="d-sm-flex">
                                                <div>
                                                    <i class="task-icon bg-primary"></i>
                                                    <h6 class="fw-semibold">{{c.prenom}} {{c.nom}}
                                                    </h6>
                                                    <p class="text-muted fs-12"><a href="javascript:void(0)" class="fw-semibold">{{c.telephone}}</a></p>
                                                </div>
                                            </li>
                                         
                                        </ul>
                                    </div>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                        </div>

                        </div>
                        </div>

                       
  