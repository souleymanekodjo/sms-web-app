<!--  Script Referentiel Metiers  -->
<script>
    const vue = new Vue({
        data: {
            errorMsg: false,
            successMsg: false,
            showAddModal: false,
            showUpdateModal: false,
            showDeleteModal: false,
            encaissement: false,


            // To keep
            urlGetNiveaux: "API/api_copak.php?action=getNiveaux",
            urlReadClasses: "API/api_copak.php?action=getAllClasses",
            urlGetRefClasses: "API/api_copak.php?action=getRefClasses",
            urlReadEleves: "API/api_copak.php?action=getAllEleves2025",
            urlGetInfosEleves: "API/api_copak.php?action=getInfosEleves",
            urlGetTarifs: "API/api_copak.php?action=getTarifs",
            urlGetLocalites: "API/api_copak.php?action=getLocalites",
            urlGetTarifsTenues: "API/api_copak.php?action=getTarifsTenues",
            urlGetFraisInscription: "API/api_copak.php?action=getFraisInscription",
            urlGetFraisScolarite: "API/api_copak.php?action=getFraisScolarite",
            fraisInscription: [],
            fraisScolarite: [],
            localites: [],
            eleves: [],
            niveaux: [],
            tarifsTenues:[],
            tarifs: [],
            infosEleves:[],
            elevesClasse: [],
            classes: [],
            previousClasses: [],
            ref_classes: [],
            fInscriptionVerse:0,
            fScolariteVerse:0,
            fCantineVerse:0,
            fTransportVerse:0,
            tenueAverser:75000,
            reproAverser:3000,
            totalverseFi:0,
            totalverseScolarite:0,
            totalverseTenue:0,
            totalverseRepro:0,
            montant_inscription_verse:'',
            montant_scolarite_verse:'',
            montant_frais_service_verse:'',
            montant_droit_inscription_verse:'',
            montant_tenue_verse:'',
            montant_infirmerie_verse:'',

            m_cantine_verse:'',
            m_transport_verse:'',
            f_service_cantine:'',
            f_service_transport:'',
            newReinscription:{}
        },
        mounted() {
            this.getAllNiveau();
            this.getAllLocalites();
            this.getAllClasses();
            this.getRefClasses();
            this.getAllEleves();
            this.getInfosEleves();
        },
        computed: {
           
            // encaissementTotal() {
            //     return this.tot
            // }
            selectedEleve() {
            return this.eleves.filter(eleve => eleve.matricule === this.newReinscription.matricule);
            },
            fraisInscriptionClasse() {
            return this.fraisInscription.filter(frais => frais.id_classe === this.newReinscription.id_nouvelle_classe);
            },
            fraisScolariteClasse() {
            return this.fraisScolarite.filter(frais => frais.code_classe === this.newReinscription.code_classe);
            },
            fraisScolariteClasseFrequence() {
            return this.fraisScolarite.filter(frais => frais.code_classe === this.newReinscription.code_classe && frais.code_frequence === this.newReinscription.frequence);
            },
            fraisScolariteSelected() {
                const fraisScolarite = this.fraisScolarite;
            //return this.fraisScolarite.filter(frais => frais.id_classe === this.newReinscription.id_nouvelle_classe);
            const ifraisScolariteSelected = fraisScolarite.filter(frais => frais.id_classe === this.newReinscription.id_nouvelle_classe);
                console.log(ifraisScolariteSelected);
                return ifraisScolariteSelected;
            },
            fraisScolariteTarifNormal() {
                console.log("Tarif de la classe selectionner");
                console.log(this.fraisScolariteSelected[0]?.tarif);
                // return this.fraisScolariteSelected[0]?.tarif;
                return 300 ;
            },
            fraisScolariteAverser() {

                    return this.fraisScolariteTarifNormal;

            },
            totalFraisScolariteAverser() {
                return parseInt(this.fraisScolariteAverser) * 2;
            },


            
            tarifsClasse() {
                return this.tarifs.filter(tarif => tarif.idClasse === this.newReinscription.id_nouvelle_classe);
            },

            tarifsClasseMensOct()
            {
                //return this.tarifsClasse[0].mensualite_octobre;
                return 30000;
            },

            tarifsClasseTotal()
            {
                //return this.tarifsClasse[0].total;
                return 10000;
            },

            // Total inscription
            // totalInscription()   {
            //     var tInscription = parseInt(this.fraisInscriptionClasse[0].total);
            //     return tInscription;
            // },
           
            // Total scolarite
            // totalScolarite()   {
            //     if (this.newReinscription.reduction == 1)
            //     {
            //         var tScolarite = parseInt(this.fraisScolariteClasseFrequence[0].tarif_reduit);
            //         return tScolarite;
            //     }
            //     else
            //     {
            //         var tScolarite = parseInt(this.fraisScolariteClasseFrequence[0].tarif);
            //         return tScolarite;
            //     }
            //
            // },


            fraisInscriptionClasse() {
                return this.fraisInscription.filter(frais => frais.code_classe === this.newInscription.code_classe);
            },
            fraisScolariteClasse() {
                return this.fraisScolarite.filter(frais => frais.code_classe === this.newInscription.code_classe);
            },
            fraisScolariteClasseFrequence() {
                return this.fraisScolarite.filter(frais => frais.code_classe === this.newInscription.code_classe && frais.code_frequence === this.newInscription.frequence);
            },
            fraisServiceClasse() {
                return this.fraisService.filter(frais => frais.id_classe === this.newInscription.nouvelleClasse);
            },
            tarifsClasse() {
                return this.tarifs.filter(tarif => tarif.idClasse === this.newInscription.id_nouvelle_classe);
            },
            tarifsClasseFi()
            {
                //return this.tarifsClasse[0].frais_inscription;
                return 40000 ;
            },

            tarifsClasseMensJui()
            {
                //return this.tarifsClasse[0].mensualite_juillet;
                return 400000;
            },


            totalVersePartiel()
            {
                return parseInt(this.totalverseFiPartiel) + parseInt(this.totalVerseOctPartiel) + parseInt(this.totalVerseJuiPartiel);
            },

            reste_a_payer(){
                return parseInt(this.tarifsClasseTotal) - parseInt(totalVersePartiel);
            },



            totalApayer() {
                if (this.newReinscription.id_nouvelle_classe == 12 || this.newReinscription.id_nouvelle_classe ==13 || this.newReinscription.id_nouvelle_classe == 14)
                {
                    return parseInt(this.totalInscription) + parseInt(this.fraisScolariteTarifNormal) + parseInt(this.fraisScolariteTarifNormal) + 75000 + 3000;
                }
                else
                {
                    if (this.newReinscription.reduction==0)
                    {
                        return parseInt(this.totalInscription) + parseInt(this.fraisScolariteTarifNormal) + parseInt(this.fraisScolariteTarifNormal) + 75000;
                    }
                    else
                    {
                        return parseInt(this.totalInscription) + parseInt(this.fraisScolariteTarifReduit) + parseInt(this.fraisScolariteTarifReduit) + 75000;
                    }
                }
            },
            totalVersePartiel(){
                return parseInt(this.totalverseFi) + parseInt(this.totalverseScolarite) + parseInt(this.totalverseTenue) + parseInt(this.totalverseRepro);
            },
            restant_a_verser() {
                return parseInt(this.totalApayer) - parseInt(this.totalVersePartiel);
            },
            // Initialisation des montants verses.
            fraisInscriptionVerses()   {
                if (!this.encaissement) {
                this.fInscriptionVerse=this.totalInscription;
                return this.fInscriptionVerse;
                }
            },
            fraisScolariteVerses()   {
                if (!this.encaissement) {
                this.fScolariteVerse=this.totalScolarite;
                return this.fScolariteVerse;
                }
            },

            // Versement integrale
            selectedPreviousClasse() {
            return this.previousClasses.filter(classe => classe.idClasse === this.newReinscription.id_classe);
            },
            selectedNewClasse() {
            return this.classes.filter(classe => classe.idNiveau === this.newReinscription.nNiveau);
            },
            selectedClasse() {
            return this.classes.filter(classe => classe.idClasse === this.newReinscription.id_classe);
            },
            selectedClasseByRef() {
            return this.classes.filter(classe => classe.code_classe === this.newReinscription.code_classe);
            },
            infosElevesSelected() {
            return this.infosEleves.filter(infos => infos.matricule === this.newReinscription.matricule);
            },
            tarifsByClasse() {
            return this.tarifs.filter(tarif => tarif.idClasse === this.newReinscription.nouvelleClasse);
            },
           
            classeByNiveau() {
                return this.classes.filter(classe => classe.idNiveau === this.newReinscription.id_niveau);
            },
            previousClasseByNiveau() {
                return this.previousClasses.filter(classe => classe.idNiveau === this.newReinscription.id_niveau);
            },
            elevesByClasse() {
                return this.eleves.filter(eleve => eleve.idClasse === this.newReinscription.id_classe);
            },
            
        },
        created() {
                setInterval(this.getNow, 1000);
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
            getAllLocalites() {
                axios.get(this.urlGetLocalites)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.localites = resultat.localites
                        }
                    })
            },

            // getFraisInscription() {
            //     axios.get(this.urlGetFraisInscription)
            //         .then((resultat) => resultat.data)
            //         .then((resultat) => {
            //             if (resultat.error) {
            //                 this.errorMsg = resultat.error
            //             } else {
            //                 this.fraisInscription = resultat.fraisInscription
            //
            //             }
            //
            //         })
            // },
            getAllLocalites() {
    axios.get(this.urlGetLocalites)
        .then((response) => {
            console.log("Response data:", response.data);
            return response.data;
        })
        .then((data) => {
            if (data.error) {
                console.error("Error in response:", data.error);
                this.errorMsg = data.error;
            } else {
                //console.log("Localities data:", data.localites);
                this.localites = data.localites;
                console.log("Localities:", this.localites);
            }
        })
        .catch((error) => {
            console.error("Error fetching localities:", error);
            this.errorMsg = "An error occurred while fetching localities.";
        });
},
            getFraisScolarite() {
                axios.get(this.urlGetFraisScolarite)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.fraisScolarite = resultat.fraisScolarite

                        }

                    })
            },
  
            getFrequencePaiements() {
                axios.get(this.urlGetFrequencePaiements)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.frequencePaiements = resultat.frequencePaiements

                        }

                    })
            },
            getAllTarifs() {
                axios.get(this.urlGetTarifs)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.tarifs = resultat.tarifs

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
            getInfosEleves() {
                axios.get(this.urlGetInfosEleves)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.infosEleves = resultat.infosEleves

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
            getPreviousClasses() {
                axios.get(this.urlGetPreviousClasses)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.previousClasses = resultat.previousClasses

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