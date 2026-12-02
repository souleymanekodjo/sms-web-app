<?php

//  ------------------------ API - GET ==> Action read -------------------------------

// GET Infos Eleves

if ($action == 'getInfosEleves') {
    $sql = $con->query("SELECT 
    eleves25.prenomEleve,
    eleves25.nomEleve,
    eleves25.dateNaissanceEleve,
    eleves25.lieuN,
    eleves25.sexe,
    eleves25.matricule,
    classes2023.nom_classe,
    classes2023.idClasse,
    parents.prenomParent,
    parents.nomParent,
    parents.email,
    parents.telephone
    FROM eleves25 INNER JOIN parents ON eleves25.matricule=parents.matriculeEleve inner JOIN classes2023 ON classes2023.idClasse=eleves25.idClasse;");

    if (!$sql) {
        $result['error'] = "Impossible de lire les donnees ";
        $result['message'] = "Impossible de lire les donnees !";
    } else {
        $result['error'] = false;
        $infosEleves = [];

        while ($row = $sql->fetch_assoc()) {
            array_push($infosEleves, $row);
        }

        $result['infosEleves'] = $infosEleves;
    }
}

// GET Tarifs 

if ($action == 'getTarifs') {
    $sql = $con->query("SELECT 
classes.idClasse,
classes.code_classe,
tarifs.frais_inscription,
tarifs.mensualite_octobre,
tarifs.mensualite_juillet,
tarifs.total
FROM tarifs INNER JOIN classes ON classes.code_classe = tarifs.code_classe ORDER BY tarifs.code_classe ASC");

    if (!$sql) {
        $result['error'] = "Impossible de lire les donnees ";
        $result['message'] = "Impossible de lire les donnees !";
    } else {
        $result['error'] = false;
        $tarifs= [];

        while ($row = $sql->fetch_assoc()) {
            array_push($tarifs, $row);
        }

        $result['tarifs'] = $tarifs;
    }
}

// GET BUS

// if ($action == 'getBus') {
//     $sql = $con->query("SELECT * FROM bus ORDER BY id ASC");

//     if (!$sql) {
//         $result['error'] = "Impossible de lire les donnees ";
//         $result['message'] = "Impossible de lire les donnees !";
//     } else {
//         $result['error'] = false;
//         $bus= [];

//         while ($row = $sql->fetch_assoc()) {
//             array_push($bus, $row);
//         }

//         $result['bus'] = $bus;
//     }
// }

// GET LOCALITES

if ($action == 'getLocalites') {
    $sql = $con->query("SELECT * FROM localites ORDER BY id ASC");

    if (!$sql) {
        $result['error'] = "Impossible de lire les donnees ";
        $result['message'] = "Impossible de lire les donnees !";
    } else {
        $result['error'] = false;
        $localites = [];

        while ($row = $sql->fetch_assoc()) {
            array_push($localites, $row);
        }

        $result['localites'] = $localites;
    }
}
// GET Frais inscription

if ($action == 'getFraisInscription') {
    $sql = $con->query("SELECT * FROM `frais_inscription`");

    if (!$sql) {
        $result['error'] = "Impossible de lire les donnees ";
        $result['message'] = "Impossible de lire les donnees !";
    } else {
        $result['error'] = false;
        $fraisInscription= [];

        while ($row = $sql->fetch_assoc()) {
            array_push($fraisInscription, $row);
        }

        $result['fraisInscription'] = $fraisInscription;
    }
}

// GET Frequence paiements

if ($action == 'getFrequencePaiements') {
    $sql = $con->query("SELECT * FROM `frequences_paiements`");

    if (!$sql) {
        $result['error'] = "Impossible de lire les donnees ";
        $result['message'] = "Impossible de lire les donnees !";
    } else {
        $result['error'] = false;
        $frequencePaiements= [];

        while ($row = $sql->fetch_assoc()) {
            array_push($frequencePaiements, $row);
        }

        $result['frequencePaiements'] = $frequencePaiements;
    }
}

// Parents

if ($action == 'getParents') {
    $sql = $con->query("SELECT 
    DISTINCTROW
    parents.prenomParent,
    parents.nomParent,
    parents.matriculeParent,
    parents.telephone,
    parents.email,
    eleves23.matricule as matriculeEleve,
    eleves23.idClasse,
    eleves23.prenomEleve,
    eleves23.nomEleve,
    classes.code_classe,
    classes.nom_classe,
    ref_classes.niveau
    FROM `parents` INNER JOIN eleves23 ON parents.matriculeEleve=eleves23.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse INNER JOIN ref_classes ON ref_classes.code_classe=classes.code_classe where eleves23.anneeScolaire='$anneeScoalaire';");

    if (!$sql) {
        $result['error'] = "Impossible de lire les donnees ";
        $result['message'] = "Impossible de lire les donnees !";
    } else {
        $result['error'] = false;
        $parents= [];

        while ($row = $sql->fetch_assoc()) {
            array_push($parents, $row);
        }

        $result['parents'] = $parents;
    }
}

// Type destinataire

if ($action == 'getTypeDestinataire') {
    $sql = $con->query("SELECT * FROM `type_destinataire`");

    if (!$sql) {
        $result['error'] = "Impossible de lire les donnees ";
        $result['message'] = "Impossible de lire les donnees !";
    } else {
        $result['error'] = false;
        $type_destinataire= [];

        while ($row = $sql->fetch_assoc()) {
            array_push($type_destinataire, $row);
        }

        $result['type_destinataire'] = $type_destinataire;
    }
}

// Mois de facturation

if ($action == 'getMoisFacturation') {
    $sql = $con->query("SELECT DISTINCT mois FROM `facturation_ouverture`");

    if (!$sql) {
        $result['error'] = "Impossible de lire les donnees ";
        $result['message'] = "Impossible de lire les donnees !";
    } else {
        $result['error'] = false;
        $mois= [];

        while ($row = $sql->fetch_assoc()) {
            array_push($mois, $row);
        }

        $result['mois'] = $mois;
    }
}
// Mois de facturation

if ($action == 'getMoisFacturationEncours') {
$sql = $con->query("SELECT DISTINCT mois FROM `facturation_mois_encours`");

if (!$sql) {
    $result['error'] = "Impossible de lire les donnees ";
    $result['message'] = "Impossible de lire les donnees !";
} else {
    $result['error'] = false;
    $mois= [];

    while ($row = $sql->fetch_assoc()) {
        array_push($mois, $row);
    }

    $result['mois'] = $mois;
}
}

// GET Frais de scolarite

if ($action == 'getFraisScolarite') {
    $sql = $con->query("SELECT * FROM `frais_scolarite`");

    if (!$sql) {
        $result['error'] = "Impossible de lire les donnees ";
        $result['message'] = "Impossible de lire les donnees !";
    } else {
        $result['error'] = false;
        $fraisScolarite= [];

        while ($row = $sql->fetch_assoc()) {
            array_push($fraisScolarite, $row);
        }

        $result['fraisScolarite'] = $fraisScolarite;
    }
}

// GET Frais de service

if ($action == 'getFraisService') {
    $sql = $con->query("SELECT * FROM `frais_service`");

    if (!$sql) {
        $result['error'] = "Impossible de lire les donnees ";
        $result['message'] = "Impossible de lire les donnees !";
    } else {
        $result['error'] = false;
        $fraisService= [];

        while ($row = $sql->fetch_assoc()) {
            array_push($fraisService, $row);
        }

        $result['fraisService'] = $fraisService;
    }
}
// GET Frais de cantine

if ($action == 'getFraisCantine') {
    $sql = $con->query("SELECT * FROM `frais_cantine`");

    if (!$sql) {
        $result['error'] = "Impossible de lire les donnees ";
        $result['message'] = "Impossible de lire les donnees !";
    } else {
        $result['error'] = false;
        $fraisCantine= [];

        while ($row = $sql->fetch_assoc()) {
            array_push($fraisCantine, $row);
        }

        $result['fraisCantine'] = $fraisCantine;
    }
}

// GET Frais de transport

if ($action == 'getFraisTransport') {
    $sql = $con->query("SELECT * FROM `frais_transport`");

    if (!$sql) {
        $result['error'] = "Impossible de lire les donnees ";
        $result['message'] = "Impossible de lire les donnees !";
    } else {
        $result['error'] = false;
        $fraisTransport= [];

        while ($row = $sql->fetch_assoc()) {
            array_push($fraisTransport, $row);
        }

        $result['fraisTransport'] = $fraisTransport;
    }
}
// UPDATE tarifs2023 SET type='Polo et Short' where type='polo_short'
// GET Tarifs Tenues

if ($action == 'getTarifsTenues') {
    
    $sql = $con->query("SELECT * FROM `frais_tenue`");

    if (!$sql) {
        $result['error'] = "Impossible de lire les donnees ";
        $result['message'] = "Impossible de lire les donnees !";
    } else {
        $result['error'] = false;
        $tarifsTenues= [];

        while ($row = $sql->fetch_assoc()) {
            array_push($tarifsTenues, $row);
        }

        $result['tarifsTenues'] = $tarifsTenues;
    }
}

// READ ACTION - Professeurs

    if ($action == 'readProf') {
        $sql = $con->query("SELECT * FROM profs	ORDER BY id DESC");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $profs = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($profs, $row);
            }
            $result['profs'] = $profs;
        }
    }

// READ ACTION - Enseignants

if ($action == 'readEnseignants') {
    $sql = $con->query("SELECT * FROM profs	 WHERE matiere='Enseignant' ORDER BY id DESC");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $enseignants = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($enseignants, $row);
            }

            $result['enseignants'] = $enseignants;
        }
}

    // READ ACTION - Cours - table cours

    if ($action == 'readCoursAll') {
        $sql = $con->query("SELECT * FROM cours order by id desc");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $cours = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($cours, $row);
            }

            $result['cours'] = $cours;
        }
    }

    // READ ACTION - Cours par classe

    if ($action == 'readCours') {
        $sql = $con->query("SELECT affectation_profs.id_classe, affectation_profs.id_cours, cours.nom_cours, affectation_profs.matriculeProf FROM cours INNER JOIN affectation_profs ON cours.id_cours=affectation_profs.id_cours");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $cours = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($cours, $row);
            }

            $result['cours'] = $cours;
        }
    }

        // READ ACTION - Cours distinct

        if ($action == 'readCoursD') {
            $sql = $con->query("SELECT * FROM cours order by id desc");
    
            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $cours = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($cours, $row);
                }
    
                $result['cours'] = $cours;
            }
        }

      // READ ACTION - PERIODES

      if ($action == 'readPeriodes') {
        $sql = $con->query("SELECT * FROM periodes order by id desc");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $periodes = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($periodes, $row);
            }

            $result['periodes'] = $periodes;
        }
    }

          // READ ACTION - PERIODES

          if ($action == 'getNiveaux') {
            $sql = $con->query("SELECT * FROM niveau");
    
            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $niveaux = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($niveaux, $row);
                }
    
                $result['niveaux'] = $niveaux;
            }
        }

    // READ ACTION - Cours par classe 

    if ($action == 'readCoursByClasse') {

        $id_classe = $_POST['id_classe'];

        $sql = $con->query("SELECT * FROM cours inner join affectation_profs on cours.id_cours=affectation_profs.id_cours where affectation_profs.id_classe='$id_classe'");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $cours = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($cours, $row);
            }

            $result['cours'] = $cours;
        }
    }


    // READ ACTION - Classe

    if ($action == 'readClasse') {
        $sql = $con->query("SELECT * FROM classes WHERE idNiveau IN ('3', '4')");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $classes = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($classes, $row);
            }

            $result['classes'] = $classes;
        }
    }

    // READ ACTION - Ref Classe

    if ($action == 'getRefClasses') {
        $sql = $con->query("SELECT * FROM ref_classes order by code_classe ASC");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $ref_classes = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($ref_classes, $row);
            }

            $result['ref_classes'] = $ref_classes;
        }
    }


    // READ ACTION - Classe

    if ($action == 'readClasseSe') {
        $sql = $con->query("SELECT * FROM classes WHERE idNiveau=4");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $classes = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($classes, $row);
            }

            $result['classes'] = $classes;
        }
    }

      // READ ACTION - Classe

      if ($action == 'readClasseMo') {
        $sql = $con->query("SELECT * FROM classes WHERE idNiveau=3");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $classes = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($classes, $row);
            }

            $result['classes'] = $classes;
        }
    }

     // READ ACTION - Classe

     if ($action == 'readClasseEl') {
        $sql = $con->query("SELECT * FROM classes WHERE idNiveau=2");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $classes = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($classes, $row);
            }

            $result['classes'] = $classes;
        }
    }

        // READ ACTION - Classe

        if ($action == 'readClassePr') {
            $sql = $con->query("SELECT * FROM classes WHERE idNiveau=1");
    
            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $classes = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($classes, $row);
                }
    
                $result['classes'] = $classes;
            }
        }

     // READ ACTION - Toutes les classes

     if ($action == 'getAllClasses') {
        $sql = $con->query("SELECT * FROM classes order by idClasse ASC");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $classes = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($classes, $row);
            }

            $result['classes'] = $classes;
        }
    }
    if ($action == 'getAllClasses2024') {
        $sql = $con->query("SELECT * FROM classes order by idClasse ASC");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $classes_2024 = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($classes_2024, $row);
            }

            $result['classes_2024'] = $classes_2024;
        }
    }

    // if ($action == 'getPreviousClasses') {
    //     $sql = $con->query("SELECT * FROM classes2023 order by idClasse ASC");

    //     if (!$sql) {
    //         $result['error'] = "Impossible de lire les donnees ";
    //         $result['message'] = "Impossible de lire les donnees !";
    //     } else {
    //         $result['error'] = false;
    //         $previousClasses = [];

    //         while ($row = $sql->fetch_assoc()) {
    //             array_push($previousClasses, $row);
    //         }

    //         $result['previousClasses'] = $previousClasses;
    //     }
    // }

      // READ ACTION - Bulletins initiaux

      if ($action == 'readBulletinsInit') {
        $sql = $con->query("SELECT 
                            bulletins_init.id as id, 
                            bulletins_init.semestre, 
                            bulletins_init.matricule, 
                            bulletins_init.id_classe, 
                            bulletins_init.id_cours, 
                            bulletins_init.note_cc1, 
                            bulletins_init.note_cc2, 
                            bulletins_init.note_exam, 
                            bulletins_init.coef, 
                            bulletins_init.moyenne, 
                            bulletins_init.moyenne_p, 
                            bulletins_init.rangMatiere, 
                            bulletins_init.appreciation, 
                            eleves22.prenomEleve, 
                            eleves22.nomEleve, 
                            eleves22.sexe, 
                            eleves22.dateNaissanceEleve, 
                            eleves22.lieuN, 
                            classes.nomClasse, 
                            cours.nom_cours
                            FROM bulletins_init 
                            INNER JOIN eleves22 ON eleves22.matricule=bulletins_init.matricule 
                            INNER JOIN classes ON bulletins_init.id_classe=classes.idClasse 
                            INNER JOIN cours ON cours.id_cours=bulletins_init.id_cours
                        ");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $bulletinsInit = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($bulletinsInit, $row);
            }

            $result['bulletinsInit'] = $bulletinsInit;
        }
    }

    // READ ACTION - Bulletins Gen

    if ($action == 'readBulletinsGen') {
        $sql = $con->query("SELECT * FROM bulletins_gen");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $bulletinsGen = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($bulletinsGen, $row);
            }

            $result['bulletinsGen'] = $bulletinsGen;
        }
    }


     // READ ACTION - Emargements

     if ($action == 'readEmargements') {
        $sql = $con->query("SELECT DISTINCT emargements.id as id, emargements.matriculeProf, emargements.id_classe, emargements.id_cours,emargements.date, emargements.duree, profs.prenom, profs.nom, classes.nomClasse, cours.nom_cours FROM emargements INNER JOIN affectation_profs ON emargements.matriculeProf=affectation_profs.matriculeProf INNER JOIN profs ON affectation_profs.matriculeProf=profs.matriculeProf INNER JOIN classes ON classes.idClasse=emargements.id_classe INNER JOIN cours ON cours.id_cours=emargements.id_cours ORDER BY id DESC");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $emargements = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($emargements, $row);
            }

            $result['emargements'] = $emargements;
        }
    }



     // READ ACTION - Emargements Enseignants

     if ($action == 'readEmargementsEnseignants') {
        $sql = $con->query("SELECT DISTINCT emargements_enseignants.id as id, emargements_enseignants.matriculeProf, emargements_enseignants.id_classe,emargements_enseignants.date, emargements_enseignants.duree, profs.prenom, profs.nom, classes.nomClasse FROM emargements_enseignants INNER JOIN affectation_profs ON emargements_enseignants.matriculeProf=affectation_profs.matriculeProf INNER JOIN profs ON affectation_profs.matriculeProf=profs.matriculeProf INNER JOIN classes ON classes.idClasse=emargements_enseignants.id_classe ORDER BY id DESC");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $emargementsEnseignants = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($emargementsEnseignants, $row);
            }

            $result['emargementsEnseignants'] = $emargementsEnseignants;
        }
    }

     // READ ACTION - Param bulletins CC1

     if ($action == 'readParamCc1') {
        $sql = $con->query("SELECT param_bulletins.id as id, classes.nomClasse, classes.idClasse, cours.id_cours, cours.nom_cours,  param_bulletins.cc1, evaluations.nom_evaluation FROM param_bulletins INNER JOIN evaluations ON param_bulletins.cc1=evaluations.id_evaluation INNER JOIN classes ON classes.idClasse=param_bulletins.id_classe INNER JOIN cours ON cours.id_cours=param_bulletins.id_cours");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $paramCc1 = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($paramCc1, $row);
            }

            $result['paramCc1'] = $paramCc1;
        }
    }

    // READ ACTION - Param bulletins CC2

    if ($action == 'readParamCc2') {
        $sql = $con->query("SELECT param_bulletins.id as id, classes.nomClasse, classes.idClasse, cours.id_cours, cours.nom_cours,  param_bulletins.cc2, evaluations.nom_evaluation FROM param_bulletins INNER JOIN evaluations ON param_bulletins.cc2=evaluations.id_evaluation INNER JOIN classes ON classes.idClasse=param_bulletins.id_classe INNER JOIN cours ON cours.id_cours=param_bulletins.id_cours");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $paramCc2 = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($paramCc2, $row);
            }

            $result['paramCc2'] = $paramCc2;
        }
    }

        // READ ACTION - Frequence bulletins

        if ($action == 'readFrequences') {
            $sql = $con->query("SELECT * FROM frequence_bulletin order by id desc");
    
            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $frequences = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($frequences, $row);
                }
    
                $result['frequences'] = $frequences;
            }
        }

           // READ ACTION - Notes CC1

           if ($action == 'readNotesCc1') {
            $sql = $con->query("SELECT param_bulletins.id as id, param_bulletins.id_classe, param_bulletins.id_cours, param_bulletins.cc1, cours.nom_cours, classes.nomClasse, notes.matricule_eleve, eleves22.prenomEleve, eleves22.nomEleve, evaluations.nom_evaluation, notes.note as notecc1, param_bulletins.semestre FROM param_bulletins INNER JOIN classes ON param_bulletins.id_classe=classes.idClasse INNER JOIN cours ON cours.id_cours=param_bulletins.id_cours INNER JOIN notes ON notes.id_evaluation=param_bulletins.cc1 INNER JOIN evaluations ON evaluations.id_evaluation=notes.id_evaluation inner JOIN eleves22 ON eleves22.matricule=notes.matricule_eleve");
    
            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $notesCc1 = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($notesCc1, $row);
                }
    
                $result['notesCc1'] = $notesCc1;
            }
        }

         // READ ACTION - Evals CC1

         if ($action == 'readEvalsCc1') {
            $sql = $con->query("SELECT param_bulletins.id as id, param_bulletins.id_classe, param_bulletins.id_cours, param_bulletins.cc1, cours.nom_cours, classes.nomClasse, evaluations.nom_evaluation, param_bulletins.semestre, coef_cours.coef FROM param_bulletins INNER JOIN classes ON param_bulletins.id_classe=classes.idClasse INNER JOIN cours ON cours.id_cours=param_bulletins.id_cours INNER JOIN evaluations ON evaluations.id_evaluation=param_bulletins.cc1 INNER JOIN coef_cours ON coef_cours.id_cours=param_bulletins.id_cours");
    
            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $evalsCc1 = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($evalsCc1, $row);
                }
    
                $result['evalsCc1'] = $evalsCc1;
            }
        }

        // READ ACTION - Evals CC2

        if ($action == 'readEvalsCc2') {
            $sql = $con->query("SELECT param_bulletins.id as id, param_bulletins.id_classe, param_bulletins.id_cours, param_bulletins.cc2, cours.nom_cours, classes.nomClasse, evaluations.nom_evaluation, param_bulletins.semestre FROM param_bulletins INNER JOIN classes ON param_bulletins.id_classe=classes.idClasse INNER JOIN cours ON cours.id_cours=param_bulletins.id_cours INNER JOIN evaluations ON evaluations.id_evaluation=param_bulletins.cc2");
    
            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $evalsCc2 = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($evalsCc2, $row);
                }
    
                $result['evalsCc2'] = $evalsCc2;
            }
        }

           // READ ACTION - Appreciations

           if ($action == 'readAppreciations') {
            $sql = $con->query("SELECT * FROM appreciations order by id desc");
    
            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $appreciations = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($appreciations, $row);
                }
    
                $result['appreciations'] = $appreciations;
            }
        }

        // READ ACTION - Evals Exam

        if ($action == 'readEvalsExam') {
            $sql = $con->query("SELECT param_bulletins.id as id, param_bulletins.id_classe, param_bulletins.id_cours, param_bulletins.exam, cours.nom_cours, classes.nomClasse, evaluations.nom_evaluation, param_bulletins.semestre FROM param_bulletins INNER JOIN classes ON param_bulletins.id_classe=classes.idClasse INNER JOIN cours ON cours.id_cours=param_bulletins.id_cours INNER JOIN evaluations ON evaluations.id_evaluation=param_bulletins.exam");
    
            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $evalsExam = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($evalsExam, $row);
                }
    
                $result['evalsExam'] = $evalsExam;
            }
        }

         // READ ACTION - Notes CC2

         if ($action == 'readNotesCc2') {
            $sql = $con->query("SELECT param_bulletins.id as id, param_bulletins.id_classe, param_bulletins.id_cours, param_bulletins.cc2, cours.nom_cours, classes.nomClasse, notes.matricule_eleve, eleves22.prenomEleve, eleves22.nomEleve, evaluations.nom_evaluation, notes.note as notecc2, param_bulletins.semestre FROM param_bulletins INNER JOIN classes ON param_bulletins.id_classe=classes.idClasse INNER JOIN cours ON cours.id_cours=param_bulletins.id_cours INNER JOIN notes ON notes.id_evaluation=param_bulletins.cc2 INNER JOIN evaluations ON evaluations.id_evaluation=notes.id_evaluation inner JOIN eleves22 ON eleves22.matricule=notes.matricule_eleve");
    
            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $notesCc2 = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($notesCc2, $row);
                }
    
                $result['notesCc2'] = $notesCc2;
            }
        }

         // READ ACTION - Notes Exam

         if ($action == 'readNotesExam') {
                $sql = $con->query("SELECT param_bulletins.id as id, param_bulletins.id_classe, param_bulletins.id_cours, param_bulletins.exam, cours.nom_cours, classes.nomClasse, notes.matricule_eleve, eleves22.prenomEleve, eleves22.nomEleve, evaluations.nom_evaluation, notes.note as noteexam, param_bulletins.semestre FROM param_bulletins INNER JOIN classes ON param_bulletins.id_classe=classes.idClasse INNER JOIN cours ON cours.id_cours=param_bulletins.id_cours INNER JOIN notes ON notes.id_evaluation=param_bulletins.exam INNER JOIN evaluations ON evaluations.id_evaluation=notes.id_evaluation inner JOIN eleves22 ON eleves22.matricule=notes.matricule_eleve");

            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $notesExam = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($notesExam, $row);
                }
    
                $result['notesExam'] = $notesExam;
            }
        }

     // READ ACTION - Param bulletins Exam

     if ($action == 'readParamExam') {
        $sql = $con->query("SELECT param_bulletins.id as id, classes.nomClasse, classes.idClasse, cours.id_cours, cours.nom_cours,  param_bulletins.exam, evaluations.nom_evaluation FROM param_bulletins INNER JOIN evaluations ON param_bulletins.exam=evaluations.id_evaluation INNER JOIN classes ON classes.idClasse=param_bulletins.id_classe INNER JOIN cours ON cours.id_cours=param_bulletins.id_cours");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $paramExam = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($paramExam, $row);
            }

            $result['paramExam'] = $paramExam;
        }
    }


     // READ ACTION - Classe affectées

     if ($action == 'readClasseAff') {
        $sql = $con->query("SELECT * FROM classes INNER JOIN affectation_profs ON affectation_profs.id_classe=classes.idClasse WHERE classes.idNiveau IN ('3', '4')");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $classes = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($classes, $row);
            }

            $result['classes'] = $classes;
        }
    }

      // READ ACTION - Classe affectées

      if ($action == 'readClasses') {
        $sql = $con->query("SELECT * FROM classes order by idClasse ASC");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $classes = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($classes, $row);
            }

            $result['classes'] = $classes;
        }
    }

    // READ ACTION - Coef

    if ($action == 'readCoef') {
        $sql = $con->query("SELECT coef_cours.id_cours, coef_cours.id_classe, classes.nomClasse, coef_cours.coef, cours.nom_cours, coef_cours.id FROM coef_cours INNER JOIN cours ON cours.id_cours=coef_cours.id_cours INNER JOIN classes ON classes.idClasse=coef_cours.id_classe order by coef_cours.id desc");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $coefs = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($coefs, $row);
            }

            $result['coefs'] = $coefs;
        }
    }

    // READ ACTION - Moyennes des classes

    if ($action == 'readMoyennesClasse') {
        $sql = $con->query("SELECT id_classe, ROUND(AVG(moyenne_gen),2) as moyenne_classe FROM bulletins_gen GROUP BY id_classe");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $moyennesClasse = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($moyennesClasse, $row);
            }

            $result['moyennesClasse'] = $moyennesClasse;
        }
    }

        // READ ACTION - Cumule absences

        if ($action == 'readCumuleAbsences') {
            $sql = $con->query("SELECT  
            matricule,
            COUNT(presence) as cumule_absence
            FROM presences 
            WHERE presence='Absent'
            GROUP BY matricule
            ");
    
            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $cumuleAbsences = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($cumuleAbsences, $row);
                }
    
                $result['cumuleAbsences'] = $cumuleAbsences;
            }
        }

                // READ ACTION - Cumule absences avec nb heures

                if ($action == 'readCumuleAbsencesHeures') {
                    $sql = $con->query("SELECT  
                    presences.matricule,
                    SUM(emargements.duree) as cumule_absence
                    FROM presences 
                    INNER JOIN emargements ON presences.date=emargements.date 
                    AND presences.id_classe=emargements.id_classe 
                    AND presences.id_cours=emargements.id_cours
                    WHERE presences.presence='Absent'
                    GROUP BY presences.matricule
                    ");
            
                    if (!$sql) {
                        $result['error'] = "Impossible de lire les donnees ";
                        $result['message'] = "Impossible de lire les donnees !";
                    } else {
                        $result['error'] = false;
                        $cumuleAbsences = [];
            
                        while ($row = $sql->fetch_assoc()) {
                            array_push($cumuleAbsences, $row);
                        }
            
                        $result['cumuleAbsences'] = $cumuleAbsences;
                    }
                }

         // READ ACTION - Nb Retards

         if ($action == 'readNbRetards') {
            $sql = $con->query("SELECT  
            matricule,
            COUNT(presence) as nb_retard
            FROM presences 
            WHERE presence='Retard'
            GROUP BY matricule");
    
            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $nbRetards = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($nbRetards, $row);
                }
    
                $result['nbRetards'] = $nbRetards ;
            }
        }

    // READ ACTION - Coef

    if ($action == 'readAllCoef') {
        $sql = $con->query("SELECT * FROM coef_cours");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $coefs = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($coefs, $row);
            }

            $result['coefs'] = $coefs;
        }
    }

    // READ ACTION - Jours

    if ($action == 'readJours') {
        $sql = $con->query("SELECT * FROM jours");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $jours = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($jours, $row);
            }

            $result['jours'] = $jours;
        }
    }

        // READ ACTION - Montants dus

        if ($action == 'getMontantsDus') {
            $sql = $con->query("SELECT * FROM paiements_mensuel_dus");
    
            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $montantsDus = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($montantsDus, $row);
                }
    
                $result['montantsDus'] = $montantsDus;
            }
        }

               // READ ACTION - Montants dus Anticipe

               if ($action == 'getMontantsDusAnticipe') {
                $sql = $con->query("SELECT * FROM paiements_mensuel_dus_anticipe");
        
                if (!$sql) {
                    $result['error'] = "Impossible de lire les donnees ";
                    $result['message'] = "Impossible de lire les donnees !";
                } else {
                    $result['error'] = false;
                    $MontantsDusAnticipe = [];
        
                    while ($row = $sql->fetch_assoc()) {
                        array_push($MontantsDusAnticipe, $row);
                    }
        
                    $result['MontantsDusAnticipe'] = $MontantsDusAnticipe;
                }
            }

              // READ ACTION - Montants Payé

              if ($action == 'getMontantsPayes') {
                $sql = $con->query("SELECT * FROM paiements_mensuel_encaisses");
        
                if (!$sql) {
                    $result['error'] = "Impossible de lire les donnees ";
                    $result['message'] = "Impossible de lire les donnees !";
                } else {
                    $result['error'] = false;
                    $montantsMensuelPayes = [];
        
                    while ($row = $sql->fetch_assoc()) {
                        array_push($montantsMensuelPayes, $row);
                    }
        
                    $result['montantsMensuelPayes'] = $montantsMensuelPayes;
                }
            }

              // READ ACTION - Mois Facturation

              if ($action == 'getMoisFacturation') {
                $sql = $con->query("SELECT distinct mois FROM paiements_mensuel_dus");
        
                if (!$sql) {
                    $result['error'] = "Impossible de lire les donnees ";
                    $result['message'] = "Impossible de lire les donnees !";
                } else {
                    $result['error'] = false;
                    $moisFacturation = [];
        
                    while ($row = $sql->fetch_assoc()) {
                        array_push($moisFacturation, $row);
                    }
        
                    $result['moisFacturation'] = $moisFacturation;
                }
            }

              // READ ACTION - Mois Facturation

              if ($action == 'getMoisFacturation2') {
                $sql = $con->query("SELECT DISTINCT mois_facturation FROM `factures_eleves`");
        
                if (!$sql) {
                    $result['error'] = "Impossible de lire les donnees ";
                    $result['message'] = "Impossible de lire les donnees !";
                } else {
                    $result['error'] = false;
                    $moisFacturation = [];
        
                    while ($row = $sql->fetch_assoc()) {
                        array_push($moisFacturation, $row);
                    }
        
                    $result['moisFacturation'] = $moisFacturation;
                }
            }
            
                 if ($action == 'getMoisFacturationEncours') {
                $sql = $con->query("SELECT distinct mois FROM paiements_mensuel_dus");
        
                if (!$sql) {
                    $result['error'] = "Impossible de lire les donnees ";
                    $result['message'] = "Impossible de lire les donnees !";
                } else {
                    $result['error'] = false;
                    $moisFacturation = [];
        
                    while ($row = $sql->fetch_assoc()) {
                        array_push($moisFacturation, $row);
                    }
        
                    $result['moisFacturation'] = $moisFacturation;
                }
            }


             // READ ACTION - Mois Facturation Anticipe

             if ($action == 'getMoisAnticipe') {
                $sql = $con->query("SELECT distinct mois FROM paiements_mensuel_dus_anticipe");
        
                if (!$sql) {
                    $result['error'] = "Impossible de lire les donnees ";
                    $result['message'] = "Impossible de lire les donnees !";
                } else {
                    $result['error'] = false;
                    $moisFacturation = [];
        
                    while ($row = $sql->fetch_assoc()) {
                        array_push($moisFacturation, $row);
                    }
        
                    $result['moisFacturation'] = $moisFacturation;
                }
            }

    // READ ACTION - Heures

    if ($action == 'readHeures') {
        $sql = $con->query("SELECT * FROM heures");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $heures = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($heures, $row);
            }

            $result['heures'] = $heures;
        }
    }

     // READ ACTION - Profs

     if ($action == 'readProfs') {
        $sql = $con->query("SELECT * FROM profs ORDER BY id DESC");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $profs = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($profs, $row);
            }

            $result['profs'] = $profs;
        }
    }
     // READ ACTION - Affectation Profs

     if ($action == 'readAffectationProfs') {
        $sql = $con->query("SELECT profs.matriculeProf, affectation_profs.id_classe, affectation_profs.id_cours, profs.prenom, profs.nom FROM profs INNER JOIN affectation_profs ON profs.matriculeProf=affectation_profs.matriculeProf");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $affectationProfs = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($affectationProfs, $row);
            }

            $result['affectationProfs'] = $affectationProfs;
        }
    }

     // READ ACTION - Evaluation
    if ($action == 'readEvaluation') {
        $sql = $con->query("SELECT evaluations.id_evaluation,evaluations.nom_evaluation, evaluations.id_cours, evaluations.id_classe,evaluations.date_evaluation, evaluations.debut, evaluations.fin, classes.nomClasse, cours.nom_cours FROM evaluations INNER JOIN classes ON evaluations.id_classe=classes.idClasse INNER JOIN cours on cours.id_cours=evaluations.id_cours order by evaluations.id desc");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $evaluations = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($evaluations, $row);
            }

            $result['evaluations'] = $evaluations;
        }
    }

    // READ ACTION - EDT

    if ($action == 'readEdt') {
        $sql = $con->query("SELECT edts.id as id_edt, edts.id_classe, edts.id_cours, edts.matricule_prof, edts.jour, edts.debut_cours, edts.fin_cours, classes.nomClasse,cours.nom_cours, profs.prenom, profs.nom FROM edts INNER JOIN classes ON classes.idClasse=edts.id_classe INNER JOIN cours ON cours.id_cours=edts.id_cours INNER JOIN profs ON profs.matriculeProf=matricule_prof order by edts.id desc");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $edts = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($edts, $row);
            }

            $result['edts'] = $edts;
        }
    }

    // READ ACTION - Notes

    if ($action == 'readNote') {
        $sql = $con->query("SELECT notes.id as id, classes.nomClasse, classes.idClasse, eleves22.matricule, eleves22.prenomEleve, eleves22.nomEleve, cours.nom_cours, cours.id_cours, evaluations.id_evaluation, evaluations.nom_evaluation, evaluations.date_evaluation, notes.note FROM notes INNER JOIN classes ON classes.idClasse=notes.id_classe INNER JOIN cours ON cours.id_cours=notes.id_cours INNER JOIN eleves22 ON eleves22.matricule=notes.matricule_eleve INNER JOIN evaluations ON evaluations.id_evaluation=notes.id_evaluation");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $notes = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($notes, $row);
            }

            $result['notes'] = $notes;
        }
    }

      // READ ACTION - Presences

      if ($action == 'readPresence') {
        $sql = $con->query("SELECT * FROM presences");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $presences = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($presences, $row);
            }

            $result['presences'] = $presences;
        }
    }

      // READ ACTION - Presences

      if ($action == 'readPresenceP') {
        $sql = $con->query("SELECT presences.id as id, presences.matricule, presences.id_classe, presences.id_cours, presences.date, presences.presence, eleves22.prenomEleve, cours.nom_cours, eleves22.nomEleve, classes.nomClasse FROM presences INNER JOIN eleves22 ON presences.matricule=eleves22.matricule INNER JOIN classes ON eleves22.idClasse=classes.idClasse INNER JOIN cours ON presences.id_cours=cours.id_cours");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $presences = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($presences, $row);
            }

            $result['presences'] = $presences;
        }
    }

          // READ ACTION - Presences

          if ($action == 'readPresenceEl') {
            $sql = $con->query("SELECT presences_p_e.id as id, presences_p_e.matricule, presences_p_e.id_classe, presences_p_e.date, presences_p_e.presence, eleves22.prenomEleve, eleves22.nomEleve, classes.nomClasse FROM presences_p_e INNER JOIN eleves22 ON presences_p_e.matricule=eleves22.matricule INNER JOIN classes ON eleves22.idClasse=classes.idClasse");
    
            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $presences = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($presences, $row);
                }
    
                $result['presences'] = $presences;
            }
        }

    // READ ACTION - Eleves

    if ($action == 'readEleves') {
        $sql = $con->query("SELECT matricule, prenomEleve, nomEleve, classes.idClasse FROM eleves22 INNER JOIN classes ON classes.idClasse=eleves22.idClasse WHERE eleves22.anneeScolaire='2021-2022' and classes.idNiveau in ('3', '4')");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $eleves = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($eleves, $row);
            }

            $result['eleves'] = $eleves;
        }
    }
       // READ ACTION - Eleves

       if ($action == 'readElevesPr') {
        $sql = $con->query("SELECT matricule, prenomEleve, nomEleve, classes.idClasse FROM eleves22 INNER JOIN classes ON classes.idClasse=eleves22.idClasse WHERE eleves22.anneeScolaire='2021-2022' and classes.idNiveau=1");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $eleves = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($eleves, $row);
            }

            $result['eleves'] = $eleves;
        }
    }

        // READ ACTION - Eleves

        if ($action == 'getAllEleves') {
            $sql = $con->query("SELECT * FROM eleves22 where anneeScolaire='2021-2022'");
    
            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $eleves = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($eleves, $row);
                }
    
                $result['eleves'] = $eleves;
            }
        }

                // READ ACTION - Eleves 2023

                if ($action == 'getAllEleves2023') {
                    $sql = $con->query("SELECT * FROM eleves23 where anneeScolaire='$anneeScoalaire'");
            
                    if (!$sql) {
                        $result['error'] = "Impossible de lire les donnees ";
                        $result['message'] = "Impossible de lire les donnees !";
                    } else {
                        $result['error'] = false;
                        $eleves_2023 = [];
            
                        while ($row = $sql->fetch_assoc()) {
                            array_push($eleves_2023, $row);
                        }
            
                        $result['eleves_2023'] = $eleves_2023;
                    }
                }
                // READ ACTION - Eleves 2023
                if ($action == 'getAllEleves2024') {
                    $sql = $con->query("SELECT * FROM eleves25 where anneeScolaire='2022-2023'");
            
                    if (!$sql) {
                        $result['error'] = "Impossible de lire les donnees ";
                        $result['message'] = "Impossible de lire les donnees !";
                    } else {
                        $result['error'] = false;
                        $eleves = [];
            
                        while ($row = $sql->fetch_assoc()) {
                            array_push($eleves, $row);
                        }
            
                        $result['eleves'] = $eleves;
                    }

                }
                // READ ACTION - ELeves 2024
                // READ ACTION - Eleves 2023
                if ($action == 'getAllEleves2025') {
                    $sql = $con->query("SELECT * FROM eleves25 where anneeScolaire='2023-2024'");

                    if (!$sql) {
                        $result['error'] = "Impossible de lire les donnees ";
                        $result['message'] = "Impossible de lire les donnees !";
                    } else {
                        $result['error'] = false;
                        $eleves = [];

                        while ($row = $sql->fetch_assoc()) {
                            array_push($eleves, $row);
                        }

                        $result['eleves'] = $eleves;
                    }

                }


        
        // READ ACTION - Eleves 2022

        if ($action == 'getAllEleves2022') {
            $sql = $con->query("SELECT * FROM eleves23 where anneeScolaire='2021-2022'");
    
            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $eleves = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($eleves, $row);
                }
    
                $result['eleves'] = $eleves;
            }
        }

        // READ ACTION - Nombre d'eleves

        if ($action == 'readNbEleves') {
            $sql = $con->query("SELECT idClasse, COUNT(idClasse) as nbEleves FROM eleves22 GROUP BY idClasse");
    
            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $nbEleves = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($nbEleves, $row);
                }
    
                $result['nbEleves'] = $nbEleves;
            }
        }

        // READ ACTION - Eleves

        if ($action == 'readEleves2') {
            $sql = $con->query("SELECT eleves22.matricule, eleves22.prenomEleve, eleves22.nomEleve, classes.idClasse FROM eleves22 INNER JOIN classes ON classes.idClasse=eleves22.idClasse WHERE classes.idNiveau in ('3', '4') and eleves22.anneeScolaire='2021-2022'");
    
            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $eleves = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($eleves, $row);
                }
    
                $result['eleves'] = $eleves;
            }
        }

         // READ ACTION - Eleves

         if ($action == 'readElevesEl') {
            $sql = $con->query("SELECT eleves22.matricule, eleves22.prenomEleve, eleves22.nomEleve, classes.idClasse FROM eleves22 INNER JOIN classes ON classes.idClasse=eleves22.idClasse WHERE classes.idNiveau=2 and eleves22.anneeScolaire='2021-2022'");
    
            if (!$sql) {
                $result['error'] = "Impossible de lire les donnees ";
                $result['message'] = "Impossible de lire les donnees !";
            } else {
                $result['error'] = false;
                $eleves = [];
    
                while ($row = $sql->fetch_assoc()) {
                    array_push($eleves, $row);
                }
    
                $result['eleves'] = $eleves;
            }
        }

        //  // READ ACTION - Profs

        //  if ($action == 'readProfs') {
        //     $sql = $con->query("SELECT * FROM profs");
    
        //     if (!$sql) {
        //         $result['error'] = "Impossible de lire les donnees ";
        //         $result['message'] = "Impossible de lire les donnees !";
        //     } else {
        //         $result['error'] = false;
        //         $profs = [];
    
        //         while ($row = $sql->fetch_assoc()) {
        //             array_push($profs, $row);
        //         }
    
        //         $result['profs'] = $profs;
        //     }
        // }

    // READ ACTION - Bulletins

    if ($action == 'readBulletins') {
        $sql = $con->query("SELECT eleves22.matricule, eleves22.prenomEleve, eleves22.nomEleve, eleves22.dateNaissanceEleve, eleves22.sexe, classes.idClasse as id_classe, classes.nomClasse, cours.id_cours, cours.nom_cours, 2020-2021tions.id_2020-2021tion, 2020-2021tions.nom_2020-2021tion, notes.id as id_note, notes.note,  coef_cours.coef
FROM notes 
INNER JOIN eleves22 ON eleves22.matricule=notes.matricule_eleve 
INNER JOIN classes ON classes.idClasse=notes.id_classe 
INNER JOIN evaluations ON evaluations.id_evaluation=notes.id_evaluation 
INNER JOIN cours ON cours.id_cours=notes.id_cours 
INNER JOIN coef_cours ON coef_cours.id_cours=notes.id_cours
WHERE 
notes.id_classe='9' AND
notes.id_cours='10'
        ");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $bulletins = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($bulletins, $row);
            }

            $result['bulletins'] = $bulletins;
        }
    }

    // Read types de ressource readTypesRessource

    if ($action == 'readTypesRessource') {
        $sql = $con->query("SELECT * FROM typesRessource");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $typesRessource = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($typesRessource, $row);
            }

            $result['typesRessource'] = $typesRessource;
        }
    }

      // Read ressources readRessources

      if ($action == 'readRessources') {
        $sql = $con->query("SELECT * FROM ressources");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $ressources = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($ressources, $row);
            }

            $result['ressources'] = $ressources;
        }
    }

 // Read Disponibilite readDisponibilites

    if ($action == 'readDisponibilites') {
        $sql = $con->query("SELECT * FROM disponibilites");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $disponibilites = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($disponibilites, $row);
            }

            $result['disponibilites'] = $disponibilites;
        }
    }
    
     // Read Quantum readQuantum

     if ($action == 'readQuantum') {
        $sql = $con->query("SELECT quantums.id as id_quantum, classes.nomClasse, classes.idClasse, cours.nom_cours, cours.id_cours, quantums.quantum FROM quantums INNER JOIN classes ON classes.idClasse = quantums.id_classe INNER JOIN cours on quantums.id_cours=cours.id_cours");

        if (!$sql) {
            $result['error'] = "Impossible de lire les donnees ";
            $result['message'] = "Impossible de lire les donnees !";
        } else {
            $result['error'] = false;
            $quantums = [];

            while ($row = $sql->fetch_assoc()) {
                array_push($quantums, $row);
            }

            $result['quantums'] = $quantums;
        }
    }
    ?>