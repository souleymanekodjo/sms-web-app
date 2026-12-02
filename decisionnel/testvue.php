<?php include ('config/app_2024.php'); ?>
<body>
    
    <div id="app">

    <h1><b>En cours :</b> {{annee_encours}}</h1>
    </br>
  
    </div>

  <?php 
        $getNiveaux=$con->query("SELECT * FROM `niveau`");

        while ($row = mysqli_fetch_array($getNiveaux)) { 
            $niveau=$row['nomNiveau'];
        }
        echo $niveau;
    ?>
    
    	<!-- Vue & Axios -->
	<?php include ('lib.php'); ?>
    <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.min.js"></script>-->

    <!-- CDN de VueJS -->
    <!--<script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.js"></script>-->
    <!--  VUE JS -->
    <?php include ('vuejs/scriptVueTest.php'); ?>

</body>

</html>
