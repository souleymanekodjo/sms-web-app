SELECT
eleves22.matricule,
eleves22.prenomEleve,
eleves22.nomEleve,
classes.nomClasse,
paiements_mensuel_encaisses.mois,
paiements_mensuel_encaisses.mensualite,
paiements_mensuel_encaisses.cantine,
paiements_mensuel_encaisses.transport,
paiements_mensuel_encaisses.informatique,
paiements_mensuel_encaisses.acompteJuillet,
paiements_mensuel_encaisses.reliquat,
paiements_mensuel_encaisses.total,
paiements_mensuel_encaisses.datePaiement
FROM `paiements_mensuel_encaisses` INNER JOIN eleves22 ON eleves22.matricule=paiements_mensuel_encaisses.matricule INNER JOIN classes ON classes.idClasse=eleves22.idClasse WHERE eleves22.anneeScolaire='2021-2022' ORDER BY nomClasse ASC


-- Inscription...
SELECT
eleves22.matricule,
eleves22.prenomEleve,
eleves22.nomEleve,
classes.nomClasse,
montants_a_payer.inscription,
montants_a_payer.mensualite as mensualite_octobre,
montants_a_payer.cantine,
montants_a_payer.transport,
montants_a_payer.informatique,
montants_a_payer.infirmerie,
montants_a_payer.tenue,
montants_a_payer.total
FROM `montants_a_payer` INNER JOIN eleves22 ON eleves22.matricule=montants_a_payer.matricule INNER JOIN classes ON classes.idClasse=eleves22.idClasse WHERE eleves22.anneeScolaire='2021-2022'


-- Paiements incription 2021-2022
SELECT 
eleves22.matricule,
eleves22.prenomEleve,
eleves22.nomEleve,
classes.nomClasse,
paiement22_v.droit_inscription,
paiement22_v.scolarite as mensualite_septembre,
paiement22_v.cantine,
paiement22_v.transport,
paiement22_v.informatique,
paiement22_v.infirmerie,
paiement22_v.tenue,
paiement22_v.total
FROM `paiement22_v` INNER JOIN eleves22 ON eleves22.matricule=paiement22_v.matricule INNER JOIN classes ON classes.idClasse=eleves22.idClasse WHERE eleves22.anneeScolaire='2021-2022' ORDER BY nomClasse ASC