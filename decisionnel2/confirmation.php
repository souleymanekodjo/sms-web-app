 <!-- Success Message -->
 <?php 
    if (isset($_SESSION['message']) && $_SESSION['successMsg']) 
        {?>
            <div class="alert alert-success" style="background-color:#F6FBF4; border-color:#F6FBF4; color:#1E5128" role="alert">
                <span class="alert-inner--icon"><i class="fe fe-thumbs-up"></i></span>
                <span class="alert-inner--text"><strong>Succès !</strong>   
                    <?php 
                        echo '<strong>'. $_SESSION['message'].'</strong>';
                        unset($_SESSION['message']);
                    ?>
                </span>
            </div>
        <?php }?>

    <!-- Error Message -->
        <?php if (isset($_SESSION['message']) && $_SESSION['errorMsg']) {?>
            <div class="alert alert-danger mb-0" role="alert">
                <span class="alert-inner--icon"><i class="fe fe-slash"></i></span>
                <span class="alert-inner--text"><strong>Echec !</strong>   
                    <?php 
                        echo $_SESSION['message'];
                        unset($_SESSION['message']);
                    ?>
				</span>
            </div>
			</br>
                                                            
        <?php }?>