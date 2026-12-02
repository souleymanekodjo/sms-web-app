  <!-- ROW OPEN -->
  <div class="row">
    <?php while ($row = mysqli_fetch_array($getEffectifAbonnes)) { 
        $bus=$row['nom_bus'];
        $effectif=$row['nbEleve'];
        $capacite=$row['capacite'];
        $taux=round((($effectif/$capacite)*100),1);


        // // Effectifs garcons et filles
        // $getEffGetF = mysqli_query($con, "SELECT COUNT(matricule) as eff, sexe FROM `eleves24` WHERE anneeScolaire='$anneeScoalaire' AND idClasse='$id_classe' GROUP BY sexe");
        // $nbGarcons=0;
        // $nbFilles=0;

        // while ($row = mysqli_fetch_array($getEffGetF)) { 
        //     if ($row['sexe']=='g') 
        //     {
        //         $nbGarcons=$row['eff'];
        //     }
        //     else
        //     {
        //         $nbFilles=$row['eff'];
        //     }
        // }
        // Calcul du taux de remplissage

        // $taux=round((($effectif/$effectif_max)*100),1);

    ?>
    <div class="col-xl-3 col-md-12 col-lg-6">
        <div class="card">
            <div class="card-body text-center">
                <h4 style="color:green; font-weight:bold"><?php echo $bus; ?></h4>
                <h3 class="text-dark counter mt-0 mb-3 number-font"><?php echo $effectif; ?><small> eleves</small></h3>
                <div class="progress h-1 mt-0 mb-2">
                <div class="progress-bar progress-bar-striped bg-success" style="width: <?php echo $taux; ?>%;" role="progressbar"></div>
            </div>
            <div class="row mt-4">
                <div class="col text-center"> <span><strong>Capacité</strong></span>
                    <h4 class="fw-normal mt-2 mb-0 number-font1"><strong> <?php echo $capacite; ?></strong></h4>
                </div>
                <div class="col text-center">  <span><strong>Abonnés</strong></span>
                    <h4 class="fw-normal mt-2 mb-0 number-font2"><strong><?php echo $effectif; ?></strong></h4>
                </div>
                <div class="col text-center">  <span><strong>Remplissage</strong></span>
                    <h4 class="fw-normal mt-2 mb-0 number-font3" ><b style="color:red; font-weight:bold; font-size:17px"><?php echo $taux; ?>%</b></h4>
                </div>
            </div>
            </div>
        </div>
    </div>
    <?php } ?>
  </div>
