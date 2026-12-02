<!--  Script Referentiel Metiers  -->
<script>
    const vue = new Vue({
        data: {
            errorMsg: false,
            successMsg: false,
            showAddModal: false,
            showUpdateModal: false,
            showDeleteModal: false,

            // To keep
            urlGetNiveaux: "API/api_copak.php?action=getNiveaux",
            urlReadClasses: "API/api_copak.php?action=getAllClasses", 
            urlGetRefClasses: "API/api_copak.php?action=getRefClasses", 
            niveaux: [],
            classes: [], 
            ref_classes: [],
            newClasse:{},


           
        },
        mounted() {
            this.getAllNiveau();
            this.getAllClasses();
            this.getRefClasses();
        },
        computed: {

            selectedClasse() {
            return this.ref_classes.filter(classe => classe.niveau === this.newClasse.niveau);
            },
            selectedClasseByRef() {
            return this.classes.filter(classe => classe.code_classe === this.newClasse.code_classe);
            },
          
            classeByNiveau() {
                return this.classes.filter(classe => classe.idNiveau === this.newClasse.id_niveau);
            },
            
        },
        methods: {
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
           
            hideMsg() {
                this.errorMsg = false,
                    this.successMsg = false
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
            },

            // Methode pour recuperer le periodes selectionné 
            addQuantite(quantite) {
                return quantite+1;
            }



        }


    }).$mount('#app')
</script>