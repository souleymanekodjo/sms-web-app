     <!--app-content open-->
     <div class="main-content app-content mt-0">
                <div class="side-app">

                    <!-- CONTAINER -->
                    <div class="main-container container-fluid">

                        <!-- PAGE-HEADER -->
                        <div class="page-header">
                            <h1 class="page-title">Documents</h1>
                            <div>
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">Eleves</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Documents</li>
                                </ol>
                            </div>
                        </div>
                        <!-- PAGE-HEADER END -->

                        <!-- Row -->
                        <div class="row row-sm">
                            <div class="col-lg-12 col-xl-12">
                                <div class="row row-sm">
                                    <!-- ++++ FINANCES +++++ -->
                                  <!-- Affichage de la quittance d'inscription -->

                                  <?php
                                  if (isset($getQuittanceInscription) && mysqli_num_rows($getQuittanceInscription) > 0) {
                                  while ($row = mysqli_fetch_array($getQuittanceInscription)) {
                                //     $link=$row['link'];
                                // $linkFile= substr($link,100,4);
                                
                                ?>
                                    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-xxl-2">
                                        <div class="card overflow-hidden">
                                            <a href="<?php echo $row['link'];?>" class="mx-auto my-3"><img src="img/pdf.png" alt="img"></a>
                                            <div class="card-footer">
                                                <div class="d-flex">
                                                    <div class="">
                                                        <h5 class="mb-0 fw-semibold text-break" style="text-align:center">Quittance Inscription</h5>
                                                    </div>
                                                    <!-- <div class="ms-auto my-auto">
                                                        <span class="text-muted mb-0">12/08/2022</span>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php }} ?>
                                 <!-- Affichage de la quittance Scolarite -->
                                    <!-- TO DOO -->

                                 <!-- Calendrier des Paiements -->
                                 <?php
                                 if (isset($getCalendrierPaiements) && mysqli_num_rows($getCalendrierPaiements) > 0) {
                                 while ($row = mysqli_fetch_array($getCalendrierPaiements)) {
                                //     $link=$row['link'];
                                // $linkFile= substr($link,100,4);
                                
                                ?>
                                    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-xxl-2">
                                        <div class="card overflow-hidden">
                                            <a href="<?php echo $row['link'];?>" class="mx-auto my-3"><img src="img/pdf.png" alt="img"></a>
                                            <div class="card-footer">
                                                <div class="d-flex">
                                                    <div class="">
                                                        <h5 class="mb-0 fw-semibold text-break" style="text-align:center">Calendrier Paiements</h5>
                                                    </div>
                                                    <!-- <div class="ms-auto my-auto">
                                                        <span class="text-muted mb-0">12/08/2022</span>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php }} ?>
                                
                                    <!-- Quittances de paiement -->
                                 <?php
                                 if (isset($getQuittancesPaiements) && mysqli_num_rows($getQuittancesPaiements) > 0) {
                                 while ($row = mysqli_fetch_array($getQuittancesPaiements)) {
                                //     $link=$row['link'];
                                // $linkFile= substr($link,100,4);
                                
                                ?>
                                    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-xxl-2">
                                        <div class="card overflow-hidden">
                                            <a href="<?php echo '../../copak/copak-gestion/copak2022/'.$row['link'];?>" class="mx-auto my-3"><img src="img/pdf.png" alt="img"></a>
                                            <div class="card-footer">
                                                <div class="d-flex">
                                                    <div class="">
                                                        <h5 class="mb-0 fw-semibold text-break" style="text-align:center">Quittance <?php echo $row['mois'];?></h5>
                                                    </div>
                                                    <!-- <div class="ms-auto my-auto">
                                                        <span class="text-muted mb-0">12/08/2022</span>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php }} ?>
                                    
                                   <!-- ++++++ Administratifs +++++++ -->
                                   <?php
                                   if (isset($getCertificat) && mysqli_num_rows($getCertificat) > 0) {
                                   while ($row = mysqli_fetch_array($getCertificat)) {
                                //     $link=$row['link'];
                                // $linkFile= substr($link,100,4);
                                
                                ?>
                                    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-xxl-2">
                                        <div class="card overflow-hidden">
                                            <a href="<?php echo $row['link'];?>" class="mx-auto my-3"><img src="img/pdf.png" alt="img"></a>
                                            <div class="card-footer">
                                                <div class="d-flex">
                                                    <div class="">
                                                        <h5 class="mb-0 fw-semibold text-break" style="text-align:center">Certificat de Scolarite</h5>
                                                    </div>
                                                    <!-- <div class="ms-auto my-auto">
                                                        <span class="text-muted mb-0">12/08/2022</span>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } } ?>
                                </div>
                            </div>
                            <!-- End Row -->
                        </div>
                        <!-- End Row -->
                    </div>
                    <!-- CONTAINER CLOSED -->
                </div>
                </div>
            </div>
            <!--app-content closed-->