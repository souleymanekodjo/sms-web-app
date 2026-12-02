<!--  Script Referentiel Metiers  -->
<script>
    const vue = new Vue({
        data: {
            errorMsg: false,
            successMsg: false,
            showAddModal: false,
            showUpdateModal: false,
            showDeleteModal: false,
            urlGetParents: "API/api_copak.php?action=getParents",
            urlGetBus: "API/api_copak.php?action=getBus",
            urlGetElevesBus: "API/api_copak.php?action=getElevesBus",
            urlGetParentsBus: "API/api_copak.php?action=getParentsBus",
            urlGetNiveaux: "API/api_copak.php?action=getNiveaux",
            urlReadClasses: "API/api_copak.php?action=getAllClasses",
            urlGetRefClasses: "API/api_copak.php?action=getRefClasses", 
            urlGetEleves: "API/api_copak.php?action=getAllEleves2023",
            urlGetTypeDestinataire: "API/api_copak.php?action=getTypeDestinataire",
            urlGetCandidats: "API/api_cfj.php?action=getCandidats",
            urlGetCandidatsListes: "API/api_cfj.php?action=getCandidatsListes",
            urlGetListes: "API/api_cfj.php?action=getListes",
            urlGetChoixSms: "API/api_cfj.php?action=getChoixSms",
            urlPostSms: "sms/sms_alpha.php?action=postSms",
            candidats: [],
            eleves: [],
            bus: [],
            eleves_bus:[],
            niveaux: [],
            classes: [],
            candidatsListes: [],
            searchKey:{},
            listes:[],
            parents:[],
            ref_classes: [],
            type_destinataire:[],
            choixSms:[],
            // secteurs:[],
            newSms: {},
            // currentCorps: {}
        },
        computed: {
            rechercheCandidat() {
                    return this.candidats.filter(candidat => candidat.nom === this.searchKey.key);
            },
            selectedEleve() {
            return this.eleves.filter(eleve => eleve.matricule === this.newSms.matricule);
            },
            selectedParent() {
            return this.parents.filter(parent => parent.matriculeEleve === this.newSms.matricule);
            },
            parents_8() {
            return this.parents.filter(parent => parent.idClasse === this.newSms.id_classe_8);
            },
            classeByNiveau() {
                return this.classes.filter(classe => classe.idNiveau === this.newSms.niveau);
            },
            groupeClasseByNiveau() {
                return this.ref_classes.filter(classe => classe.niveau === this.newSms.niveau);
            },
            elevesByClasse() {
                return this.eleves.filter(eleve => eleve.idClasse === this.newSms.id_classe);
            },
            parentsByGroupeClasse() {
                return this.parents.filter(parent => parent.code_classe === this.newSms.code_classe);
            }

            
        },
        mounted() {
            this.getAllCandidats();
            this.getAllCandidatsListes();
            this.getAllListes();
            this.getParents();
            this.getRefClasses();
            this.getAllEleves();
            this.getAllNiveau();
            this.getAllClasses();
            this.getTypeDestinataire();
            this.getAllChoixSms();
            this.getAllElevesBus();
            this.getAllBus();


            // this.getAllSecteurs();

        },
        methods: {
            getAllCandidats() {
                axios.get(this.urlGetCandidats)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.candidats = resultat.candidats;

                        }

                    })
            },
            getParents() {
                axios.get(this.urlGetParents)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } 
                        else {
                            this.parents = resultat.parents;
                        }

                    })
            },
            getAllNiveau() {
                axios.get(this.urlGetNiveaux)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.niveaux = resultat.niveaux

                        }

                    })
            },
            getAllEleves() {
                axios.get(this.urlGetEleves)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.eleves = resultat.eleves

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
            getRefClasses() {
                axios.get(this.urlGetRefClasses)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.ref_classes = resultat.ref_classes

                        }

                    })
            },
            getAllElevesBus() {
                axios.get(this.urlGetElevesBus)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.eleves_bus = resultat.eleves_bus

                        }

                    })
            },
            getTypeDestinataire() {
                axios.get(this.urlGetTypeDestinataire)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } 
                        else {
                            this.type_destinataire = resultat.type_destinataire;
                        }

                    })
            },
            getAllCandidatsListes() {
                axios.get(this.urlGetCandidatsListes)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.candidatsListes = resultat.candidatsListes;

                        }

                    })
            },

            getAllListes() {
                axios.get(this.urlGetListes)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.listes = resultat.listes;

                        }

                    })
            },
            getAllBus() {
                axios.get(this.urlGetBus)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.bus = resultat.bus;

                        }

                    })
            },
            getAllChoixSms() {
                axios.get(this.urlGetChoixSms)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.choixSms = resultat.choixSms;

                        }

                    })
            },
         
          
            addSms() {
                // On prepare le form pour insertion les champs dans le variable global POST
                var formData = this.toFormData(this.newSms);

                //On lance la requete POST (Create)
                axios.post(this.urlPostSms, formData)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        this.newSms = {
                        }
                        if (resultat.error) {
                            this.errorMsg = resultat.error;
                        } else {
                            this.hideMsg();
                            this.successMsg = resultat.message;
                            this.getAllCandidats();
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
            // Methode pour recuperer le periodes selectionné 
            selectedCorps(sms) {
                this.currentSms = sms;
            }


        }


    }).$mount('#app')
</script>