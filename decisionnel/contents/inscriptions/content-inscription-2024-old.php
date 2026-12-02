
<div class="main-content app-content mt-0">
                <div class="side-app">

                    <!-- CONTAINER -->
                    <div class="main-container container-fluid">

                        <!-- PAGE-HEADER -->
                        <div class="page-header">
                            <h1 class="page-title">Inscription</h1>
                            <div>
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">Inscriptions</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Inscription</li>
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
                                        <h3 class="card-title">Interface de gestion des inscriptions</h3>
                                    </div>
                                    <div class="card-body" style="background-color:#F5F5F5">
                                        <form action="notifications/inscriptionController_2024.php" method="POST">
                                           <div class="container-fluid">
                                            <div class="row">
                                                <div class="col-sm-12" >
                                                </br>
                                                    <!-- Infos eleves -->
                                                    <div class="row">
                                                    </br>
                                                        <div class="col-md-12 col-xl-12">
                                                            <div class="card card m-b-20" style="background-color: #FBFBFB">
                                                                <div class="card-header"  style="background-color: #FFFFFF">
                                                                    <h3 class="card-title">Informations personnelles</h3>
                                                                    <div class="card-options">
                                                                        <a href="javascript:void(0)" class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                                                                    </div>
                                                                </div>
                                                                <div class="card-body">
                                                                    <div class="row">
                                                                        <div style="width: 100%; height: 20px; border-bottom: 1px solid; color:#DFDFDE; text-align: center">
                                                                            <span style="font-size: 25px; background-color: #FBFBFB; color: red; padding: 0 10px; font-weight:bold">
                                                                                Eleve
                                                                            </span>
                                                                        </div>
                                                                        </br></br>
                                                                    </div>
                                                                    <!-- Row Eleve -->
                                                                    <div class="row" >
                                                                   
                                                                    <div class="col-sm-3 col-md-3">
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:balck; font-size:18px; font-weight:bold">Prenom<span class="text-red">*</span></label>
                                                                            <input type="text" style="color:black; background-color:#F1F6F5; font-size:16px; font-weight:bold" class="form-control" name="prenomEleve" v-model="newInscription.prenomEleve" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-3 col-md-3">
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:black; font-size:18px; font-weight:bold">NOM<span class="text-red">*</span></label>
                                                                            <input type="text" style="color:black; font-size:16px; background-color:#F1F6F5; font-weight:bold" class="form-control" name="nomEleve" v-model="newInscription.nomEleve" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-3 col-md-3">
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:black; font-size:18px; font-weight:bold">Genre<span class="text-red">*</span></label>
                                                                            <select style="color:black; font-size:16px; background-color:#F1F6F5; font-weight:bold" class="form-control" name="sexe" v-model="newInscription.sexe" required>
                                                                                <option value="g">Garçon</option>
                                                                                <option value="f">Fille</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-3 col-md-3" >
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:black; font-size:18px; font-weight:bold">Date de naissance <span class="text-red">*</span></label>
                                                                            <input type="date" style="color:black; font-size:16px; background-color:#F1F6F5; font-weight:bold" class="form-control" name="ddn" v-model="newInscription.ddn" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-4 col-md-4" >
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:black; font-size:18px; font-weight:bold">Lieu de naissance <span class="text-red">*</span></label>
                                                                            <input type="text" style="color:black; font-size:16px; background-color:#F1F6F5; font-weight:bold" class="form-control" name="lieuN" v-model="newInscription.lieuN" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-4 col-md-4" >
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:black; font-size:18px; font-weight:bold">Localité (Adresse à jour)<span class="text-red">*</span></label>
                                                                            <select style="color:black; font-size:16px; background-color:#F1F6F5; font-weight:bold" name="localite" id="" class="form-control" v-model="newInscription.localite" required>
                                                                                <!-- <option >Selectionner la nouvelle classe</option> -->
                                                                                <option v-for="localite in localites" :value="localite.code_localite">{{localite.nom_localite}}</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>   
                                                                     <div class="col-sm-4 col-md-4" >
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:black; font-size:18px; font-weight:bold">Photo d'identite</label>
                                                                            <input class="form-control" style="color:black; font-size:16px; background-color:#F1F6F5; font-weight:bold" type="file" name="file"/>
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
                                                                            <span style="font-size: 25px; background-color: #FBFBFB; color: red; padding: 0 10px; font-weight:bold">
                                                                                Parent
                                                                            </span>
                                                                        </div>
                                                                        </br>
                                                                        </br>

                                                                    </div>
                                                                    <div class="row" >
                                                                        <div class="col-sm-3 col-md-3" >
                                                                            <div class="form-group">
                                                                                <label class="form-label" style="color:black; font-size:18px; font-weight:bold">Prenom <span class="text-red">*</span></label>
                                                                                <input type="text" style="color:black; font-size:16px; background-color:#F1F6F5; font-weight:bold" class="form-control" name="prenomParent" v-model="newInscription.prenomParent" required>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-3 col-md-3">
                                                                            <div class="form-group">
                                                                                <label class="form-label" style="color:black; font-size:18px; font-weight:bold">Nom <span class="text-red">*</span></label>
                                                                                <input type="text" style="color:black; font-size:16px; background-color:#F1F6F5; font-weight:bold" class="form-control" name="nomParent" v-model="newInscription.nomParent" required>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-3 col-md-3">
                                                                            <div class="form-group">
                                                                                <label class="form-label" style="color:black; font-size:18px; font-weight:bold">Telephone <span class="text-red">*</span></label>
                                                                                <input type="text" style="color:black; font-size:16px; background-color:#F1F6F5; font-weight:bold" class="form-control" name="telephone" v-model="newInscription.telephone" required>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-3 col-md-3" >
                                                                            <div class="form-group">
                                                                                <label class="form-label" style="color:black; font-size:18px; font-weight:bold">Email</label>
                                                                                <input type="email" style="color:black; font-size:16px; background-color:#F1F6F5; font-weight:bold" class="form-control" name="email" v-model="newInscription.email" >
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                
                                                                </div>
                                                            </div>      
                                                        </div>              

                                                    </div>
                                
                                                </div>
                                            </div>
                                           <!-- Paiements... v-if="newInscription.matricule"-->
                                           <div class="row" v-if="newInscription.prenomEleve && newInscription.nomEleve && newInscription.sexe && newInscription.ddn && newInscription.lieuN && newInscription.localite && newInscription.prenomParent && newInscription.nomParent && newInscription.telephone">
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
                                                                <div class="col-4">
                                                                    <div class="form-group">
                                                                        <label class="form-label" style="color:black; font-size:14px; font-weight:bold">Niveau</label>
                                                                        <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold" name="nNiveau" id="" class="form-control" v-model="newInscription.nNiveau" required>
                                                                            <!-- <option >Selectionner la nouvelle classe</option> -->
                                                                            <option v-for="niveau in niveaux" :value="niveau.idNiveau">{{niveau.nomNiveau}}</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-4">
                                                                    <!-- <div class="col-sm-12 col-md-12"> -->
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:black; font-size:14px; font-weight:bold">Classe</label>
                                                                                <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold" style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold" name="codeClasse" id="" class="form-control" v-model="newInscription.code_classe" required>
                                                                                <!-- <option >Selectionner la nouvelle classe</option> -->
                                                                                    <option v-for="ref_classe in selectedNewClasse" :value="ref_classe.code_classe">{{ref_classe.classe}}</option>
                                                                                </select>
                                                                        </div>
                                                                    <!-- </div> -->
                                                                </div>
                                                                <div class="col-4">
                                                                    <div class="form-group">
                                                                        <label class="form-label"  style="color:black; font-size:14px; font-weight:bold">Preciser la classe</label>
                                                                        <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold" name="idNouvelleClasse" id="" class="form-control" v-model="newInscription.id_nouvelle_classe" required>
                                                                            <!-- <option >Selectionner la nouvelle classe</option> -->
                                                                            <option v-for="classe in selectedClasseByRef" :value="classe.idClasse">{{classe.nom_classe}}</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <!-- Sans choix de cours -->
                                                                <div class="row" v-if="newInscription.code_classe && newInscription.id_nouvelle_classe">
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
                                                                                    <label class="form-label" style="color:black; font-size:14px; font-weight:bold">EPS</label>
                                                                                        <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold" name="eps" id="" class="form-control" v-model="newInscription.eps">
                                                                                            <option value="1" selected>Apte</option>
                                                                                            <option value="0">Inapte</option>
                                                                                        </select>
                                                                                </div>
                                                                            </div>
                                                            
                                                                            <div class="col-sm-6 col-md-6">
                                                                                <div class="form-group">
                                                                                    <label class="form-label" style="color:black; font-size:14px; font-weight:bold">Coran</label>
                                                                                        <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold" name="coran" id="" class="form-control" v-model="newInscription.coran">
                                                                                            <option value="1" selected>Apte</option>
                                                                                            <option value="0">Exempté</option>
                                                                                        </select>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        </div>
                                                                
                                                                </div>
                                                                <!-- Fin avec choix -->
                                                            </div>
                                                                <div class="row" v-if="newInscription.code_classe && newInscription.id_nouvelle_classe">
                                                                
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
                                                                            <div class="row" v-if="newInscription.transport != 1">
                                                                            </br>
                                                                            <div class="col-sm-6 col-md-6">
                                                                                <div class="form-group">
                                                                                    <label class="form-label" style="color:black; font-size:14px; font-weight:bold">Cantine</label>
                                                                                        <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold" name="cantine" id="" class="form-control" v-model="newInscription.cantine" >
                                                                                            <option :value="1">OUI</option>
                                                                                            <option :value="0">NON</option>
                                                                                        </select>
                                                                                    </div>
                                                                            </div>
                                                            
                                                                            <div class="col-sm-6 col-md-6">
                                                                                <div class="form-group">
                                                                                    <label class="form-label" style="color:black; font-size:14px; font-weight:bold">Transport</label>
                                                                                        <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold" name="transport" id="" class="form-control" v-model="newInscription.transport">
                                                                                            <option :value="1">OUI</option>
                                                                                            <option :value="0">NON</option>
                                                                                        </select>
                                                                                </div>
                                                                            </div>
                                                        
                                                                        </div>
                                                                        <!-- Transport 1  -->
                                                                        <div class="row" v-if="newInscription.transport == 1">
                                                                            </br>
                                                                            <div class="col-sm-4 col-md-4">
                                                                                <div class="form-group">
                                                                                    <label class="form-label" style="color:black; font-size:14px; font-weight:bold">Cantine</label>
                                                                                        <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold" name="cantine" id="" class="form-control" v-model="newInscription.cantine">
                                                                                            <option :value="1">OUI</option>
                                                                                            <option :value="0">NON</option>
                                                                                        </select>
                                                                                    </div>
                                                                            </div>
                                                            
                                                                            <div class="col-sm-4 col-md-4">
                                                                                <div class="form-group">
                                                                                    <label class="form-label" style="color:black; font-size:14px; font-weight:bold">Transport</label>
                                                                                        <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold" name="transport" id="" class="form-control" v-model="newInscription.transport">
                                                                                            <option :value="1">OUI</option>
                                                                                            <option :value="0">NON</option>
                                                                                        </select>
                                                                                </div>
                                                                            </div>
                                                        
                                                                            <div class="col-sm-4 col-md-4">
                                                                                <div class="form-group">
                                                                                    <label class="form-label" style="color:black; font-size:14px; font-weight:bold">Zone</label>
                                                                                        <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold" name="zone" id="" class="form-control" v-model="newInscription.zone">
                                                                                            <option :value="1">Zone 1 </option>
                                                                                            <option :value="2">Zone 2</option>
                                                                                            <option :value="3">Zone 3</option>
                                                                                        </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-12 col-md-12" v-if="newInscription.transport == 1 && newInscription.zone">
                                                                                <div class="form-group">
                                                                                    <label class="form-label" style="color:black; font-size:14px; font-weight:bold">Bus</label>
                                                                                    <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold" name="bus" id="" class="form-control" v-model="newInscription.bus">
                                                                                        <option v-for="b in bus" :value="b.code_bus">{{b.nom_bus}} ( {{b.axe}} )</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                            <!-- Transport 1 & zone -->
                                                                            <!-- <div class="row" v-if="newInscription.transport == 1 && newInscription.zone">
                                                                            </br>
                                                                            <div class="col-sm-6 col-md-6">
                                                                                <div class="form-group">
                                                                                    <label class="form-label" style="color:black; font-size:14px; font-weight:bold">Localité</label>
                                                                                        <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold" name="localite" id="" class="form-control" v-model="newInscription.localite">
                                                                                            <option :value="1">OUI</option>
                                                                                            <option :value="0">NON</option>
                                                                                        </select>
                                                                                    </div>
                                                                            </div>
                                                            
                                                                            <div class="col-sm-6 col-md-6">
                                                                                <div class="form-group">
                                                                                    <label class="form-label" style="color:black; font-size:14px; font-weight:bold">Selectionner un bus</label>
                                                                                        <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold" name="bus" id="" class="form-control" v-model="newInscription.bus">
                                                                                            <option :value="1">OUI</option>
                                                                                            <option :value="0">NON</option>
                                                                                        </select>
                                                                                </div>
                                                                            </div>
                                                                        </div> -->
                                                                        
                                                                    </div>
                                                                
                                                                    </br>
                                                                </div>
                                                                <div class="row" v-if="newInscription.code_classe && newInscription.id_nouvelle_classe">
                                                            
                                                            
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
                                                                        <label class="form-label" style="color:black; font-size:14px; font-weight:bold;text-align:center">Reduction</label>
                                                                            <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold" name="reduction" id="" class="form-control" v-model="newInscription.reduction" required>
                                                                                <option :value="0">NON</option>
                                                                                <option :value="1">OUI</option>
                                                                            </select>
                                                                        </div>
                                                                </div>
                                                                <div class="col-xl-6">
                                                                        <div class="form-group">
                                                                            <label class="form-label" style="color:black; font-size:14px; font-weight:bold;text-align:center">Frequence des paiements</label>
                                                                            <select style="background-color:#FFFFFF; color:black; font-size:14px; font-weight:bold" name="frequencePaiements" id="" class="form-control" v-model="newInscription.frequence" required>
                                                                                <!-- <option >Selectionner la frequence</option> -->
                                                                                <option v-for="frequence in frequencePaiements" :value="frequence.code_frequence">{{frequence.frequence}}</option>
                                                                            </select>
                                                                        </div>
                                                                </div>
                                                                
                                                                </div>
                                                                
                                                                <div class="col-lg-12 col-xl-2 col-sm-12 col-md-12 text-center"></div>

                                                                <div class="col-lg-12 col-xl-8 col-sm-12 col-md-12 text-center" v-if="newInscription.frequence">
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

                                                                                                            <h3 class="card-title" v-if="newInscription.frequence==1">Frais de scolarite Octobre</h3>
                                                                                                            <h3 class="card-title" v-if="newInscription.frequence==2">Frais de scolarite Trimestre 1</h3>
                                                                                                            <h3 class="card-title" v-if="newInscription.frequence==3">Frais de scolarite 2022-2023</h3>
                                                                                                            <div class="card-options">
                                                                                                            <h3 class="card-title" style="color:black" v-if="newInscription.reduction == 0">{{fraisScolarite.tarif}} F</h3>
                                                                                                            <h3 class="card-title" style="color:black" v-if="newInscription.reduction == 1">{{fraisScolarite.tarif_reduit}} F</h3>
                                                                                                                <!-- <a href="javascript:void(0)" class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a> -->
                                                                                                            </div>
                                                                                                        </div>
                                                                                                                                                                                                                        <!-- details -->
                                                                                                            
                                                                                                        </div> 
                                                                                                </div>
                                                                                                <!-- Transport -->
                                                                                                <div class="row" v-if="newInscription.transport">
                                                                                                    
                                                                                                    <div class="card card-collapsed" v-for="fTransport in fraisTransportFrequence">
                                                                                                        <div class="card-header" style="background-color:#FFFFFF; width:100%">

                                                                                                            <!-- <h3 class="card-title">Transport</h3> -->
                                                                                                            <h3 class="card-title" v-if="newInscription.frequence==1">Frais de Transport Octobre</h3>
                                                                                                            <h3 class="card-title" v-if="newInscription.frequence==2">Frais de  Transport Trimestre 1</h3>
                                                                                                            <h3 class="card-title" v-if="newInscription.frequence==3">Frais de  Transport 2022-2023</h3>
                                                                                                            <div class="card-options">
                                                                                                            <h3 class="card-title" style="color:black" v-if="newInscription.zone && newInscription.zone == 1">{{fTransport.zone1}} F</h3>
                                                                                                            <h3 class="card-title" style="color:black" v-if="newInscription.zone && newInscription.zone == 2">{{fTransport.zone2}} F</h3>
                                                                                                            <h3 class="card-title" style="color:black" v-if="newInscription.zone && newInscription.zone == 3">{{fTransport.zone3}} F</h3>

                                                                                                                <!-- <a href="javascript:void(0)" class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a> -->
                                                                                                            </div>
                                                                                                        </div>
                                                                                                                                                                                                                        <!-- details -->
                                                                                                            
                                                                                                        </div> 
                                                                                                </div>
                                                                                                
                                                                                                <!-- Fin transport -->

                                                                                                <!-- Cantine -->
                                                                                                <div class="row" v-if="newInscription.cantine">
                                                                                                    
                                                                                                    <div class="card card-collapsed" v-for="fCantine in fraisCantineFrequence">
                                                                                                        <div class="card-header" style="background-color:#FFFFFF; width:100%">

                                                                                                            <h3 class="card-title" v-if="newInscription.frequence==1">Frais Cantine Octobre</h3>
                                                                                                            <h3 class="card-title" v-if="newInscription.frequence==2">Frais Cantine Trimestre 1</h3>
                                                                                                            <h3 class="card-title" v-if="newInscription.frequence==3">Frais Cantine 2022-2023</h3>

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
                                                                     <select style="background-color:#FDFAF6" name="paiement_integrale" id="" class="form-control" v-model="newInscription.reglement_integrale" required>
                                                                         <option value="1">OUI</option>
                                                                         <option value="0">NON</option>
                                                                     </select>
                                                                 </div>
                                                                 </br> </br>
                                                              <!-- Reglement integralement -->
                                                             <div class="row" v-if="newInscription.reglement_integrale==1">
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
                                                                     <div class="col-sm-3 col-md-3" v-if="newInscription.cantine">
                                                                         <div class="form-group">
                                                                             <label class="form-label">Cantine</label>
                                                                             <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalCantine" class="form-control" name="fraisCantineVerse" disabled>
                                                                         </div>
                                                                     </div>
                                                                     <div class="col-sm-3 col-md-3" v-if="!newInscription.cantine">
                                                                         <div class="form-group">
                                                                             <label class="form-label">Cantine</label>
                                                                             <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalCantine" class="form-control" name="fraisCantineVerse" disabled>
                                                                         </div>
                                                                     </div>
                                                                     <div class="col-sm-3 col-md-3" v-if="newInscription.transport">
                                                                         <div class="form-group">
                                                                             <label class="form-label">Transport</label>
                                                                             <input type="number" style="background-color:#F9F2ED ; font-size:17px; color:black; font-weight:bold" v-model="totalTransport" class="form-control" name="fraisTransportVerse" disabled>
                                                                         </div>
                                                                     </div>
                                                                     <div class="col-sm-3 col-md-3" v-if="!newInscription.transport">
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
                                                                                 <input type="text" style="background-color:#F6FBF4; font-size:17px; color:black; font-weight:bold" class="form-control" v-model="totalApayer" disabled>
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
                                                                 <div class="row" v-if="newInscription.reglement_integrale==0">
                                                                 <div style="width: 100%; height: 20px; border-bottom: 1px solid; color:#DFDFDE; text-align: center">
                                                                     <span style="font-size: 20px; background-color: #FBFBFB; color: #283F8B; padding: 0 10px;">
                                                                         Montants versés
                                                                     </span>
                                                                 </div>
                                                                 </br> </br>
                                                                 <!-- Cantine OUI Transport OUI  -->
                                                                 <div class="row" v-if="newInscription.cantine==1 && newInscription.transport==1">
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
                                                                 <div class="row" v-if="newInscription.cantine==1 && newInscription.transport==0">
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
                                                                  <div class="row" v-if="newInscription.cantine==0 && newInscription.transport==1">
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
                                                                 <div class="row" v-if="newInscription.cantine==0 && newInscription.transport==0">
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
                                                                                 <input type="text" min="0" style="background-color:#F6FBF4; font-size:17px; color:black; font-weight:bold" class="form-control" v-model="totalApayer" disabled>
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
                                                                 <input type="hidden" name="matricule" :value="newInscription.matricule">
                                                                 <input type="hidden" name="prenomEleve" :value="newInscription.prenomEleve">
                                                                 <input type="hidden" name="nomEleve" :value="newInscription.nomEleve">
                                                                 <input type="hidden" name="dateN" :value="newInscription.ddn">
                                                                 <input type="hidden" name="lieuN" :value="newInscription.lieuN">
                                                                 <input type="hidden" name="sexe" :value="newInscription.sexe">
                                                                 <!-- Classe -->
                                                                 <input type="hidden" name="code_classe" :value="newInscription.code_classe">                                                                    
                                                                 <input type="hidden" name="id_nouvelle_classe" :value="newInscription.id_nouvelle_classe">



                                                                 
                                                                 <!-- Parent -->
                                                                 <input type="hidden" name="prenomParent" :value="newInscription.prenomParent">
                                                                 <input type="hidden" name="nomParent" :value="newInscription.nomParent">
                                                                 <input type="hidden" name="telephone" :value="newInscription.telephone">
                                                                 <input type="hidden" name="email" :value="newInscription.email">
                                                                 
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
                                                             <button type="submit" name="validerInscription" class="btn btn-success-light"><strong style="color: black; font-size:18px">Valider l'inscription</strong> </button>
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

                
