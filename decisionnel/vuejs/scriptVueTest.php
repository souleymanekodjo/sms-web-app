<!--  Script Referentiel Metiers  -->
<script>

    const vue = new Vue({
        data: {
            errorMsg: false,
            successMsg: false,
            urlGetNiveaux: "API/api_copak.php?action=getNiveaux",
            annee_encours:'2023',
            niveaux:[]
            // client:{}
        },
        mounted() {
            this.getAllNiveaux();
        },
        computed: {
            
        },
        methods: {
            getAllNiveaux() {
                axios.get(this.urlGetNiveaux)
                    .then((resultat) => resultat.data)
                    .then((resultat) => {
                        if (resultat.error) {
                            this.errorMsg = resultat.error
                        } 
                        else {
                            this.niveaux = resultat.niveaux

                        }

                    })
            }
        }


    }).$mount('#app')


    
</script>