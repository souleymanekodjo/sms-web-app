<?php
include('app.config.php');
?>

<!-- ============================================================== -->
<!-- Start Page Content here -->
<!-- ============================================================== -->

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Bulletins</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
        <meta content="Coderthemes" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">

        <!-- Bootstrap Css -->
        <link href="assets/css/bootstrap.min.css" id="bootstrap-stylesheet" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="assets/css/app.min.css" id="app-stylesheet" rel="stylesheet" type="text/css" />
        
    <!-- third party css -->
    <link href="assets/libs/datatables/dataTables.bootstrap4.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables/responsive.bootstrap4.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables/buttons.bootstrap4.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables/select.bootstrap4.css" rel="stylesheet" type="text/css" />

        <style type="text/css">
#overlay {
    position: fixed;
    top: 0  ;
    bottom: 0;
    left: 0;
    right: 0;
    background: #0008;
    /* opacity: 0.5; */
}
</style>
    </head>

    <body>
    
        <!-- Begin page -->
        <div id="wrapper">

            <?php 
            include('bdConnect.php');
            $section='Notes';
            $page='Saisie';
            include('top_bar2.php'); ?>

           <?php include('left_bar.php'); ?>
           
           <div class="content-page">

                <div id="app">

                    <div class="container">
                        <div class="row mt-3">
                            <div class="col-lg-6">
                            <!-- <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><span><i class="mdi mdi-view-list" style="color:#208938"></i></span>&nbsp;&nbsp;&nbsp;<a href="#" style="color:grey; font-size:22px;">Notes</a></li>
                                    <li class="breadcrumb-item active" style="color:#208938; font-size:22px;">Saisie</li>
                                </ol> -->
                            </div>
                            <!-- <div class="col-lg-6">
                                <button class="btn btn-success float-right" @click="showAddModal=true">
                                    <i class="fas fa-edit"> </i> &nbsp;&nbsp;Noter une evaluation
                                </button>
                            </div> -->
                        </div>

                      
                        </br>
                        <div class="alert alert-danger" v-if="errorMsg">{{errorMsg}}</div>
                        <div class="alert alert-success" v-if="successMsg">{{successMsg}}</div>

                

                        <!--Affichage de la liste des notes-->

                        <!-- <div class="row">
                            <div class="col-lg-12">
                                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap">
                                    <thead style="background:#fdf0ce">
                                        <tr align="center" style="color:black">
                                            <th>Date</th>
                                            <th>Classe</th>
                                            <th>Cours</th>
                                            <th>Devoir</th>
                                            <th>Matricule</th>
                                            <th>Eleve</th>
                                            <th>Note</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>


                                    <tbody>

                                        <tr class="text-center" v-for="note in notes">
                                            <td>{{note.date_evaluation}}</td>
                                            <td>{{note.nomClasse}}</td>
                                            <td>{{note.nom_cours}}</td>
                                            <td>{{note.nom_evaluation}}</td>
                                            <td>{{note.matricule}}</td>
                                            <td>{{note.prenomEleve}} {{note.nomEleve}}</td>
                                            <td>{{note.note}}</td>
                                            <td align="center">
                                                <button class="btn btn-icon waves-effect waves-light btn-warning" @click="showUpdateModal=true; selectedNote(note)"> <i class="fa fa-edit"></i> </button>&nbsp;&nbsp;&nbsp;
                                                <button class="btn btn-icon waves-effect waves-light btn-danger" @click="showDeleteModal=true; selectedNote(note)"> <i class="fas fa-times"></i> </button>&nbsp;&nbsp;&nbsp;

                                            </td>
                                        </tr>


                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div></br></br> -->
                        <form action="api22.php" method="POST">
                            <div class="row">
                                <div class="container-fluid">
                                    <div class="col-lg-12">
                                        <div id="cadreCreationNote">
                                            <div class="container-fluid">

                                                <div class="row text-center">
                                                    <div class="col">
                                                        </br>
                                                        <div class="form-group">
                                                            <label for="SelectNiveau">Selectionner une classe</label>
                                                            <select name="id_classe" id="SelectNiveau" class="form-control" v-model="newNote.id_classe" required>
                                                                <option v-for="classe in classes" :value="classe.idClasse">{{classe.nomClasse}}</option>

                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        </br>
                                                        <div class="form-group">
                                                            <label for="SelectCours">Choisir un cours</label>
                                                            <select name="id_cours" id="SelectCours" class="form-control" v-model="newNote.id_cours" required>
                                                                <option v-for="c in coursByClasse" :value="c.id_cours">{{c.nom_cours}}</option>

                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        </br>
                                                        <div class="form-group">
                                                            <label for="SelectEval">Selectionner l'evaluation</label>
                                                            <select name="id_evaluation" id="SelectEval" class="form-control" v-model="newNote.id_evaluation" required>
                                                                <option v-for="eval in evaluationByCoursEtClasse" :value="eval.id_evaluation">{{eval.nom_evaluation}}</option>

                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </br>
                            <div class="row">
                                <div class="col-lg-12">
<!-- Success Message -->
<?php if (isset($_SESSION['message']) && $_SESSION['successMsg']) {?>
                                           
                                           <div class="alert alert-success">
                                           <?php 
                                               echo $_SESSION['message'];
                                               unset($_SESSION['message']);
                                           ?>
                                           </div>
                                       </br>
                                       <?php }?>

                                       <!-- Error Message -->
                                       <?php if (isset($_SESSION['message']) && $_SESSION['errorMsg']) {?>
                                      
                                      <div class="alert alert-danger">
                                      <?php 
                                          echo $_SESSION['message'];
                                          unset($_SESSION['message']);
                                      ?>
                                      </div>
                                  </br>
                                  <?php }?>
                                    <div class="card-box" style="background-color: #F2F4F4;">
                                        <div class="dropdown float-right">
                                            <a href="#" class="dropdown-toggle arrow-none card-drop" data-toggle="dropdown" aria-expanded="false">
                                                <i class="mdi mdi-dots-vertical"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <!-- item-->
                                                <a href="javascript:void(0);" class="dropdown-item">Action</a>
                                                <!-- item-->
                                                <a href="javascript:void(0);" class="dropdown-item">Another action</a>
                                                <!-- item-->
                                                <a href="javascript:void(0);" class="dropdown-item">Something else</a>
                                                <!-- item-->
                                                <a href="javascript:void(0);" class="dropdown-item">Separated link</a>
                                            </div>
                                        </div>


                                        <div class="table-responsive" style="background-color: #F2F4F4;">
                                            <table class="table table-striped mb-0">
                                                <thead>
                                                    <tr class="text-center">
                                                        <th>Matricule</th>
                                                        <th>Prenom</th>
                                                        <th>Nom</th>
                                                        <th>Note</th>
                                                    </tr>
                                                </thead>
                                                <tbody >
                                                    <tr class="text-center" v-for="eleve in elevesByClasse" v-if="newNote.id_cours && newNote.id_evaluation">
                                                        <td style="top:50%;" width="25%" >{{eleve.matricule}}</td>
                                                        <td width="35%">{{eleve.prenomEleve}}</td>
                                                        <td width="25%">{{eleve.nomEleve}}</td>
                                                        <td width="15%"><input type="number" maxlength="2" name="note[]" class="form-control form-control-lg" v-model="eleve.note" max="20" required></td>
                                                        <td><input type="hidden" name="matricule[]" class="form-control form-control-lg" placeholder="Note" v-model="eleve.matricule" required></td>

                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                    <div class="form-group">
                                        <button class="btn btn-success form-control" type="submit" name="notesEleves">Valider les notes</button>

                                    </div>
                                </div>
                            </div>
                        </form>
                        <!-- Add New Note Modal
                    <div id="overlay" v-if="showAddModal">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title"> <span>Noter une evaluation</span></h5>
                                    <button type="button" class="close" @click="showAddModal=false">
                                        <span arial-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body p-4">
                                    <form action="#" method="POST">
                                        <div class="form-group">
                                            <label for="SelectNiveau">Selectionner une classe :</label>
                                            <select name="idNiveau" id="SelectNiveau" class="form-control" v-model="newNote.id_classe" required>
                                                <option v-for="classe in classes" :value="classe.idClasse">{{classe.nomClasse}}</option>

                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="SelectCours">Choisir un cours :</label>
                                            <select name="id_cours" id="SelectCours" class="form-control" v-model="newNote.id_cours" required>
                                                <option v-for="c in coursByClasse" :value="c.id_cours">{{c.nom_cours}}</option>

                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="SelectEval">Selectionner l'evaluation :</label>
                                            <select name="id_evaluation" id="SelectEval" class="form-control" v-model="newNote.id_evaluation" required>
                                                <option v-for="eval in evaluationByCours" :value="eval.id_evaluation">{{eval.nom_evaluation}}</option>

                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <button class="btn btn-warning form-control" @click="showAddModal=false; getAllElevesClasse(); addNote()">Saisir les notes</button>

                                        </div>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div> -->

                        <!-- Update notes Modal -->
                        <div id="overlay" v-if="showUpdateModal">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"> Mise a jour d'une Note</h5>
                                        <button type="button" class="close" @click="showUpdateModal=false">
                                            <span arial-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <form action="#" method="POST">
                                            <div class="form-group">
                                                <select name="id_classe" class="form-control" v-model="currentNote.id_classe" required>
                                                    <option selected v-bind="currentNote.id_classe">{{currentNote.nom_classe}}</option>
                                                    <option v-for="classe in classes" :value="classe.idClasse">{{classe.nomClasse}}</option>

                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <select name="id_cours" class="form-control" v-model="currentNote.id_cours" required>
                                                    <option selected v-bind="currentNote.id_cours">{{currentNote.nom_cours}}</option>
                                                    <option v-for="c in cours" :value="c.id_cours">{{c.nom_cours}}</option>

                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <input type="name" name="nom_Note" class="form-control form-control-lg" v-model="currentNote.nom_Note" required>
                                            </div>
                                            <div class="form-group">
                                                <input type="date" name="date_Note" class="form-control form-control-lg" v-model="currentNote.date_Note" required>
                                            </div>
                                            <div class="form-group">
                                                <button class="btn btn-warning form-control" @click="updateNote(currentNote); showUpdateModal=false;">Mettre a jour l'Note !</button>
                                            </div>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <!-- Add New notes Modal -->
                        <div id="overlay" v-if="showDeleteModal">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"> Suppression de note </h5>
                                        <button type="button" class="close" @click="showDeleteModal=false">
                                            <span arial-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <h4 class="text-danger">Etes vous sûr de vouloir supprimé une Note ?</h4></br>

                                        <h5 v-bind="currentNote">Vous etes sur le point de supprimer l'Note <strong style="color:red">{{currentNote.nom_Note}}</strong> de la classe <strong style="color:green">{{currentNote.nomClasse}}</br></strong></h5>
                                        <hr>
                                        <div class="row text-center">
                                            <div class="col">
                                                <button class="btn btn-danger btn-lg text-right" @click="deleteNote(); showDeleteModal=false; ">Oui</button>
                                            </div>
                                            <div class="col">
                                                <button class="btn btn-lg text-left" style="background-color: orange;" @click="showDeleteModal=false">NON</button>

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

<?php include('lib.php'); ?>

<!--  Mon code VUE -->
<script>
    const vue = new Vue({
        data: {
            errorMsg: false,
            successMsg: false,
            showAddModal: false,
            showUpdateModal: false,
            showDeleteModal: false,
            urlRead: "api.php?action=readNote",
            urlReadClasses: "api.php?action=readClasse",
            urlReadCours: "api.php?action=readCours",
            urlReadEleves: "api.php?action=readEleves",
            urlReadEvaluation: "api.php?action=readEvaluation",
            urlCreate: "api.php?action=createNote",
            urlUpdate: "api.php?action=updateNote",
            urlDelete: "api.php?action=deleteNote",
            notes: [],
            eleves: [],
            evaluations: [],
            elevesClasse: [],
            classes: [],
            cours: [],
            newNote: {},
            currentNote: {}
        },
        mounted() {
            this.getAllEvaluations()
            this.getAllNotes();
            this.getAllClasses();
            this.getAllCours();
            this.getAllEleves();
            this.getAllElevesClasse();




        },
        computed: {
            coursByClasse() {
                return this.cours.filter(cour => cour.id_classe === this.newNote.id_classe);
            },
            elevesByClasse() {
                return this.eleves.filter(eleve => eleve.idClasse === this.newNote.id_classe);
            },
            evaluationByCoursEtClasse() {
                return this.evaluations.filter(evaluation => evaluation.id_cours === this.newNote.id_cours && evaluation.id_classe===this.newNote.id_classe);
            },

            notesByEvaluation() {
                return this.notes.filter(note => note.id_classe=== this.newNote.id_classe && note.id_cours === this.newNote.id_cours && note.id_evaluation === this.newNote.id_evaluation);
            }
        },
        methods: {
            getAllNotes() {
                axios.get(this.urlRead)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.notes = resultat.notes

                        }

                    })
            },
            getAllEleves() {
                axios.get(this.urlReadEleves)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.eleves = resultat.eleves

                        }

                    })
            },
            getAllElevesClasse() {
                for ($i = 0; $i <= max(eleves); $i++) {
                    if (eleves[$i].idClasse == newNote.id_classe) {
                        array_push(this.elevesClasse, eleves[$i]);
                    }
                }
                return this.elevesClasse;
            },
            getAllCours() {
                axios.get(this.urlReadCours)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.cours = resultat.cours

                        }

                    })
            },
            getAllEvaluations() {
                axios.get(this.urlReadEvaluation)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.evaluations = resultat.evaluations

                        }

                    })
            },

            addNotes() {

                axios({
                    method: 'post',
                    url: 'api22.php?action=createNote',
                    data: {
                        notesEleves: json_encode(this.elevesByClasse)
                    }
                });

                // var formData = this.toFormData(this.newNote);
                // var formData = this.toFormData(this.elevesByClasse);
                // for ($i = 0; $i < 30; $i++) {
                //     notesEleves[]=this.elevesByClasse[$i];
                // }
                // formData.append(this.newNote);
                // axios.post(this.urlCreate, formData)
                //     .then((resultat) => resultat.data)
                //     .then((resultat) => {
                //         this.newNote = {
                //             note: "",
                //             id_classe: "",
                //             id_cours: "",
                //             id_evaluation: "",
                //             matricule :""
                //         }
                //         if (resultat.error) {
                //             this.errorMsg = resultat.error;
                //         } else {
                //             this.hideMsg();
                //             this.successMsg = resultat.message;
                //             this.getAllNotes();
                //         }
                //     })


            },
            updateNote() {
                // On prepare le form pour insertion les champs dans le variable global POST
                var formData = this.toFormData(this.currentNote);

                //On lance la requete GET (Create)
                axios.post(this.urlUpdate, formData)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        this.currentNote = {};
                        if (resultat.error) {
                            this.errorMsg = resultat.error;
                        } else {
                            this.successMsg = resultat.message;
                            this.getAllNotes();
                        }
                    })


            },

            deleteNote() {
                // On prepare le form pour insertion les champs dans le variable global POST
                var formData = this.toFormData(this.currentNote);

                //On lance la requete GET (Create)
                axios.post(this.urlDelete, formData)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        this.currentNote = {};
                        if (resultat.error) {
                            this.errorMsg = resultat.message
                        } else {
                            this.successMsg = resultat.message;
                            this.getAllNotes();
                        }
                    })


            },
            getAllClasses() {
                axios.get(this.urlReadClasses)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.classes = resultat.classes

                        }

                    })
            },

            hideMsg() {
                this.errorMsg = false,
                    this.successMsg = false
            },

            toFormData(obj) {
                var fd = new FormData();
                for (var i in obj) {
                    fd.append(i, obj[i]);
                }

                return fd;
            },
            // Methode pour recuperer le notes selectionné 
            selectedNote(Note) {
                this.currentNote = Note;
            }


        }


    }).$mount('#app')
</script>
</body>

</html>







<!-- Footer Start -->
<?php include('footer.php'); ?>
<!-- end Footer -->

</div> <!-- content -->


<!-- ============================================================== -->
<!-- End Page content -->
<!-- ============================================================== -->


</div>
<!-- END wrapper -->



<!-- CDN de VueJS -->
<script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.js"></script>

<!-- Vendor js -->
<script src="assets/js/vendor.min.js"></script>


<!-- Init js-->
<script src="assets/js/pages/form-advanced.init.js"></script>

<!-- App js -->
<script src="assets/js/app.min.js"></script>

<!-- third party js -->
<script src="assets/libs/datatables/jquery.dataTables.min.js"></script>
<script src="assets/libs/datatables/dataTables.bootstrap4.js"></script>
<script src="assets/libs/datatables/dataTables.responsive.min.js"></script>
<script src="assets/libs/datatables/responsive.bootstrap4.min.js"></script>
<script src="assets/libs/datatables/dataTables.buttons.min.js"></script>
<script src="assets/libs/datatables/buttons.bootstrap4.min.js"></script>
<script src="assets/libs/datatables/buttons.html5.min.js"></script>
<script src="assets/libs/datatables/buttons.flash.min.js"></script>
<script src="assets/libs/datatables/buttons.print.min.js"></script>
<script src="assets/libs/datatables/dataTables.keyTable.min.js"></script>
<script src="assets/libs/datatables/dataTables.select.min.js"></script>
<script src="assets/libs/pdfmake/pdfmake.min.js"></script>
<script src="assets/libs/pdfmake/vfs_fonts.js"></script>
<!-- third party js ends -->

<!-- Datatables init -->
<script src="assets/js/pages/datatables.init.js"></script>



<script>
    const vue = new Vue({
        data: {
            varTest: "Hell",
            notes: []
        }

    }).$mount('#appNotes')
</script>
</body>

</html>