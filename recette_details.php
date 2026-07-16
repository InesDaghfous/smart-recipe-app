<?php
session_start();
require_once 'classes/Recette.php';
require_once 'classes/Favori.php';
require_once 'classes/Commentaire.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$recetteObj = new Recette();
$favoriObj = new Favori();
$commentaireObj = new Commentaire();

$recetteId = (int)$_GET['id'];
$recette = $recetteObj->getById($recetteId);

if (!$recette) { //Vérifie que la recette existe
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_comment') {
    if (isset($_SESSION['user_id'])) {
        $result = $commentaireObj->ajouter($recetteId, $_SESSION['user_id'], $_POST['commentaire']);
        header("Location: recette_details.php?id=$recetteId&msg=" . urlencode($result['message']));
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_favori') {
    if (isset($_SESSION['user_id'])) {
        $favoriObj->toggle($recetteId, $_SESSION['user_id']);
        header("Location: recette_details.php?id=$recetteId");
        exit();
    }
}

$commentaires = $commentaireObj->getByRecette($recetteId);
$isFavori = false;
if (isset($_SESSION['user_id'])) {
    $isFavori = $favoriObj->isFavori($recetteId, $_SESSION['user_id']);
}

$message = $_GET['msg'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($recette['titre']) ?> - Chef à la Maison</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .navbar {
            background: white;
            padding: 1rem 3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: #667eea;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary { background: #667eea; color: white; }
        .btn-secondary { background: #95a5a6; color: white; }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .hero-img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            position: relative;
        }

        .content {
            padding: 2rem 3rem;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        h1 {
            font-size: 2.5rem;
            color: #2c3e50;
        }

        .meta {
            display: flex;
            gap: 2rem;
            margin: 1rem 0 2rem;
            color: #666;
        }

        .meta span {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .meta i { color: #667eea; }

        .section {
            margin: 2rem 0;
        }

        .section h2 {
            color: #667eea;
            font-size: 1.8rem;
            margin-bottom: 1rem;
            border-left: 4px solid #667eea;
            padding-left: 1rem;
        }

        .section-content {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 12px;
            line-height: 1.8;
            white-space: pre-line;
        }

        textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid #ddd;
            border-radius: 12px;
            font-family: Arial;
            min-height: 100px;
        }

        .commentaire {
            background: #f8f9fa;
            padding: 1.5rem;
            margin: 1rem 0;
            border-radius: 12px;
            border-left: 4px solid #667eea;
        }

        .commentaire-header {
            display: flex;
            gap: 1rem;
            margin-bottom: 0.5rem;
        }

        .avatar {
            width: 45px;
            height: 45px;
            background: #667eea;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .author-name {
            font-weight: 600;
            color: #2c3e50;
        }

        .comment-date {
            font-size: 0.85rem;
            color: #999;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .btn-favori {
            padding: 0.75rem 1.5rem;
            border: 2px solid #e74c3c;
            background: white;
            color: #e74c3c;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-favori.active {
            background: #e74c3c;
            color: white;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">🍳 Chef à la Maison</div>
        <a href="index.php" class="btn btn-secondary">← Retour</a>
    </nav>

    <div class="container">
        <img src="<?= htmlspecialchars($recette['image_url']) ?>" alt="<?= htmlspecialchars($recette['titre']) ?>" class="hero-img">
        
        <div class="content">
            <div class="header-section">
                <div>
                    <h1><?= htmlspecialchars($recette['titre']) ?></h1>
                    <div class="meta">
                        <span><i class="fas fa-star"></i> <?= $recette['note_moyenne'] ?></span>
                        <span><i class="far fa-clock"></i> <?= $recette['temps_preparation'] ?> min</span>
                        <span><i class="fas fa-users"></i> <?= $recette['nombre_personnes'] ?> pers.</span>
                        <span><i class="fas fa-signal"></i> <?= ucfirst($recette['difficulte']) ?></span>
                    </div>
                </div>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                <form method="POST">
                    <input type="hidden" name="action" value="toggle_favori">
                    <button type="submit" class="btn-favori <?= $isFavori ? 'active' : '' ?>">
                        <i class="<?= $isFavori ? 'fas' : 'far' ?> fa-heart"></i>
                        <?= $isFavori ? 'En favoris' : 'Ajouter aux favoris' ?>
                    </button>
                </form>
                <?php endif; ?>
            </div>

            <div class="section">
                <h2><i class="fas fa-info-circle"></i> Description</h2>
                <p style="padding: 1rem 0; line-height: 1.8;"><?= htmlspecialchars($recette['description']) ?></p>
            </div>

            <div class="section">
                <h2><i class="fas fa-list"></i> Ingrédients</h2>
                <div class="section-content"><?= nl2br(htmlspecialchars($recette['ingredients'])) ?></div>
            </div>

            <div class="section">
                <h2><i class="fas fa-tasks"></i> Instructions</h2>
                <div class="section-content"><?= nl2br(htmlspecialchars($recette['instructions'])) ?></div>
            </div>

            <div class="section">
                <h2><i class="fas fa-comments"></i> Commentaires (<?= count($commentaires) ?>)</h2>
                
                <?php if ($message): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                <form method="POST" style="margin: 1.5rem 0;">
                    <input type="hidden" name="action" value="add_comment">
                    <textarea name="commentaire" required placeholder="Votre commentaire..."></textarea>
                    <button type="submit" class="btn btn-primary" style="margin-top: 1rem;">
                        <i class="fas fa-paper-plane"></i> Publier
                    </button>
                </form>
                <?php else: ?>
                <p style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 12px;">
                    <i class="fas fa-info-circle"></i> Connectez-vous pour commenter
                </p>
                <?php endif; ?>

                <?php if (empty($commentaires)): ?>
                    <p style="text-align: center; color: #999; padding: 2rem;">Aucun commentaire</p>
                <?php else: ?>
                    <?php foreach ($commentaires as $c): ?>
                    <div class="commentaire">
                        <div class="commentaire-header">
                            <div class="avatar"><?= strtoupper(substr($c['prenom'], 0, 1)) ?></div>
                            <div>
                                <div class="author-name"><?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?></div>
                                <div class="comment-date"><?= $c['date_formatted'] ?></div>
                            </div>
                        </div>
                        <p><?= htmlspecialchars($c['commentaire']) ?></p>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>