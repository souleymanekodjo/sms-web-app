<!-- ROW OPEN -->
<div class="row">
    <?php

    if ($getEffectifMoyen && mysqli_num_rows($getEffectifMoyen) > 0) {

        while ($row = mysqli_fetch_array($getEffectifMoyen)) {
            $classe = $row['nom_classe'];
            $effectif = $row['nbEleve'];
            $id_classe = $row['idClasse'];
            $effectif_max = $row['effectif_max'];
            // Effectifs garcons et filles
            $getEffGetF = mysqli_query($con, "SELECT COUNT(matricule) as eff, sexe FROM `eleves25` WHERE anneeScolaire='$anneeScolaire' AND idClasse='$id_classe' GROUP BY sexe");
            $nbGarcons = 0;
            $nbFilles = 0;
            if ($getEffGetF) {
                while ($row = mysqli_fetch_array($getEffGetF)) {
                    if ($row['sexe'] == 'g') {
                        $nbGarcons = $row['eff'];
                    } else {
                        $nbFilles = $row['eff'];
                    }
                }
            }
            // Calcul du taux de remplissage
            if ($effectif_max == 0) {
                $taux = 0;
            } else {


                $taux = round((($effectif / $effectif_max) * 100), 1);
            }


        ?>
    <div class="col-xl-3 col-md-12 col-lg-6">
        <div class="card">
            <div class="card-body text-center">
                <h4 style="color:maroon; font-weight:bold"><?php echo $classe; ?></h4>
                <h3 class="text-dark counter mt-0 mb-3 number-font"><?php echo $effectif; ?><small> eleves</small></h3>
                <div class="progress h-1 mt-0 mb-2">
                <div class="progress-bar progress-bar-striped bg-success" style="width: <?php echo $taux; ?>%;" role="progressbar"></div>
            </div>
            <div class="row mt-4">
                <div class="col text-center"> <span class="text-muted">Garcons</span>
                    <h4 class="fw-normal mt-2 mb-0 number-font1"><?php echo $nbGarcons; ?></h4>
                </div>
                <div class="col text-center"> <span class="text-muted">Filles</span>
                    <h4 class="fw-normal mt-2 mb-0 number-font2"><?php echo $nbFilles; ?></h4>
                </div>
                <div class="col text-center"> <span class="text-muted">Taux</span>
                    <h4 class="fw-normal mt-2 mb-0 number-font3"><?php echo $taux; ?>%</h4>
                </div>
            </div>
            </div>
        </div>
    </div>
    <?php }
    }?>
  </div>
