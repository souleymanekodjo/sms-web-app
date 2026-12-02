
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
                                        <h3 class="card-title">Interface des reinscriptions</h3>
                                    </div>
                                    <div class="card-body" style="background-color:#F5F5F5">
                                        <form action="notifications/reInscriptionController.php" method="POST">
                                             <div class="container-fluid">
                                        <div class="row">
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label class="form-label">Niveau <span class="text-red"></span></label>
                                                            <select name="niveau" class="form-control" v-model="newReinscription.id_niveau" required>
                                                                <option v-for="niveau in niveaux" :value="niveau.idNiveau">{{niveau.nomNiveau}}</option>
                                                            </select>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label class="form-label">Classe <span class="text-red"></span></label>
                                                            <select name="id_classe" id="SelectNiveau" class="form-control" v-model="newReinscription.id_classe" required>
                                                                <option v-for="classe in previousClasseByNiveau" :value="classe.idClasse">{{classe.nomClasse}}</option>
                                                            </select>     
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label class="form-label">Eleve<span class="text-red"></span></label>
                                                            <select name="matricule" id="SelectNiveau" class="form-control" v-model="newReinscription.matricule" required>
                                                                <option v-for="eleve in elevesByClasse" :value="eleve.matricule">{{eleve.prenomEleve}} {{eleve.nomEleve}}</option>
                                                            </select>   
                                                    </div>
                                                </div>

                                            <div class="col-sm-12" >
                                             </br>
                                                <!-- Infos eleves -->
                                                <div class="row">
                                                </br>
                                                    <div class="col-md-12 col-xl-12" v-for="infos in infosElevesSelected">
                                                        <div class="card card m-b-20" style="background-color: #FBFBFB">
                                                            <div class="card-header"  style="background-color: #FFFFFF">
                                                                <h3 class="card-title">Mise a jour des informations</h3>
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
                                                                            <label class="form-label">Matricule<span class="text-red">*</span></label>
                                                                            <input type="text" class="form-control" name="prenomEleve" v-model="infos.matricule" disabled>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-4 col-md-4">
                                                                        <div class="form-group">
                                                                            <label class="form-label">Prenom<span class="text-red">*</span></label>
                                                                            <input type="text" class="form-control" name="prenomEleve" v-model="infos.prenomEleve" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-4 col-md-4">
                                                                        <div class="form-group">
                                                                            <label class="form-label">NOM<span class="text-red">*</span></label>
                                                                            <input type="text" class="form-control" name="nomEleve" v-model="infos.nomEleve" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-4 col-md-4">
                                                                        <div class="form-group">
                                                                            <label class="form-label">Genre<span class="text-red">*</span></label>
                                                                            <input type="text" class="form-control" name="sexe" v-model="infos.sexe" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-4 col-md-4">
                                                                        <div class="form-group">
                                                                            <label class="form-label">Classe <span class="text-red">*</span></label>
                                                                            <input type="text" class="form-control" name="nomClasse" v-model="infos.nomClasse" disabled>
                                                                            <!-- <input type="email" class="form-control" name="nomClasse" v-model="infos.nomClasse" disabled> -->

                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-4 col-md-4" >
                                                                        <div class="form-group">
                                                                            <label class="form-label">Date de naissance <span class="text-red">*</span></label>
                                                                            <input type="text" class="form-control" name="ddn" v-model="infos.dateNaissanceEleve" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-4 col-md-4" >
                                                                        <div class="form-group">
                                                                            <label class="form-label">Lieu de naissance <span class="text-red">*</span></label>
                                                                            <input type="text" class="form-control" name="lieuN" v-model="infos.lieuN" required>
                                                                        </div>
                                                                    </div>   
                                                                     <div class="col-sm-8 col-md-8" >
                                                                        <div class="form-group">
                                                                            <label class="form-label">Photo d'identite</label>
                                                                            <input class="form-control" type="file" name="file"/>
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
                                                                            <label class="form-label">Prenom <span class="text-red">*</span></label>
                                                                            <input type="text" class="form-control" name="prenomParent" v-model="infos.prenomParent" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-3 col-md-3">
                                                                        <div class="form-group">
                                                                            <label class="form-label">Nom <span class="text-red">*</span></label>
                                                                            <input type="text" class="form-control" name="nomParent" v-model="infos.nomParent" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-3 col-md-3">
                                                                        <div class="form-group">
                                                                            <label class="form-label">Telephone <span class="text-red">*</span></label>
                                                                            <input type="text" class="form-control" name="telephone" v-model="infos.telephone" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-3 col-md-3" >
                                                                        <div class="form-group">
                                                                            <label class="form-label">Email</label>
                                                                            <input type="email" class="form-control" name="email" v-model="infos.email">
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
                                                        <div class="card card m-b-20" style="background-color: #FBFBFB">
                                                            <div class="card-header" style="background-color: #FFFFFF">
                                                                <h3 class="card-title">Inscription 2022-2023</h3>
                                                                <div class="card-options">
                                                                    <a href="javascript:void(0)" class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                                                                </div>
                                                            </div>
                                                            <div class="card-body">
                                                                <!-- classe, exemptions, choix cours -->
                                                                <div class="row">
                                                                    <!-- classe... -->
                                                                    <div class="col-4">
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="text-align:center">Niveau</label>
                                                                            <select style="background-color:#FDFAF6" name="nNiveau" id="" class="form-control" v-model="newReinscription.nNiveau" required>
                                                                                <!-- <option >Selectionner la nouvelle classe</option> -->
                                                                                <option v-for="niveau in niveaux" :value="niveau.idNiveau">{{niveau.nomNiveau}}</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-4">
                                                                        <!-- <div class="col-sm-12 col-md-12"> -->
                                                                            <div class="form-group">
                                                                                <label class="form-label" style="text-align:center">Classe</label>
                                                                                    <select style="background-color:#FDFAF6" name="codeClasse" id="" class="form-control" v-model="newReinscription.code_classe" required>
                                                                                    <!-- <option >Selectionner la nouvelle classe</option> -->
                                                                                        <option v-for="ref_classe in selectedNewClasse" :value="ref_classe.code_classe">{{ref_classe.classe}}</option>
                                                                                    </select>
                                                                            </div>
                                                                        <!-- </div> -->
                                                                    </div>
                                                                    <div class="col-4">
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="text-align:center">Preciser la classe</label>
                                                                            <select style="background-color:#FDFAF6" name="idNouvelleClasse" id="" class="form-control" v-model="newReinscription.id_nouvelle_classe" required>
                                                                                <!-- <option >Selectionner la nouvelle classe</option> -->
                                                                                <option v-for="classe in selectedClasseByRef" :value="classe.idClasse">{{classe.nom_classe}}</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <!-- Sans choix de cours -->
                                                                    <div class="row" v-if="newReinscription.code_classe && newReinscription.id_nouvelle_classe">
                                                                        <div class="col-12">
                                                                            <!-- En-tete -->
                                                                            <div class="row">
                                                                                <div style="width: 100%; height: 20px; border-bottom: 1px solid; color:#DFDFDE; text-align: center">
                                                                                    <span style="font-size: 20px; background-color: #FBFBFB; color: #283F8B; padding: 0 10px;">
                                                                                        Exemptions (Cours)
                                                                                    </span>
                                                                                </div>
                                                                                </br>
                                                                            </div>
                                                                            </br>
                                                                            <!-- champs -->
                                                                            <div class="row">
                                                                            </br>
                                                                            <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">EPS</label>
                                                                                            <select style="background-color:#FDFAF6" name="eps" id="" class="form-control" v-model="newReinscription.eps">
                                                                                                <option value="apte" selected>Apte</option>
                                                                                                <option value="inapte">Inapte</option>
                                                                                            </select>
                                                                                    </div>
                                                                                </div>
                                                              
                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Coran</label>
                                                                                            <select style="background-color:#FDFAF6" name="coran" id="" class="form-control" v-model="newReinscription.coran">
                                                                                                <option value="apte" selected>Apte</option>
                                                                                                <option value="inapte">Exempté</option>
                                                                                            </select>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            </div>
                                                                    
                                                                    </div>
                                                                    <!-- Fin avec choix -->
                                                                </div>
                                                                    <div class="row" v-if="newReinscription.code_classe && newReinscription.id_nouvelle_classe">
                                                                    
                                                                        <div class="col-12">
                                                                            <!-- En-tete -->
                                                                            <div class="row">
                                                                                <div style="width: 100%; height: 20px; border-bottom: 1px solid; color:#DFDFDE; text-align: center">
                                                                                    <span style="font-size: 20px; background-color: #FBFBFB; color: #283F8B; padding: 0 10px;">
                                                                                        Abonnements
                                                                                    </span>
                                                                                </div>
                                                                                </br>
                                                                            </div>
                                                                            </br>
                                                                            <!-- champs -->
                                                                             <!-- Transport 0  -->
                                                                             <div class="row" v-if="newReinscription.transport != 1">
                                                                                </br>
                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Cantine</label>
                                                                                            <select style="background-color:#FDFAF6" name="cantine" id="" class="form-control" v-model="newReinscription.cantine" >
                                                                                                <option :value="1">OUI</option>
                                                                                                <option :value="0">NON</option>
                                                                                            </select>
                                                                                     </div>
                                                                                </div>
                                                              
                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Transport</label>
                                                                                            <select style="background-color:#FDFAF6" name="transport" id="" class="form-control" v-model="newReinscription.transport">
                                                                                                <option :value="1">OUI</option>
                                                                                                <option :value="0">NON</option>
                                                                                            </select>
                                                                                    </div>
                                                                                </div>
                                                            
                                                                            </div>
                                                                            <!-- Transport 1  -->
                                                                            <div class="row" v-if="newReinscription.transport == 1">
                                                                                </br>
                                                                                <div class="col-sm-4 col-md-4">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Cantine</label>
                                                                                            <select style="background-color:#FDFAF6" name="cantine" id="" class="form-control" v-model="newReinscription.cantine">
                                                                                                <option :value="1">OUI</option>
                                                                                                <option :value="0">NON</option>
                                                                                            </select>
                                                                                     </div>
                                                                                </div>
                                                              
                                                                                <div class="col-sm-4 col-md-4">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Transport</label>
                                                                                            <select style="background-color:#FDFAF6" name="transport" id="" class="form-control" v-model="newReinscription.transport">
                                                                                                <option :value="1">OUI</option>
                                                                                                <option :value="0">NON</option>
                                                                                            </select>
                                                                                    </div>
                                                                                </div>
                                                            
                                                                                <div class="col-sm-4 col-md-4">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Zone</label>
                                                                                            <select style="background-color:#FDFAF6" name="zone" id="" class="form-control" v-model="newReinscription.zone">
                                                                                                <option :value="1">Zone 1 </option>
                                                                                                <option :value="2">Zone 2</option>
                                                                                                <option :value="3">Zone 3</option>
                                                                                            </select>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            
                                                                        </div>
                                                                   
                                                                        </br>
                                                                    </div>
                                                                    <div class="row" v-if="newReinscription.code_classe && newReinscription.id_nouvelle_classe">
                                                                
                                                              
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
                                                           
                                                                    <!-- Frequence -->
                                                                    <div class="row">
                                                                    <!-- classe... -->
                                                                    <div class="col-xl-6">
                                                                        <div class="form-group">
                                                                            <label class="form-label">Reduction</label>
                                                                                <select style="background-color:#FDFAF6" name="reduction" id="" class="form-control" v-model="newReinscription.reduction" required>
                                                                                    <option :value="0">NON</option>
                                                                                    <option :value="1">OUI</option>
                                                                                </select>
                                                                            </div>
                                                                    </div>
                                                                    <div class="col-xl-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label" style="text-align:center">Frequence des paiements</label>
                                                                                <select style="background-color:#FDFAF6" name="frequencePaiements" id="" class="form-control" v-model="newReinscription.frequence" required>
                                                                                    <!-- <option >Selectionner la frequence</option> -->
                                                                                    <option v-for="frequence in frequencePaiements" :value="frequence.code_frequence">{{frequence.frequence}}</option>
                                                                                </select>
                                                                            </div>
                                                                    </div>
                                                                    
                                                                    </div>
                                                                    
                                                                    <div class="col-lg-12 col-xl-2 col-sm-12 col-md-12 text-center"></div>

                                                                    <div class="col-lg-12 col-xl-8 col-sm-12 col-md-12 text-center" v-if="newReinscription.frequence">
                                                                            <div class="card" style="background-color:#FEFBF6">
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
                                                                                                                        <div class="col">Tenue</div>
                                                                                                                        <div class="col">Infirmerie</div>
                                                                                                                        <div class="col">Total</div>
                                                                                                                    </div>
                                                                                                                    <div class="row">
                                                                                                                        <div class="col">{{fraisIncription.droit_inscription}} F</div>
                                                                                                                        <div class="col">{{fraisIncription.tenue}} F</div>
                                                                                                                        <div class="col">{{fraisIncription.infirmerie}} F</div>
                                                                                                                        <div class="col">{{fraisIncription.total}} F</div>
                                                                                                                    </div>
                                                                                                            
                                                                                                                    </div>                                                                                                                    <!-- details -->
                                                                                                                   
                                                                                                                </div> 
                                                                                                        </div>
                                                                                                        <div class="row">
                                                                                                        
                                                                                                        <div class="card card-collapsed" v-for="fraisScolarite in fraisScolariteClasseFrequence">
                                                                                                            <div class="card-header" style="background-color:#FFFFFF; width:100%">

                                                                                                                <h3 class="card-title" v-if="newReinscription.frequence==1">Frais de scolarite Octobre</h3>
                                                                                                                <h3 class="card-title" v-if="newReinscription.frequence==2">Frais de scolarite Trimestre 1</h3>
                                                                                                                <h3 class="card-title" v-if="newReinscription.frequence==3">Frais de scolarite 2022-2023</h3>
                                                                                                                <div class="card-options">
                                                                                                                <h3 class="card-title" style="color:black" v-if="newReinscription.reduction == 0">{{fraisScolarite.tarif}} F</h3>
                                                                                                                <h3 class="card-title" style="color:black" v-if="newReinscription.reduction == 1">{{fraisScolarite.tarif_reduit}} F</h3>
                                                                                                                    <!-- <a href="javascript:void(0)" class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a> -->
                                                                                                                </div>
                                                                                                            </div>
                                                                                                                                                                                                                            <!-- details -->
                                                                                                              
                                                                                                            </div> 
                                                                                                    </div>
                                                                                                    <!-- Transport -->
                                                                                                    <div class="row" v-if="newReinscription.transport">
                                                                                                        
                                                                                                        <div class="card card-collapsed" v-for="fTransport in fraisTransportFrequence">
                                                                                                            <div class="card-header" style="background-color:#FFFFFF; width:100%">

                                                                                                                <!-- <h3 class="card-title">Transport</h3> -->
                                                                                                                <h3 class="card-title" v-if="newReinscription.frequence==1">Frais de Transport Octobre</h3>
                                                                                                                <h3 class="card-title" v-if="newReinscription.frequence==2">Frais de  Transport Trimestre 1</h3>
                                                                                                                <h3 class="card-title" v-if="newReinscription.frequence==3">Frais de  Transport 2022-2023</h3>
                                                                                                                <div class="card-options">
                                                                                                                <h3 class="card-title" style="color:black" v-if="newReinscription.zone && newReinscription.zone == 1">{{fTransport.zone1}} F</h3>
                                                                                                                <h3 class="card-title" style="color:black" v-if="newReinscription.zone && newReinscription.zone == 2">{{fTransport.zone2}} F</h3>
                                                                                                                <h3 class="card-title" style="color:black" v-if="newReinscription.zone && newReinscription.zone == 3">{{fTransport.zone3}} F</h3>

                                                                                                                    <!-- <a href="javascript:void(0)" class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a> -->
                                                                                                                </div>
                                                                                                            </div>
                                                                                                                                                                                                                         <!-- details -->
                                                                                                                
                                                                                                            </div> 
                                                                                                    </div>
                                                                                                    
                                                                                                    <!-- Fin transport -->

                                                                                                    <!-- Cantine -->
                                                                                                    <div class="row" v-if="newReinscription.cantine">
                                                                                                        
                                                                                                        <div class="card card-collapsed" v-for="fCantine in fraisCantineFrequence">
                                                                                                            <div class="card-header" style="background-color:#FFFFFF; width:100%">

                                                                                                                <h3 class="card-title" v-if="newReinscription.frequence==1">Frais Cantine Octobre</h3>
                                                                                                                <h3 class="card-title" v-if="newReinscription.frequence==2">Frais Cantine Trimestre 1</h3>
                                                                                                                <h3 class="card-title" v-if="newReinscription.frequence==3">Frais Cantine 2022-2023</h3>

                                                                                                                <div class="card-options">
                                                                                                                <h3 class="card-title" style="color:black">{{fCantine.tarif}} F</h3>

                                                                                                                    <!-- <a href="javascript:void(0)" class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a> -->
                                                                                                                </div>
                                                                                                            </div>
                                                                                                                                                                                                                     <!-- details -->
                                                                                                               
                                                                                                            </div> 
                                                                                                    </div>
                                                                                                    <!-- Fin cantine -->
                                                                                                    <!-- Frais de service -->
                                                                             
                                                                                                    <!--  -->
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
                                                                            <select style="background-color:#FDFAF6" name="paiement_integrale" id="" class="form-control" v-model="newReinscription.reglement_integrale" required>
                                                                                <option value="1">OUI</option>
                                                                                <option value="0">NON</option>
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
                                                                        <div class="row">
                                                                            <div class="col-sm-3 col-md-3" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Inscription</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalInscription" class="form-control" name="fraisInscriptionVerse" disabled>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3 col-md-3" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Scolarite</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalScolarite" class="form-control" name="fraisScolariteVerse" disabled>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3 col-md-3" v-if="newReinscription.cantine">
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Cantine</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalCantine" class="form-control" name="fraisCantineVerse" disabled>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3 col-md-3" v-if="!newReinscription.cantine">
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Cantine</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalCantine" class="form-control" name="fraisCantineVerse" disabled>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3 col-md-3" v-if="newReinscription.transport">
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Transport</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalTransport" class="form-control" name="fraisTransportVerse" disabled>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3 col-md-3" v-if="!newReinscription.transport">
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Transport</label>
                                                                                    <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalTransport" class="form-control" name="fraisTransportVerse" disabled>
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
                                                                                        <input type="text" style="background-color:#FEFBE7; font-size:17px; color:green; font-weight:bold" v-model="totalVerse" class="form-control" name="totalPaye" disabled>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-4 col-md-4" >
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Reste a payer</label>
                                                                                        <input type="text" style="background-color:#FFEEEE; font-size:17px; color:red; font-weight:bold" v-model="resteApayer" class="form-control" name="reliquat" disabled>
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
                                                                        <!-- Cantine OUI Transport OUI  -->
                                                                        <div class="row" v-if="newReinscription.cantine==1 && newReinscription.transport==1">
                                                                            <div class="col-sm-4 col-md-4" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Droit d'inscription</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" class="form-control" v-model="montant_droit_inscription_verse" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4 col-md-4" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Tenue</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="montant_tenue_verse" class="form-control" name="" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4 col-md-4" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Infirmerie</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="montant_infirmerie_verse" class="form-control" name="montant_tenue_verse" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4 col-md-4" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Scolarite</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="montant_scolarite_verse" class="form-control" name="montant_scolarite_verse" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4 col-md-4">
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Cantine</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="m_cantine_verse" class="form-control" name="montant_cantine_verse" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4 col-md-4">
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Transport</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="m_transport_verse" class="form-control" name="montant_transport_verse" required>
                                                                                </div>
                                                                            </div>
                                                                           
                                                                        </div>
                                                                        <!-- Cantine OUI Transport NON  -->
                                                                        <div class="row" v-if="newReinscription.cantine==1 && newReinscription.transport==0">
                                                                            <div class="col-sm-4 col-md-4" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Droit d'inscription</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" class="form-control" v-model="montant_droit_inscription_verse" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4 col-md-4" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Tenue</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="montant_tenue_verse" class="form-control" name="" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4 col-md-4" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Infirmerie</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="montant_infirmerie_verse" class="form-control" name="montant_tenue_verse" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-6 col-md-6" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Scolarite</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="montant_scolarite_verse" class="form-control" name="montant_scolarite_verse" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-6 col-md-6">
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Cantine</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="m_cantine_verse" class="form-control" name="montant_cantine_verse" required>
                                                                                </div>
                                                                            </div>
                                                                          
                                                                        </div>
                                                                         <!-- Cantine NON Transport OUI  -->
                                                                         <div class="row" v-if="newReinscription.cantine==0 && newReinscription.transport==1">
                                                                         <div class="col-sm-4 col-md-4" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Droit d'inscription</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" class="form-control" v-model="montant_droit_inscription_verse" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4 col-md-4" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Tenue</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="montant_tenue_verse" class="form-control" name="" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4 col-md-4" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Infirmerie</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="montant_infirmerie_verse" class="form-control" name="montant_tenue_verse" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-6 col-md-6" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Scolarite</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="montant_scolarite_verse" class="form-control" name="montant_scolarite_verse" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-6 col-md-6">
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Transport</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="m_transport_verse" class="form-control" name="montant_transport_verse" required>
                                                                                </div>
                                                                            </div>
                                                                        
                                                                        </div>
                                                                        <!-- Cantine NON Transport NON  -->
                                                                        <div class="row" v-if="newReinscription.cantine==0 && newReinscription.transport==0">
                                                                        <div class="col-sm-4 col-md-4" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Droit d'inscription</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" class="form-control" v-model="montant_droit_inscription_verse" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4 col-md-4" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Tenue</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="montant_tenue_verse" class="form-control" name="" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4 col-md-4" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Infirmerie</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="montant_infirmerie_verse" class="form-control" name="montant_tenue_verse" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-12 col-md-12" >
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Frais de scolarite</label>
                                                                                    <input type="number" min="0" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="montant_scolarite_verse" class="form-control" name="montant_scolarite_verse" required>
                                                                                </div>
                                                                            </div>
                                                                            
                                                                        </div>

                                                                        <div class="row">
                                                                            <div class="col-sm-4 col-md-4" >
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Total a payer</label>
                                                                                        <input type="text" min="0" style="background-color:#F6FBF4; font-size:17px; color:blue; font-weight:bold" class="form-control" v-model="totalApayer" disabled>
                                                                                    </div>
                                                                                </div>
                                                                                <!-- Total verser en attente de calcul -->
                                                                                <div class="col-sm-4 col-md-4" v-if="!montant_total_verse">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Total versé</label>
                                                                                        <input type="text" min="0" style="background-color:#FEFBE7; font-size:17px; color:green; font-weight:bold" value="0" class="form-control" name="totalPaye" disabled>
                                                                                    </div>
                                                                                </div>
                                                                                <!-- Total verse calculé -->
                                                                                <div class="col-sm-4 col-md-4" v-if="montant_total_verse && montant_total_verse!=0">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Total versé</label>
                                                                                        <input type="text" min="0" style="background-color:#FEFBE7; font-size:17px; color:green; font-weight:bold" v-model="montant_total_verse" class="form-control" name="totalApayer" disabled>
                                                                                    </div>
                                                                                </div>
                                                                                <!-- Reste a payer en attente de calcul -->
                                                                                <div class="col-sm-4 col-md-4" v-if="!montant_total_verse">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Reste a payer</label>
                                                                                        <input type="text" min="0" style="background-color:#FFEEEE; font-size:17px; color:red; font-weight:bold" v-model="totalApayer" class="form-control" name="montant_total_verse" disabled>
                                                                                    </div>
                                                                                </div>
                                                                                <!-- Reste a payer calculé -->
                                                                                <div class="col-sm-4 col-md-4" v-if="montant_total_verse && montant_total_verse!=0">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Reste a payer</label>
                                                                                        <input type="text" min="0" style="background-color:#FFEEEE; font-size:17px; color:red; font-weight:bold" v-model="reste_a_payer" class="form-control" name="reste_a_payer" disabled>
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
                                                                        <input type="hidden" name="fraisInscriptionApayer" :value="fraisInscriptionClasse[0].total">
                                                                        <input type="hidden" name="fraisScolariteApayer" :value="totalScolarite">
                                                                        <input type="hidden" name="fraisCantineApayer" :value="totalCantine">
                                                                        <input type="hidden" name="fraisTransportApayer" :value="totalTransport">
                                                                        <input type="hidden" name="totalApayer" :value="totalApayer">
                                                                        <input type="hidden" name="fraisService" :value="fraisServiceTotal">

                                                                        <!-- Paiements integrales -->
                                                                        <input type="hidden" name="p_i_inscription" :value="totalInscription">
                                                                        <input type="hidden" name="p_i_scolarite" :value="totalScolarite">
                                                                        <input type="hidden" name="p_i_cantine" :value="totalCantine">
                                                                        <input type="hidden" name="p_i_transport" :value="totalTransport">
                                                                        <input type="hidden" name="p_i_frais_service" :value="fraisServiceTotal">

                                                                        <!-- Paiements partiels -->
                                                                        <input type="hidden" name="p_p_inscription" :value="montant_inscription_verse">
                                                                        <input type="hidden" name="p_p_droit_inscription" :value="montant_droit_inscription_verse">
                                                                        <input type="hidden" name="p_p_tenue" :value="montant_tenue_verse">
                                                                        <input type="hidden" name="p_p_infirmerie" :value="montant_infirmerie_verse">
                                                                        <input type="hidden" name="p_p_scolarite" :value="montant_scolarite_verse">
                                                                        <input type="hidden" name="p_p_cantine" :value="m_cantine_verse">
                                                                        <input type="hidden" name="p_p_transport" :value="m_transport_verse">
                                                                        <input type="hidden" name="p_p_frais_service" :value="montant_frais_service_verse">


                                                                        <!-- Montants payes -->
                                                                        <input type="hidden" name="fraisInscriptionVerse" :value="fInscriptionVerse">
                                                                        <input type="hidden" name="fraisScolariteVerse" :value="fScolariteVerse">
                                                                        <input type="hidden" name="fraisCantineVerse" :value="fCantineVerse">
                                                                        <input type="hidden" name="fraisTransportVerse" :value="fTransportVerse">
                                                                        <input type="hidden" name="totalVerse" :value="totalVerse">
                                                                        <input type="hidden" name="fraisServiceVerse" :value="montant_frais_service_verse">

                                                                        <!-- <input type="hidden" name="resteApayer" :value="resteApayer"> -->

                                                                        <!-- Paiements partiel -->
                                                                        <input type="hidden" name="montant_total_verse" :value="montant_total_verse">
                                                                        <input type="hidden" name="reste_a_payer" :value="reste_a_payer">

                                                                        
                                                                        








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

                       
  