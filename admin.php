<?php
session_start();
require_once 'classes/Admin.php';

// Vérifier les droits admin
Admin::requireAdmin();

// Créer l'objet Admin
$admin = new Admin();

// Récupérer les données
$stats = $admin->getStats();
$recettes = $admin->getAllRecettes();
$categories = $admin->getAllCategories();
$users = $admin->getAllUsers();
$commentaires = $admin->getAllCommentaires();

$message = $_GET['message'] ?? '';
$type = $_GET['type'] ?? 'success';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Chef à la Maison</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: #667eea;
        }

        .section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: none;
        }

        .section.active { display: block; }

        .section-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #667eea;
            color: white;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 5px;
        }

        .btn-primary { background: #667eea; color: white; }
        .btn-warning { background: #f39c12; color: white; }
        .btn-danger { background: #e74c3c; color: white; }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal.show { display: flex; }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎛️ Administration</h1>
            <div>
                <span><?= htmlspecialchars($_SESSION['user_prenom']) ?></span>
                <a href="admin_categories.php" class="btn btn-primary"> Catégories</a>
                 <a href="http://localhost:8501" target="_blank" class="btn" style="background:#10b981;color:white;">🤖 Générer une recette avec l'IA</a>
                <a href="index.php" class="btn btn-primary">Retour au site</a>
                <a href="logout.php" class="btn btn-danger">Déconnexion</a>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?= $type ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <div class="stats">
            <div class="stat-card" onclick="showSection('recettes')">
                <div class="stat-number"><?= $stats['recettes'] ?></div>
                <div>Recettes</div>
            </div>
            <div class="stat-card" onclick="showSection('utilisateurs')">
                <div class="stat-number"><?= $stats['users'] ?></div>
                <div>Utilisateurs</div>
            </div>
            <div class="stat-card" onclick="showSection('commentaires')">
                <div class="stat-number"><?= $stats['commentaires'] ?></div>
                <div>Commentaires</div>
            </div>
        </div>

        <!-- Section Recettes -->
        <div id="recettes" class="section active">
            <div class="section-header">
                <h2>Recettes (<?= count($recettes) ?>)</h2>
                <button class="btn btn-primary" onclick="openModal()">Ajouter</button>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Catégorie</th>
                        <th>Difficulté</th>
                        <th>Temps</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recettes as $r): ?>
                    <tr>
                        <td>#<?= $r['id'] ?></td>
                        <td><?= htmlspecialchars($r['titre']) ?></td>
                        <td><?= htmlspecialchars($r['categorie_nom'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($r['difficulte']) ?></td>
                        <td><?= $r['temps_preparation'] ?> min</td>
                        <td>
                            <button class="btn btn-warning" onclick="openModalEdit(<?= $r['id'] ?>)">
                                 Modifier
                            </button>
                            <form method="POST" action="admin_action.php" style="display: inline;" onsubmit="return confirm('Supprimer ?')">
                                <input type="hidden" name="action" value="delete_recette">
                                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Section Utilisateurs -->
        <div id="utilisateurs" class="section">
            <div class="section-header">
                <h2>Utilisateurs (<?= count($users) ?>)</h2>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td>#<?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= $u['role'] === 'admin' ? 'Admin' : 'User' ?></td>
                        <td>
                            <?php if ($u['id'] != $_SESSION['user_id']): ?>
                            <form method="POST" action="admin_action.php" style="display: inline;" onsubmit="return confirm('Supprimer ?')">
                                <input type="hidden" name="action" value="delete_user">
                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </form>
                            <?php else: ?>
                            <span style="color: #999;">Votre compte</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Section Commentaires -->
        <div id="commentaires" class="section">
            <div class="section-header">
                <h2>Commentaires (<?= count($commentaires) ?>)</h2>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Auteur</th>
                        <th>Recette</th>
                        <th>Commentaire</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($commentaires as $c): ?>
                    <tr>
                        <td>#<?= $c['id'] ?></td>
                        <td><?= htmlspecialchars($c['auteur_prenom'] . ' ' . $c['auteur_nom']) ?></td>
                        <td><?= htmlspecialchars($c['recette_titre']) ?></td>
                        <td><?= htmlspecialchars(substr($c['commentaire'], 0, 50)) ?>...</td>
                        <td>
                            <form method="POST" action="admin_action.php" style="display: inline;" onsubmit="return confirm('Supprimer ?')">
                                <input type="hidden" name="action" value="delete_comment"><!--quand je clique sur submit, j’envoie des données à admin_action.php-->
                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Ajouter Recette -->
    <div id="modal" class="modal">
        <div class="modal-content">
            <h2>Ajouter une recette</h2>
            <form method="POST" action="admin_action.php">
                <input type="hidden" name="action" value="add_recette"><!--Identifie l'action Quand le formulaire est envoyé en PHP -->
                
                <div class="form-group">
                    <label>Titre *</label>
                    <input type="text" name="titre" required>
                </div>
                
                <div class="form-group">
                    <label>Description *</label>
                    <textarea name="description" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Ingrédients *</label>
                    <textarea name="ingredients" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Instructions *</label>
                    <textarea name="instructions" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Temps (min) *</label>
                    <input type="number" name="temps_preparation" required>
                </div>
                
                <div class="form-group">
                    <label>Personnes *</label>
                    <input type="number" name="nombre_personnes" required>
                </div>
                
                <div class="form-group">
                    <label>Difficulté *</label>
                    <select name="difficulte" required>
                        <option value="facile">Facile</option>
                        <option value="intermediaire">Intermédiaire</option>
                        <option value="difficile">Difficile</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Catégorie *</label>
                    <select name="categorie_id" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>URL Image *</label>
                    <input type="url" name="image_url" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <button type="button" class="btn btn-danger" onclick="closeModal()">Annuler</button>
            </form>
        </div>
    </div>

    <!-- Modal Modifier Recette -->
    <div id="modalEdit" class="modal">
        <div class="modal-content">
            <h2>Modifier une recette</h2>
            <form method="POST" action="admin_action.php" id="formEdit">
                <input type="hidden" name="action" value="edit_recette">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="form-group">
                    <label>Titre *</label>
                    <input type="text" name="titre" id="edit_titre" required>
                </div>
                
                <div class="form-group">
                    <label>Description *</label>
                    <textarea name="description" id="edit_description" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Ingrédients *</label>
                    <textarea name="ingredients" id="edit_ingredients" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Instructions *</label>
                    <textarea name="instructions" id="edit_instructions" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Temps (min) *</label>
                    <input type="number" name="temps_preparation" id="edit_temps" required>
                </div>
                
                <div class="form-group">
                    <label>Personnes *</label>
                    <input type="number" name="nombre_personnes" id="edit_personnes" required>
                </div>
                
                <div class="form-group">
                    <label>Difficulté *</label>
                    <select name="difficulte" id="edit_difficulte" required>
                        <option value="facile">Facile</option>
                        <option value="intermediaire">Intermédiaire</option>
                        <option value="difficile">Difficile</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Catégorie *</label>
                    <select name="categorie_id" id="edit_categorie" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>URL Image *</label>
                    <input type="url" name="image_url" id="edit_image" required>
                </div>
                
                <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
                <button type="button" class="btn btn-danger" onclick="closeModalEdit()">❌ Annuler</button>
            </form>
        </div>
    </div>

    <script>
        // Données des recettes pour le JS
        const recettesData = <?= json_encode($recettes) ?>;

        function showSection(id) {
            document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
            document.getElementById(id).classList.add('active');
        }

        function openModal() {
            document.getElementById('modal').classList.add('show');
        }

        function closeModal() {
            document.getElementById('modal').classList.remove('show');
        }

        function openModalEdit(id) {
            const recette = recettesData.find(r => r.id == id);
            if (!recette) return;

            document.getElementById('edit_id').value = recette.id;
            document.getElementById('edit_titre').value = recette.titre;
            document.getElementById('edit_description').value = recette.description;
            document.getElementById('edit_ingredients').value = recette.ingredients;
            document.getElementById('edit_instructions').value = recette.instructions;
            document.getElementById('edit_temps').value = recette.temps_preparation;
            document.getElementById('edit_personnes').value = recette.nombre_personnes;
            document.getElementById('edit_difficulte').value = recette.difficulte;
            document.getElementById('edit_categorie').value = recette.categorie_id;
            document.getElementById('edit_image').value = recette.image_url;

            document.getElementById('modalEdit').classList.add('show');
        }

        function closeModalEdit() {
            document.getElementById('modalEdit').classList.remove('show');
        }

        window.onclick = function(e) {
            if (e.target.id === 'modal') closeModal();
            if (e.target.id === 'modalEdit') closeModalEdit();
        }
    </script>
</body>
</html>