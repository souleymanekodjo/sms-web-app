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
            urlGetPreviousClasses: "API/api_copak.php?action=getPreviousClasses", //ko
            urlGetRefClasses: "API/api_copak.php?action=getRefClasses", 
            urlReadEleves: "API/api_copak.php?action=getAllEleves2022",//vide
            urlGetInfosEleves: "API/api_copak.php?action=getInfosEleves",
            urlGetTarifs: "API/api_copak.php?action=getTarifs",//ko
            urlGetBus: "API/api_copak.php?action=getBus",//ko
            urlGetLocalites: "API/api_copak.php?action=getLocalites",
            urlGetTarifsTenues: "API/api_copak.php?action=getTarifsTenues",
            urlGetFraisInscription: "API/api_copak.php?action=getFraisInscription",
            urlGetFraisScolarite: "API/api_copak.php?action=getFraisScolarite",
            // urlGetFraisService: "API/api_copak.php?action=getFraisService",//ko

            urlGetFraisTransport: "API/api_copak.php?action=getFraisTransport",//ko
            urlGetFrequencePaiements: "API/api_copak.php?action=getFrequencePaiements",
            fraisInscription: [],
            fraisScolarite: [],
            fraisService: [],

            localites: [],
            fraisTransport: [],
            frequencePaiements:[],
            eleves: [],
            niveaux: [],
            tarifsTenues:[],
            tarifs: [],
            infosEleves:[],
            elevesClasse: [],
            bus: [],
            classes: [],
            previousClasses: [],
            ref_classes: [],
            fInscriptionVerse:0,
            fScolariteVerse:0,
            fTransportVerse:0,
            montant_inscription_verse:'',
            montant_scolarite_verse:'',
            montant_frais_service_verse:'',
            montant_droit_inscription_verse:'',
            montant_tenue_verse:'',
            montant_infirmerie_verse:'',

            m_transport_verse:'',

            f_service_transport:'',


            reproAverser:3000,
            totalverseFi:0,
            totalverseScolarite:0,
            totalverseTenue:0,
            totalverseRepro:0,



            newInscription:{
                id_nouvelle_classe: null,
                prenomEleve : "Test"
            },


            classes_2024: [],




        },
        mounted() {
            this.getAllBus();
            this.getAllNiveau();
            this.getAllLocalites();
            this.getAllClasses();
            this.getPreviousClasses();
            this.getRefClasses();
            this.getAllEleves();
            this.getInfosEleves();
            this.getAllTarifs();
            this.getAllTarifsTenues();
            this.getFraisInscription();
            this.getFraisScolarite();
            this.getFraisService();
            this.getFraisTransport();
            this.getFrequencePaiements();
        },
        computed: {
           
            // encaissementTotal() {
            //     return this.tot
            // }
            selectedEleve() {
            return this.eleves.filter(eleve => eleve.matricule === this.newInscription.matricule);
            },
            fraisInscriptionClasse() {
                console.log("Code classe")
                console.log(this.newInscription.code_classe)
                console.log("Liste des frains inscriptions")
                console.log(this.fraisInscription)
                const ifraisInscription = this.fraisInscription.filter(frais => frais.code_classe === this.newInscription.code_classe);
                console.log("Frains inscription")
                console.log(ifraisInscription);
                return ifraisInscription;
            },
            fraisScolariteClasse() {

                return this.fraisScolarite.filter(frais => frais.code_classe === this.newInscription.code_classe);
            },
            fraisScolariteClasseFrequence() {
            return this.fraisScolarite.filter(frais => frais.code_classe === this.newInscription.code_classe && frais.code_frequence === this.newInscription.frequence);
            },
            fraisScolariteSelected() {
                const fraisScolarite = this.fraisScolarite;
                const ifraisScolariteSelected = fraisScolarite.filter(frais => frais.id_classe === this.newInscription.id_nouvelle_classe);
                console.log("Frais de scolarite selectionner HK");
                //console.log(ifraisScolariteSelected);
                return ifraisScolariteSelected;
            },
            fraisScolariteTarifNormal() {
                console.log(this.fraisScolariteSelected[0]?.tarif);
                console.log("Frais de scolarite tarif normal HK");
                return this.fraisScolariteSelected[0]?.tarif;
            },
            fraisScolariteAverser() {

                    return this.fraisScolariteTarifNormal;

            },
            totalFraisScolariteAverser() {
                return parseInt(this.fraisScolariteAverser) * 2;
            },



            // Total inscription
            totalInscription()   {
                // HK
                //
                var tInscription = parseInt(this.fraisInscriptionClasse[0].total);
                return tInscription ;
            },

            // Total scolarite
            totalScolarite()   {


                    var tScolarite = parseInt(this.fraisScolariteClasseFrequence[0].tarif);
                    return tScolarite;

            },


            totalApayer() {
                if (this.newInscription.id_nouvelle_classe == 12 || this.newInscription.id_nouvelle_classe ==13 || this.newInscription.id_nouvelle_classe == 14)
                {

                        return parseInt(this.totalInscription) + parseInt(this.fraisScolariteTarifNormal) + parseInt(this.fraisScolariteTarifNormal) + 75000 + 3000;

                }
                else
                {

                        return parseInt(this.totalInscription) + parseInt(this.fraisScolariteTarifNormal) + parseInt(this.fraisScolariteTarifNormal) + 75000;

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

            reste_a_payer()   {
                return parseInt(this.totalApayer) - parseInt(this.montant_total_verse);
            },
            // Versement integrale


            selectedPreviousClasse() {
                return this.previousClasses.filter(classe => classe.idClasse === this.newInscription.id_classe);
            },
            selectedNewClasse() {
                return this.classes.filter(classe => classe.idNiveau === this.newInscription.nNiveau);
            },
            selectedClasse() {
                return this.classes.filter(classe => classe.idClasse === this.newInscription.id_classe);
            },
            selectedClasseByRef() {
                return this.classes.filter(classe => classe.code_classe === this.newInscription.code_classe);
            },
            infosElevesSelected() {
                return this.infosEleves.filter(infos => infos.matricule === this.newInscription.matricule);
            },
            tarifsByClasse() {
                return this.tarifs.filter(tarif => tarif.idClasse === this.newInscription.nouvelleClasse);
            },

            classeByNiveau() {
                return this.classes.filter(classe => classe.idNiveau === this.newInscription.id_niveau);
            },
            previousClasseByNiveau() {
                return this.previousClasses.filter(classe => classe.idNiveau === this.newInscription.id_niveau);
            },
            elevesByClasse() {
                return this.eleves.filter(eleve => eleve.idClasse === this.newInscription.id_classe);
            },

            fraisServiceClasse() {
            return this.fraisService.filter(frais => frais.id_classe === this.newInscription.nouvelleClasse);
            },
            fraisServiceTransport() {
                console.log("Frais de service de transport");
                if (this.newInscription.transport == 1) {
                    if (this.newInscription.zone) {
                        switch (this.newInscription.zone) {
                            case 1:
                                console.log("Zone 1");
                                return parseInt(this.fraisService[0].t_zone1);
                            case 2:
                                console.log("Zone 2");
                                return parseInt(this.fraisService[0].t_zone2);
                            case 3:
                                console.log("Zone 3");
                                return parseInt(this.fraisService[0].t_zone3);
                            default:
                                return 0;
                        }
                    } else {
                        return 0;
                    }
                } else {
                    return 0;
                }
            },

            fraisServiceTotal() {

                if ( this.newInscription.transport==0)
                {
                    return 0;
                }

                if ( this.newInscription.transport==1 && this.newInscription.zone>0)
                {
                    return this.fraisServiceTransport;
                }
            },

            // Total inscription
            totalInscription()   {
                console.log("Frais total inscrption ");
                var tInscription = parseInt(this.fraisInscriptionClasse[0]);
                console.log(this.fraisInscriptionClasse);
                return tInscription;
            },

            totalTransport()   {
                if (this.newInscription.transport==1) {
                    console.log("Frais total transport ");
                    console.log(this.fraisTransport);
                    if (this.newInscription.zone)
                    {
                            if (this.newInscription.zone == 1)
                        {
                            return 0 ;
                        }
                        if (this.newInscription.zone == 2)
                        {

                        }
                        if (this.newInscription.zone == 3)
                        {
                            var tTransport = parseInt(this.fraisTransportFrequence[0].zone3);
                            return tTransport;
                        }
                    }
                    else
                    {
                        return 0;
                    }

                }
                else
                {
                    return 0;
                }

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

            fraisTransportVerses()   {

                    if (this.newInscription.transport==1) {
                         this.fTransportVerse=this.totalTransport;
                         return this.fTransportVerse;
                    }
                    else
                    {
                        this.fTransportVerse=0;
                         return this.fTransportVerse;
                    }
            },

            montant_transport_verse() {
                if (this.newInscription.transport==1)
                {
                    return parseInt(this.m_transport_verse);
                } 
                else
                {
                    return 0;
                }
            },
            montant_total_verse()   {


                    if (this.newInscription.transport==0) 
                    {
                        return parseInt(this.montant_droit_inscription_verse) + parseInt(this.montant_tenue_verse) + parseInt(this.montant_infirmerie_verse) + parseInt(this.montant_scolarite_verse);
                    }
                    else
                    {
                        if (this.newInscription.zone>0)
                        {
                            return parseInt(this.montant_droit_inscription_verse) + parseInt(this.montant_tenue_verse) + parseInt(this.montant_infirmerie_verse) + parseInt(this.montant_scolarite_verse) + this.montant_transport_verse;
                        }
                        else
                        {
                            return parseInt(this.montant_droit_inscription_verse) + parseInt(this.montant_tenue_verse) + parseInt(this.montant_infirmerie_verse) + parseInt(this.montant_scolarite_verse);  
                        }
                    }

            },
            reste_a_payer()   {
                return this.totalApayer - this.montant_total_verse;
            },
            // Versement integrale
            totalVerse()   {

                    if (this.newInscription.transport==0)
                    {
                        return parseInt(this.totalInscription) + parseInt(this.totalScolarite);
                    }
                    else
                    {
                        if (this.newInscription.zone>0)
                        {
                            return parseInt(this.totalInscription) + parseInt(this.totalScolarite) + parseInt(this.totalTransport);
                        }
                        else
                        {
                            return parseInt(this.totalInscription) + parseInt(this.totalScolarite);
                        }

                    }
                },
                totalVerse_partiel()   {

                    if (this.newInscription.transport==0)
                    {
                        return parseInt(this.fInscriptionVerse) + parseInt(this.totalScolarite);
                    }
                    else
                    {
                        if (this.newInscription.zone>0)
                        {
                        return parseInt(this.fInscriptionVerse) + parseInt(this.totalScolarite) + parseInt(this.totalTransport);
                        }
                        else
                        {
                            return parseInt(this.fInscriptionVerse) + parseInt(this.totalScolarite);
                        }
                    }
                },
            resteApayer() {
                return this.totalApayer - this.totalVerse;
            },
            selectedPreviousClasse() {
            return this.previousClasses.filter(classe => classe.idClasse === this.newInscription.id_classe);
            },
            selectedNewClasse() {
            return this.ref_classes.filter(classe => classe.niveau === this.newInscription.nNiveau);
            },
            selectedClasse() {
            return this.classes.filter(classe => classe.idClasse === this.newInscription.id_classe);
            },
            selectedClasseByRef() {
            return this.classes.filter(classe => classe.code_classe === this.newInscription.code_classe);
            },
            infosElevesSelected() {
            return this.infosEleves.filter(infos => infos.matricule === this.newInscription.matricule);
            },
            tarifsByClasse() {
            return this.tarifs.filter(tarif => tarif.idClasse === this.newInscription.nouvelleClasse);
            },
            tarifsTenuesByClasse() {
            return this.tarifsTenues.filter(tarif => tarif.idClasse === this.newInscription.nouvelleClasse);
            },
            tarifsTenuesByClasseSelected() {
            return this.tarifsTenuesByClasse.filter(tarifsSelected => tarifsSelected.choix === 'oui');
            },
            classeByNiveau() {
                return this.classes.filter(classe => classe.idNiveau === this.newInscription.id_niveau);
            },
            previousClasseByNiveau() {
                return this.previousClasses.filter(classe => classe.idNiveau === this.newInscription.id_niveau);
            },
            elevesByClasse() {
                return this.eleves.filter(eleve => eleve.idClasse === this.newInscription.id_classe);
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
            getAllBus() {
                axios.get(this.urlGetBus)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.bus = resultat.bus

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
            getFraisInscription() {
                axios.get(this.urlGetFraisInscription)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.fraisInscription = resultat.fraisInscription

                        }

                    })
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
            getFraisService() {
                axios.get(this.urlGetFraisService)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.fraisService = resultat.fraisService

                        }

                    })
            },
            getFraisTransport() {
                axios.get(this.urlGetFraisTransport)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            console.log("Frais de transport");
                            console.log(resultat.fraisTransport);
                            this.fraisTransport = resultat.fraisTransport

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
            getAllTarifsTenues() {
                axios.get(this.urlGetTarifsTenues)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.tarifsTenues = resultat.tarifsTenues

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