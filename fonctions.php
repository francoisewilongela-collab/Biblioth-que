<?php
// 1. Connexion DB avec préfixe fgc_
function fgc_connexion_db() {
    try {
        return new PDO('mysql:host=localhost;dbname=fgc_bibliotheque;charset=utf8', 'root', '');
    } catch (Exception $fgc_e) {
        die('Erreur : ' . $fgc_e->getMessage());
    }
}

// 2. Nettoyage des entrées fgc_
function fgc_nettoyer($fgc_val) {
    return htmlspecialchars(strip_tags(trim($fgc_val)));
}

// 3. Ajouter un livre fgc_
function fgc_ajouter_livre($fgc_t, $fgc_a, $fgc_an) {
    $fgc_db = fgc_connexion_db();
    $fgc_q = $fgc_db->prepare("INSERT INTO fgc_livres (titre, auteur, annee, disponible) VALUES (?, ?, ?, 1)");
    return $fgc_q->execute([$fgc_t, $fgc_a, $fgc_an]);
}

// 4. Lister les livres fgc_ (Retourne un tableau associatif)
function fgc_recuperer_livres($fgc_recherche = "") {
    $fgc_db = fgc_connexion_db();
    if (!empty($fgc_recherche)) {
        $fgc_q = $fgc_db->prepare("SELECT * FROM fgc_livres WHERE titre LIKE ?");
        $fgc_q->execute(["%$fgc_recherche%"]);
    } else {
        $fgc_q = $fgc_db->query("SELECT * FROM fgc_livres");
    }
    return $fgc_q->fetchAll(PDO::FETCH_ASSOC);
}

// 5. Inverser la disponibilité fgc_
function fgc_changer_statut($fgc_id) {
    $fgc_db = fgc_connexion_db();
    $fgc_q = $fgc_db->prepare("UPDATE fgc_livres SET disponible = NOT disponible WHERE id = ?");
    return $fgc_q->execute([$fgc_id]);
}
?>