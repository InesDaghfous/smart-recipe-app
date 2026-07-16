<?php
session_start();


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'classes/Favori.php';
require_once 'classes/Commentaire.php';

$favoriObj = new Favori();
$commentaireObj = new Commentaire();
$favoris = $favoriObj->getByUser($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Favoris - Chef à la Maison</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">Chef à la Maison</div>
        <div class="user-menu">
            <span>Bonjour, <?= htmlspecialchars($_SESSION['user_prenom']) ?>!</span>
            <a href="index.php" class="btn btn-primary">Accueil</a>
            <a href="logout.php" class="btn btn-logout">Déconnexion</a>
        </div>
    </nav>

    <section class="hero-section">
        <h1>Mes Recettes Favorites</h1>
        <p>Retrouvez toutes vos recettes préférées</p>
    </section>

    <section class="recettes-section">
        <?php if (count($favoris) > 0): ?>
            <div class="recettes-grid">
                <?php foreach ($favoris as $recette): ?>
                    <div class="recette-card">
                        <img src="<?= htmlspecialchars($recette['image_url']) ?>" alt="<?= htmlspecialchars($recette['titre']) ?>">
                        <div class="badge"><?= htmlspecialchars($recette['categorie_nom']) ?></div>
                        <div class="badge-difficulte <?= $recette['difficulte'] ?>">
                            <?= ucfirst($recette['difficulte']) ?>
                        </div>
                        <h3><?= htmlspecialchars($recette['titre']) ?></h3>
                        <div class="meta">
                            <span><i class="fas fa-star"></i> <?= $recette['note_moyenne'] ?></span>
                            <span><i class="far fa-clock"></i> <?= $recette['temps_preparation'] ?>min</span>
                            <span><i class="fas fa-users"></i> <?= $recette['nombre_personnes'] ?> pers.</span>
                        </div>
                        <p><?= htmlspecialchars($recette['description']) ?></p>
                        <a href="recette_details.php?id=<?= $recette['id'] ?>" class="btn btn-primary">Voir détails</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-results">
                <i class="fas fa-heart-broken" style="font-size: 3rem; color: white;"></i>
                <h2 style="color: white; margin-top: 1rem;">Aucune recette favorite</h2>
                <p style="color: white; margin-top: 0.5rem;">Explorez nos recettes et ajoutez vos préférées !</p>
                <a href="index.php" class="btn btn-primary" style="margin-top: 1rem;">Découvrir des recettes</a>
            </div>
        <?php endif; ?>
    </section>
</body>
</html>