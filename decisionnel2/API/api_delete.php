<?php

// DELETE ACTION - Professeurs

if ($action == 'deleteProf') {
    $id = $_POST['id'];

    $sql =  $con->query("DELETE FROM profs WHERE id='$id'");

    if ($sql) {
        $result['message'] = "Professeur supprimé avec success !";
    } else {
        $result['error'] = true;
        $result['message'] = "Probleme ! Echec de la suppression !!";
    }
}

// DELETE ACTION - Periodes
if ($action == 'deletePeriode') {
    $id = $_POST['id'];

    $sql =  $con->query("DELETE FROM periodes WHERE id='$id'");

    if ($sql) {
        $result['message'] = "Evenement supprimé avec success !";
    } else {
        $result['error'] = true;
        $result['message'] = "Probleme ! Echec de la suppression !!";
    }
}

// DELETE ACTION - Appreciations

if ($action == 'deleteAppreciation') {
    $id = $_POST['id'];

    $sql =  $con->query("DELETE FROM appreciations WHERE id='$id'");

    if ($sql) {
        $result['message'] = "Appreciation supprimée avec success !";
    } else {
        $result['error'] = true;
        $result['message'] = "Probleme ! Echec de la suppression !!";
    }
}

// DELETE ACTION - Cours

if ($action == 'deleteCours') {
    $id = $_POST['id'];

    $sql =  $con->query("DELETE FROM cours WHERE id='$id'");

    if ($sql) {
        $result['message'] = "Cours supprimé avec success !";
    } else {
        $result['error'] = true;
        $result['message'] = "Probleme ! Echec de la suppression !!";
    }
}

// DELETE ACTION - Classe

if ($action == 'deleteClasse') {
    $id = $_POST['idClasse'];

    $sql =  $con->query("DELETE FROM classes WHERE idClasse='$id'");

    if ($sql) {
        $result['message'] = "Classe supprimée avec success !";
    } else {
        $result['error'] = true;
        $result['message'] = "Echec de la suppression !";
    }
}

// DELETE ACTION - Classe

if ($action == 'deleteCoef') {
    $id = $_POST['id'];

    $sql =  $con->query("DELETE FROM coef_cours WHERE id='$id'");

    if ($sql) {
        $result['message'] = "Coefficient supprimée avec success !";
    } else {
        $result['error'] = true;
        $result['message'] = "Echec de la suppression du coefficient !";
    }
}

// DELETE ACTION - Evaluation

if ($action == 'deleteEvaluation') {
    $id = $_POST['id_evaluation'];

    $sql =  $con->query("DELETE FROM evaluations WHERE id_evaluation='$id'");

    if ($sql) {
        $result['message'] = "Evaluation supprimée avec success !";
    } else {
        $result['error'] = true;
        $result['message'] = "Echec de la suppression de l'evaluation!";
    }
}

// DELETE ACTION - Quantum

if ($action == 'deleteQuantum') {
    $id = $_POST['id_quantum'];

    $sql =  $con->query("DELETE FROM quantums WHERE id='$id'");

    if ($sql) {
        $result['message'] = "Quantum horaire supprimé avec success !";
    } else {
        $result['error'] = true;
        $result['message'] = "Echec de la suppression de l'evaluation!";
    }
}

 // DELETE ACTION - EDT

 if ($action == 'deleteEdt') {
    $id = $_POST['id_edt'];

    $sql =  $con->query("DELETE FROM edts WHERE id='$id'");

    if ($sql) {
        $result['message'] = "Cours supprimé avec success de l'emploi du temps!";
    } else {
        $result['error'] = true;
        $result['message'] = "Echec de la suppression du cours!";
    }
}


// DELETE ACTION - Note

if ($action == 'deleteNote') {
    $id = $_POST['id'];

    $sql =  $con->query("DELETE FROM notes WHERE id='$id'");

    if ($sql) {
        $result['message'] = "Note supprimée avec success !";
    } else {
        $result['error'] = true;
        $result['message'] = "Echec de la suppression de la note!";
    }
}


// DELETE ACTION - Note

if ($action == 'deletePresence') {
    $id = $_POST['id'];

    $sql =  $con->query("DELETE FROM presences WHERE id='$id'");

    if ($sql) {
        $result['message'] = "Presence supprimée avec success !";
    } else {
        $result['error'] = true;
        $result['message'] = "Echec de la suppression de la note!";
    }
}

// DELETE ACTION - Note

if ($action == 'deletePresenceEl') {
    $id = $_POST['id'];

    $sql =  $con->query("DELETE FROM presences_p_e WHERE id='$id'");

    if ($sql) {
        $result['message'] = "Presence supprimée avec success !";
    } else {
        $result['error'] = true;
        $result['message'] = "Echec de la suppression de la note!";
    }
}


?>