<?php
// UPDATE ACTION - Professeurs

    if ($action == 'updateProf') {
        $id = $_POST['id'];
        $prenom = $_POST['prenom'];
        $nom = $_POST['nom'];
        $matiere = $_POST['matiere'];
        $email = $_POST['email'];
        $telephone = $_POST['telephone'];
        $adresse = $_POST['adresse'];


        $sql =  $con->query("UPDATE profs SET prenom='$prenom', nom='$nom', matiere='$matiere', telephone='$telephone', email='$email', adresse='$adresse' WHERE id='$id'");

        if ($sql) {
            $result['message'] = "Professeur mise a jour avec success !";
        } else {
            $result['error'] = true;
            $result['message'] = "Probleme ! Echec de l'ajout de la mise a jour !";
        }
    }

    // UPDATE ACTION - Appreciations

    if ($action == 'updateAppreciation') {
        $id = $_POST['id'];
        $min_v = $_POST['min_v'];
        $max_v = $_POST['max_v'];
        $appreciation = $_POST['appreciation'];


        $sql =  $con->query("UPDATE appreciations SET min_v='$min_v', max_v='$max_v', appreciation='$appreciation' WHERE id='$id'");

        if ($sql) {
            $result['message'] = "Appreciation mise a jour avec success !";
        } else {
            $result['error'] = true;
            $result['message'] = "Probleme ! Echec de la mise a jour !";
        }
    }

        // UPDATE ACTION - Periodes

        if ($action == 'updatePeriode') {

            $id = $_POST['id'];
            $periode = $_POST['periode'];
            $debut = $_POST['debut'];
            $fin = $_POST['fin'];
    
    
           if ($debut > $fin) {
            $result['error'] = "La date de debut doit etre inferieure ";
            $result['message'] = "La date de debut doit etre inferieure ";
        }
        else {
            $verifIntegrite = mysqli_query($con, "SELECT * FROM periodes where debut='$debut' and fin='$fin' and periode='$periode'");

            if (mysqli_num_rows($verifIntegrite) > 0) 
            {
                $result['error'] = "L'evenement existe déja !";
                $result['message'] = "L'evenement existe déja !"; 
            }
            else 
            {
                $sql = $con->query("UPDATE periodes SET debut='$debut', fin='$fin', periode='$periode'  where id='$id'"); 
         
                if ($sql) {
                    $result['error'] = false;
                    $result['message'] = "Evenement modifié avec success !";
                } else {
                    $result['error'] = true;
                    $result['message'] = "Echec de la modification de l'evenement !";
                }
            }
        
        }
        }

    // UPDATE ACTION - Cours

    if ($action == 'updateCours') {
        $id = $_POST['id'];
        $nom_cours = $_POST['nom_cours'];


        $sql =  $con->query("UPDATE cours SET nom_cours='$nom_cours' WHERE id='$id'");

        if ($sql) {
            $result['message'] = "Cours mise a jour avec success !";
        } else {
            $result['error'] = true;
            $result['message'] = "Probleme ! Echec de la mise a jour du cours!";
        }
    }

    // UPDATE ACTION - Classes

    if ($action == 'updateClasse') {
        $id = $_POST['idClasse'];
        $nomClasse = $_POST['nomClasse'];
        $idNiveau = $_POST['idNiveau'];


        $sql =  $con->query("UPDATE classes SET nomClasse='$nomClasse', idNiveau='$idNiveau' WHERE idClasse='$id'");

        if ($sql) {
            $result['message'] = "Classe mise a jour avec success !";
        } else {
            $result['error'] = true;
            $result['message'] = "Echec de la mise a jour !";
        }
    }

    // UPDATE ACTION - Coef

    if ($action == 'updateCoef') {
        $id_classe = $_POST['id_classe'];
        $id_cours = $_POST['id_cours'];
        $coef = $_POST['coef'];
        $id = $_POST['id'];


        $sql =  $con->query("UPDATE coef_cours SET id_classe='$id_classe', id_cours='$id_cours', coef='$coef' WHERE id='$id'");

        if ($sql) {
            $result['message'] = "Coefficient mise a jour avec success !";
        } else {
            $result['error'] = true;
            $result['message'] = "Echec de la mise a jour !";
        }
    }

    // UPDATE ACTION - Quantum

    if ($action == 'updateQuantum') {
        $id_classe = $_POST['idClasse'];
        $id_cours = $_POST['id_cours'];
        $quantum = $_POST['quantum'];
        $id = $_POST['id_quantum'];


        $sql =  $con->query("UPDATE quantums SET id_classe='$id_classe', id_cours='$id_cours', quantum='$quantum' WHERE id='$id'");

        if ($sql) {
            $result['message'] = "Quantum horaire mise a jour avec success !";
        } else {
            $result['error'] = true;
            $result['message'] = "Echec de la mise a jour !";
        }
    }

    // UPDATE ACTION - EDT

    if ($action == 'updateEdt') {
        $id_classe = $_POST['id_classe'];
        $id_cours = $_POST['id_cours'];
        $jour = $_POST['jour'];
        $debut_cours = $_POST['debut_cours'];
        $fin_cours = $_POST['fin_cours'];
        $matricule_prof = $_POST['matricule_prof'];
        $id = $_POST['id_edt'];


        $sql =  $con->query("UPDATE edts SET id_classe='$id_classe', id_cours='$id_cours', jour='$jour', debut_cours='$debut_cours', fin_cours='$fin_cours', matricule_prof='$matricule_prof'  WHERE id='$id'");

        if ($sql) {
            $result['message'] = "EDT mise a jour avec success !";
        } else {
            $result['error'] = true;
            $result['message'] = "Echec de la mise a jour de l'EDT!";
        }
    }

    // UPDATE ACTION - Evaluation

    if ($action == 'updateEvaluation') {
        $id_classe = $_POST['id_classe'];
        $id_cours = $_POST['id_cours'];
        $nom_evaluation = $_POST['nom_evaluation'];
        $date_evaluation = $_POST['date_evaluation'];
        $id = $_POST['id_evaluation'];
        $debut=$_POST['debut'];
        $fin=$_POST['fin'];

        $verifIntegrite = mysqli_query($con, "SELECT * FROM  evaluations where id_classe='$id_classe' and date_evaluation='$date_evaluation' and id_cours='$id_cours' and nom_evaluation='$nom_evaluation' and debut='$debut' and fin='$fin' ");


        if (mysqli_num_rows($verifIntegrite) > 0) {
            $result['error'] = "Erreur ! Cette evaluation existe deja pour la classe.";
        } else {
            $sql =  $con->query("UPDATE evaluations SET id_classe='$id_classe', id_cours='$id_cours', nom_evaluation='$nom_evaluation', date_evaluation='$date_evaluation', debut='$debut', fin='$fin' WHERE id_evaluation='$id'");

            if ($sql) {
                $result['message'] = "Evaluation mise a jour avec success !";
            } else {
                $result['error'] = true;
                $result['message'] = "Echec de la mise a jour !";
            }
        }
    }

    // UPDATE ACTION - Notes

    if ($action == 'updateNote') {
        $note = $_POST['note'];
        $id = $_POST['id'];


        $sql =  $con->query("UPDATE notes SET note='$note' where id='$id'");

        if ($sql) {
            $result['message'] = "Note mise a jour avec success !";
        } else {
            $result['error'] = true;
            $result['message'] = "Echec de la mise a jour !";
        }
    }

      // UPDATE ACTION - Presence

      if ($action == 'updatePresence') {
        $presence= $_POST['presence'];
        $date= $_POST['date'];
        $id_cours= $_POST['id_cours'];
        $id = $_POST['id'];


        $sql =  $con->query("UPDATE presences SET presence='$presence', id_cours='$id_cours', date='$date' where id='$id'");

        if ($sql) {
            $result['message'] = "Feuille de presence mise a jour avec success !";
        } else {
            $result['error'] = true;
            $result['message'] = "Echec de la mise a jour !";
        }
    }

          // UPDATE ACTION - Presence

          if ($action == 'updatePresenceEl') {
            $presence= $_POST['presence'];
            $date= $_POST['date'];
            $id = $_POST['id'];
    
    
            $sql =  $con->query("UPDATE presences_p_e SET presence='$presence' where id='$id'");
    
            if ($sql) {
                $result['message'] = "Feuille de presence mise a jour avec success !";
            } else {
                $result['error'] = true;
                $result['message'] = "Echec de la mise a jour !";
            }
        }
?>