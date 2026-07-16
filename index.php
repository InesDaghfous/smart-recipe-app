<?php
session_start();
require_once 'classes/Recette.php';
require_once 'classes/Categorie.php';


$recetteObj = new Recette();
$categorieObj = new Categorie();


$filters = [
    'categorie' => $_GET['categorie'] ?? '',
    'difficulte' => $_GET['difficulte'] ?? '',
    'temps_max' => (int)($_GET['temps_max'] ?? 0)
];


$recettes = $recetteObj->getAll($filters);
$categories = $categorieObj->getAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Chef à la Maison</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <nav class="navbar">
        <div class="logo">🍳 Chef à la Maison</div>
        <div class="user-menu">
            <?php if (isset($_SESSION['logged_in'])): ?>
                <span>Bonjour, <?= htmlspecialchars($_SESSION['user_prenom']) ?>!</span>
                <a href="mes_favoris.php" class="btn btn-favoris">Mes Favoris</a>
                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                    <a href="admin.php" class="btn btn-primary">Administration</a>
                <?php endif; ?>
                <a href="logout.php" class="btn btn-logout">Déconnexion</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-login">Connexion</a>
                <a href="register.php" class="btn btn-register">Inscription</a>
            <?php endif; ?>
        </div>
    </nav>

    <section class="hero-section">
        <h1>Découvrez des Recettes Délicieuses</h1>
    </section>

    <section class="filters-section">
        <form method="GET" class="filters-form">
            <select name="categorie">
                <option value="">Toutes catégories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat['nom']) ?>" 
                            <?= $filters['categorie'] == $cat['nom'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <select name="difficulte">
                <option value="">Tous niveaux</option>
                <option value="facile" <?= $filters['difficulte'] == 'facile' ? 'selected' : '' ?>>Facile</option>
                <option value="intermediaire" <?= $filters['difficulte'] == 'intermediaire' ? 'selected' : '' ?>>Intermédiaire</option>
                <option value="difficile" <?= $filters['difficulte'] == 'difficile' ? 'selected' : '' ?>>Difficile</option>
            </select>
            
            <input type="number" name="temps_max" placeholder="Temps max (min)" value="<?= $filters['temps_max'] > 0 ? $filters['temps_max'] : '' ?>">
            
            <button type="submit" class="btn btn-primary">Filtrer</button>
            <?php if (!empty($filters['categorie']) || !empty($filters['difficulte']) || $filters['temps_max'] > 0): ?>
                <a href="index.php" class="btn btn-logout">Réinitialiser</a>
            <?php endif; ?>
        </form>
    </section>

    <section class="recettes-section">
        <?php if (empty($recettes)): ?>
            <div class="no-results">
                <i class="fas fa-search" style="font-size: 3rem;"></i>
                <h2>Aucune recette trouvée</h2>
                <p>Essayez de modifier vos critères de recherche</p>
                <a href="index.php" class="btn btn-primary" style="margin-top: 1rem;">Voir toutes les recettes</a>
            </div>
        <?php else: ?>
            <div class="recettes-grid">
                <?php foreach ($recettes as $r): ?>
                <div class="recette-card">
                    <img src="<?= htmlspecialchars($r['image_url']) ?>" alt="<?= htmlspecialchars($r['titre']) ?>">
                    
                    <?php if (!empty($r['categorie_nom'])): ?>
                        <div class="badge"><?= htmlspecialchars($r['categorie_nom']) ?></div>
                    <?php endif; ?>
                    
                    <div class="badge-difficulte <?= $r['difficulte'] ?>">
                        <?= ucfirst($r['difficulte']) ?>
                    </div>
                    
                    <h3><?= htmlspecialchars($r['titre']) ?></h3>
                    
                    <div class="meta">
                        <span><i class="fas fa-star"></i> <?= $r['note_moyenne'] ?></span>
                        <span><i class="far fa-clock"></i> <?= $r['temps_preparation'] ?>min</span>
                        <span><i class="fas fa-users"></i> <?= $r['nombre_personnes'] ?> pers.</span>
                    </div>
                    
                    <p><?= htmlspecialchars($r['description']) ?></p>
                    <a href="recette_details.php?id=<?= $r['id'] ?>" class="btn btn-primary">Voir détails</a>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</body>
</html>