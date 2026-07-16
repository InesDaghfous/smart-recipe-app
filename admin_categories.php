<?php
session_start();
require_once 'classes/Admin.php';
require_once 'classes/Categorie.php';


Admin::requireAdmin();

$categorieObj = new Categorie();


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_categorie') {
    $nom = trim($_POST['nom']);
    $description = trim($_POST['description'] ?? '');
    
    $result = $categorieObj->ajouter($nom, $description);
    header("Location: admin_categories.php?message=" . urlencode($result['message']) . "&type=success");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_categorie') {
    $id = (int)$_POST['id'];
    $result = $categorieObj->supprimer($id);
    header("Location: admin_categories.php?message=" . urlencode($result['message']) . "&type=success");
    exit();
}

$categories = $categorieObj->getAll();
$message = $_GET['message'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Catégories - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 2rem;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #667eea;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
        }

        .btn-primary { background: #667eea; color: white; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-secondary { background: #95a5a6; color: white; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #667eea;
            color: white;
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

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 8px;
        }

        .form-container {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏷️ Gestion des Catégories</h1>
            <a href="admin.php" class="btn btn-secondary">← Retour Admin</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <!-- Formulaire ajout catégorie -->
        <div class="form-container">
            <h2>Ajouter une catégorie</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add_categorie">
                
                <div class="form-group">
                    <label>Nom de la catégorie *</label>
                    <input type="text" name="nom" required placeholder="Ex: Desserts">
                </div>
                
                <div class="form-group">
                    <label>Description (optionnel)</label>
                    <textarea name="description" rows="3" placeholder="Description de la catégorie"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Ajouter la catégorie
                </button>
            </form>
        </div>

        <!-- Liste des catégories -->
        <h2>📋 Liste des catégories (<?= count($categories) ?>)</h2>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                <tr>
                    <td>#<?= $cat['id'] ?></td>
                    <td><strong><?= htmlspecialchars($cat['nom']) ?></strong></td>
                    <td><?= htmlspecialchars($cat['description'] ?? 'Aucune description') ?></td>
                    <td>
                        <form method="POST" style="display: inline;" onsubmit="return confirm('Supprimer cette catégorie ?')">
                            <input type="hidden" name="action" value="delete_categorie">
                            <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>