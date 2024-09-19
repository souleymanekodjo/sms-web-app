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
            urlReadClasses2024: "API/api_copak.php?action=getAllClasses2024", 
            urlGetPreviousClasses: "API/api_copak.php?action=getPreviousClasses", 
            urlGetRefClasses: "API/api_copak.php?action=getRefClasses", 
            urlReadEleves: "API/api_copak.php?action=getAllEleves2022",
            urlReadEleves2023: "API/api_copak.php?action=getAllEleves2023",
            urlGetInfosEleves: "API/api_copak.php?action=getInfosEleves",
            urlGetTarifs: "API/api_copak.php?action=getTarifs",
            urlGetTarifsTenues: "API/api_copak.php?action=getTarifsTenues",
            urlGetFraisInscription: "API/api_copak.php?action=getFraisInscription",
            urlGetFraisScolarite: "API/api_copak.php?action=getFraisScolarite",
            urlGetFraisService: "API/api_copak.php?action=getFraisService",
            urlGetLocalites: "API/api_copak.php?action=getLocalites",
            urlGetFraisCantine: "API/api_copak.php?action=getFraisCantine",
            urlGetFraisTransport: "API/api_copak.php?action=getFraisTransport",
            urlGetFrequencePaiements: "API/api_copak.php?action=getFrequencePaiements",
            fraisInscription: [],
            fraisScolarite: [],
            fraisService: [],
            fraisCantine: [],
            totalverseFi:0,
            totalverseFiPartiel:0,
            totalVerseOctPartiel:0,
            totalVerseJuiPartiel:0,
            totalVerseOct:0,
            totalVerseJui:0,
            // totalVersePartiel:'',
            fraisTransport: [],
            frequencePaiements:[],
            eleves: [],
            eleves_2023: [],
            niveaux: [],
            localites: [],
            tarifsTenues:[],
            tarifs: [],
            infosEleves:[],
            elevesClasse: [],
            classes: [],
            classes_2024: [],
            previousClasses: [],
            ref_classes: [],
            fInscriptionVerse:0,
            fScolariteVerse:0,
            fCantineVerse:0,
            fTransportVerse:0,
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
            newInscription:{},
            newInscription:{}


           
        },
        mounted() {
            this.getAllLocalites();
            this.getAllNiveau();
            this.getAllClasses();
            this.getPreviousClasses();
            this.getRefClasses();
            this.getAllClasses2024();
            this.getAllEleves();
            this.getAllEleves2023();
            this.getInfosEleves();
            this.getAllTarifs();
            this.getAllTarifsTenues();
            this.getFraisInscription();
            this.getFraisScolarite();
            this.getFraisService();
            this.getFraisCantine();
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
                return this.tarifsClasse[0].frais_inscription;
            },
            tarifsClasseMensOct()
            {
                return this.tarifsClasse[0].mensualite_octobre;
            },
            tarifsClasseMensJui()
            {
                return this.tarifsClasse[0].mensualite_juillet;
            },
            tarifsClasseTotal()
            {
                return this.tarifsClasse[0].total;
            },

            totalVersePartiel()
            {
                return parseInt(this.totalverseFiPartiel) + parseInt(this.totalVerseOctPartiel) + parseInt(this.totalVerseJuiPartiel);
            },

            reste_a_payer(){
                return parseInt(this.tarifsClasseTotal) - parseInt(totalVersePartiel);
            },


            fraisServiceCantine() {
                if (this.newInscription.cantine==1)
                {
                    var fServiceCantine = parseInt(this.fraisService[0].cantine);
                    return fServiceCantine;
                } 
                else
                {
                    return 0;
                }
            },
            fraisServiceTransport() {
                if (this.newInscription.transport==1) {
                    if (this.newInscription.zone) 
                    {
                        switch(this.newInscription.zone) 
                        {
                            case 1 :
                                var fServiceTransport = parseInt(this.fraisService[0].t_zone1);
                                return fServiceTransport;
                            break;
                            case 2:
                                var fServiceTransport = parseInt(this.fraisService[0].t_zone2);
                                return fServiceTransport;
                            break;
                            case 3:
                                var fServiceTransport = parseInt(this.fraisService[0].t_zone3);
                                return fServiceTransport;
                            break;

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
            fraisServiceTotal() {

                if (this.newInscription.cantine==0 && this.newInscription.transport==0)
                {
                    return 0;
                }

                if (this.newInscription.cantine==1 && this.newInscription.transport==0)
                {
                    return this.fraisServiceCantine;
                }

                if (this.newInscription.cantine==0 && this.newInscription.transport==1 && this.newInscription.zone>0)
                {
                    return this.fraisServiceTransport;
                }

                if (this.newInscription.cantine==1 && this.newInscription.transport==1 && this.newInscription.transport)
                {
                    return this.fraisServiceCantine + this.fraisServiceTransport;
                }
            },


            fraisCantineClasse() {
            return this.fraisCantine.filter(frais => frais.id_classe === this.newInscription.nouvelleClasse);
            },
            fraisCantineFrequence() {
            return this.fraisCantine.filter(frais => frais.code_frequence === this.newInscription.frequence);
            },
            fraisTransportFrequence()   {
            return this.fraisTransport.filter(fraisT => fraisT.code_frequence === this.newInscription.frequence);
            },
            // Total inscription
            totalInscription()   {
                var tInscription = parseInt(this.fraisInscriptionClasse[0].total);
                return tInscription;
            },
           
            // Total scolarite
            totalScolarite()   {
                if (this.newInscription.reduction == 1) 
                {
                    var tScolarite = parseInt(this.fraisScolariteClasseFrequence[0].tarif_reduit);
                    return tScolarite;
                }
                else
                {
                    var tScolarite = parseInt(this.fraisScolariteClasseFrequence[0].tarif);
                    return tScolarite;
                }
                
            },
            totalTransport()   {
                if (this.newInscription.transport==1) {
                    if (this.newInscription.zone) 
                    {
                            if (this.newInscription.zone == 1) 
                        {
                            var tTransport = parseInt(this.fraisTransportFrequence[0].zone1);
                            return tTransport;
                        }
                        if (this.newInscription.zone == 2)
                        {
                            var tTransport = parseInt(this.fraisTransportFrequence[0].zone2);
                            return tTransport;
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
            totalCantine()   {
                if (this.newInscription.cantine==1)
                {
                    var tCantine = parseInt(this.fraisCantineFrequence[0].tarif);
                    return tCantine;
                } 
                else
                {
                    return 0;
                }
               
            },
            totalApayer()   {

                if (this.newInscription.cantine==0 && this.newInscription.transport==0)
                {
                    return this.totalInscription + this.totalScolarite;
                }

                if (this.newInscription.cantine==1 && this.newInscription.transport==0)
                {
                    return this.totalInscription + this.totalScolarite + this.totalCantine;
                }

                if (this.newInscription.cantine==0 && this.newInscription.transport==1)
                {
                    return this.totalInscription + this.totalScolarite + this.totalTransport;
                }

                if (this.newInscription.cantine==1 && this.newInscription.transport==1)
                {
                    return this.totalInscription + this.totalScolarite + this.totalCantine + this.totalTransport;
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
            fraisCantineVerses()   {
                if (!this.encaissement) {
                    if (this.newInscription.cantine==1) {
                         this.fCantineVerse=this.totalCantine;
                         return this.fCantineVerse;
                    }
                    else
                    {
                        this.fCantineVerse=0;
                         return this.fCantineVerse;
                    }
               
                }
                else {

                    if (this.newInscription.cantine==1) 
                    {

                    }
                    else
                    {
                        this.fCantineVerse=0;
                         return this.fCantineVerse;
                    }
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
     
                // else {

                //     if (this.newInscription.transport==0) 
                //     {

                //     }
                //     else
                //     {
                //         this.fTransportVerse=0;
                //          return this.fTransportVerse;
                //     }
                // }
            },
            // totalVerse0()   {
            //     return parseInt(this.fInscriptionVerse) + parseInt(this.fScolariteVerse) + parseInt(this.fCantineVerse) + parseInt(this.fTransportVerse);
            // },
            montant_cantine_verse() {
                if (this.newInscription.cantine==1)
                {
                    return parseInt(this.m_cantine_verse);
                } 
                else
                {
                    return 0;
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
                // return parseInt(this.montant_inscription_verse) + parseInt(this.montant_scolarite_verse) + parseInt(this.montant_cantine_verse) + parseInt(this.montant_transport_verse);

                if (this.newInscription.cantine==0)
                {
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
                }
                else
                {
                    if (this.newInscription.transport==0) 
                    {
                        return parseInt(this.montant_droit_inscription_verse) + parseInt(this.montant_tenue_verse) + parseInt(this.montant_infirmerie_verse) + parseInt(this.montant_scolarite_verse) + this.montant_cantine_verse;
                    }
                    else
                    {
                        if (this.newInscription.zone>0)
                        {
                            return parseInt(this.montant_droit_inscription_verse) + parseInt(this.montant_tenue_verse) + parseInt(this.montant_infirmerie_verse) + parseInt(this.montant_scolarite_verse) + this.montant_cantine_verse + this.montant_transport_verse;                    
                        }
                        else
                        {
                            return parseInt(this.montant_droit_inscription_verse) + parseInt(this.montant_tenue_verse) + parseInt(this.montant_infirmerie_verse) + parseInt(this.montant_scolarite_verse) + this.montant_cantine_verse;
                        }

                    }
                }
            },
            // reste_a_payer()   {
            //     return this.totalApayer - this.montant_total_verse;
            // },
            // Versement integrale
            totalVerse()   {
                if (this.newInscription.cantine==0)
                {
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
                }
                else
                {
                    if (this.newInscription.transport==0) 
                    {
                        return parseInt(this.totalInscription) + parseInt(this.totalScolarite) + parseInt(this.totalCantine);

                    }
                    else
                    {
                        if (this.newInscription.zone>0) 
                        {
                            return parseInt(this.totalInscription) + parseInt(this.totalScolarite) + parseInt(this.totalCantine) + parseInt(this.totalTransport);
                        }
                        else
                        {
                            return parseInt(this.totalInscription) + parseInt(this.totalScolarite) + parseInt(this.totalCantine);
                        }

                    }
                }

                },
                totalVerse_partiel()   {
                if (this.newInscription.cantine==0)
                {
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
                }
                else
                {
                    if (this.newInscription.transport==0) 
                    {
                        return parseInt(this.fInscriptionVerse) + parseInt(this.totalScolarite) + parseInt(this.totalCantine);
                    }
                    else
                    {
                        if (this.newInscription.zone>0) 
                        {
                            return parseInt(this.fInscriptionVerse) + parseInt(this.totalScolarite) + parseInt(this.totalCantine) + parseInt(this.totalTransport);
                        }
                        else
                        {
                            return parseInt(this.fInscriptionVerse) + parseInt(this.totalScolarite) + parseInt(this.totalCantine);
                        }

                    }
                }

                },
           

            resteApayer() {
                return this.totalApayer - this.totalVerse;
            },

            selectedPreviousClasse() {
            return this.previousClasses.filter(classe => classe.idClasse === this.newInscription.id_classe);
            },
            // selectedNewClasse() {
            // return this.classes.filter(classe => classe.niveau === this.newInscription.nNiveau);
            // },
            selectedClasse() {
            return this.classes.filter(classe => classe.idClasse === this.newInscription.id_classe);
            },
            selectedNewClasse() {
            return this.classes_2024.filter(classe => classe.idNiveau === this.newInscription.nNiveau);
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
                return this.eleves_2023.filter(eleve => eleve.idClasse === this.newInscription.id_classe);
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
            getFraisCantine() {
                axios.get(this.urlGetFraisCantine)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.fraisCantine = resultat.fraisCantine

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
            getFraisTransport() {
                axios.get(this.urlGetFraisTransport)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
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
            getAllEleves2023() {
                axios.get(this.urlReadEleves2023)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.eleves_2023 = resultat.eleves_2023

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
            getAllClasses2024() {
                axios.get(this.urlReadClasses2024)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } else {
                            this.classes_2024 = resultat.classes_2024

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