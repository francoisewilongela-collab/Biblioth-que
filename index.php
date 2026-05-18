<?php 
require_once 'fonctions.php'; 

// --- LOGIQUE DE TRAITEMENT ---
if (isset($_POST['fgc_submit_ajout'])) {
    $fgc_titre = fgc_nettoyer($_POST['fgc_titre']);
    $fgc_auteur = fgc_nettoyer($_POST['fgc_auteur']);
    $fgc_annee = (int)$_POST['fgc_annee'];
    if(!empty($fgc_titre)) fgc_ajouter_livre($fgc_titre, $fgc_auteur, $fgc_annee);
}

if (isset($_GET['fgc_action']) && $_GET['fgc_action'] == 'toggle') {
    fgc_changer_statut((int)$_GET['fgc_id']);
    header("Location: index.php");
    exit();
}

$fgc_search = isset($_GET['fgc_query']) ? fgc_nettoyer($_GET['fgc_query']) : "";
$fgc_tous_les_livres = fgc_recuperer_livres($fgc_search);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interface Gestion FGC</title>
    <!-- Chargement de Bootstrap pour l'interface graphique -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Ajout de quelques icônes -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .fgc-card { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .fgc-header { background: linear-gradient(45deg, #2c3e50, #3498db); color: white; padding: 30px 0; margin-bottom: 40px; }
    </style>
</head>
<body>

<!-- EN-TÊTE GRAPHIQUE -->
<header class="fgc-header text-center shadow">
    <div class="container">
        <h1><i class="bi bi-book-half"></i> GESTIONNAIRE DE BIBLIOTHÈQUE</h1>
        <p class="lead">Projet de synthèse - Identifiant : FGC</p>
    </div>
</header>

<div class="container">
    <div class="row">
        
        <!-- COLONNE GAUCHE : FORMULAIRE DE SAISIE -->
        <div class="col-lg-4">
            <div class="card fgc-card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-4"><i class="bi bi-plus-circle-fill text-primary"></i> Ajouter un livre</h5>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">TITRE DU LIVRE</label>
                            <input type="text" name="fgc_titre" class="form-control" placeholder="Ex: L'Étranger" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">AUTEUR</label>
                            <input type="text" name="fgc_auteur" class="form-control" placeholder="Ex: Albert Camus" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">ANNÉE</label>
                            <input type="number" name="fgc_annee" class="form-control" value="2024">
                        </div>
                        <button type="submit" name="fgc_submit_ajout" class="btn btn-primary w-100">
                            <i class="bi bi-check-lg"></i> Enregistrer dans la base
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- COLONNE DROITE : LISTE ET RECHERCHE -->
        <div class="col-lg-8">
            <!-- Barre de Recherche -->
            <div class="card fgc-card mb-3">
                <div class="card-body">
                    <form method="GET" class="d-flex gap-2">
                        <input type="text" name="fgc_query" class="form-control" placeholder="Rechercher un titre..." value="<?= $fgc_search ?>">
                        <button type="submit" class="btn btn-dark"><i class="bi bi-search"></i></button>
                        <?php if(!empty($fgc_search)): ?>
                            <a href="index.php" class="btn btn-outline-danger">X</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <!-- Tableau Graphique -->
            <div class="card fgc-card">
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Titre</th>
                                <th>Auteur</th>
                                <th>Année</th>
                                <th>Statut</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($fgc_tous_les_livres as $fgc_item): ?>
                            <tr class="align-middle">
                                <td class="ps-4 fw-bold"><?= $fgc_item['titre'] ?></td>
                                <td><?= $fgc_item['auteur'] ?></td>
                                <td><?= $fgc_item['annee'] ?></td>
                                <td>
                                    <?php if($fgc_item['disponible']): ?>
                                        <span class="badge rounded-pill bg-success-subtle text-success border border-success">Disponible</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger">Emprunté</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="index.php?fgc_action=toggle&fgc_id=<?= $fgc_item['id'] ?>" 
                                       class="btn btn-sm <?= $fgc_item['disponible'] ? 'btn-outline-primary' : 'btn-outline-warning' ?>">
                                        <?= $fgc_item['disponible'] ? 'Emprunter' : 'Rendre' ?>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($fgc_tous_les_livres)): ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted">Aucun livre trouvé dans la bibliothèque.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<footer class="text-center mt-5 text-muted pb-4">
    <small>&copy; 2024 - Projet Synthèse FGC - Développement Web PHP/MySQL</small>
</footer>

</body>
</html>