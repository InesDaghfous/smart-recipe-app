// Variable globale pour la recette courante
let currentRecetteId = null;

// Ouvrir le modal avec les détails de la recette
function openModal(recetteId) {
    currentRecetteId = recetteId;
    const recette = recettes.find(r => r.id == recetteId);
    
    if (!recette) return;

    // Remplir les informations
    document.getElementById('modalImage').src = recette.image_url;
    document.getElementById('modalTitle').textContent = recette.titre;
    document.getElementById('modalDescription').textContent = recette.description;
    document.getElementById('modalIngredients').textContent = recette.ingredients;
    document.getElementById('modalInstructions').textContent = recette.instructions;
    
    // Meta informations
    document.getElementById('modalMeta').innerHTML = `
        <span class="rating"><i class="fas fa-star"></i> ${recette.note_moyenne}</span>
        <span class="time"><i class="far fa-clock"></i> ${recette.temps_preparation} min</span>
        <span class="servings"><i class="fas fa-users"></i> ${recette.nombre_personnes} pers.</span>
        <span><i class="fas fa-signal"></i> ${recette.difficulte.charAt(0).toUpperCase() + recette.difficulte.slice(1)}</span>
    `;
    
    // Vérifier si en favoris (si l'utilisateur est connecté)
    const btnFavori = document.getElementById('btnFavoriModal');
    if (btnFavori) {
        checkFavori(recetteId);
    }
    
    // Charger les commentaires
    chargerCommentaires(recetteId);
    
    // Afficher le modal
    document.getElementById('recetteModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

// Fermer le modal
function closeModal() {
    document.getElementById('recetteModal').classList.remove('show');
    document.body.style.overflow = 'auto';
    currentRecetteId = null;
}

// Fermer le modal en cliquant en dehors
window.onclick = function(event) {
    const modal = document.getElementById('recetteModal');
    if (event.target == modal) {
        closeModal();
    }
}

// Vérifier si la recette est en favoris
function checkFavori(recetteId) {
    fetch('check_favori.php?recette_id=' + recetteId)
        .then(response => response.json())
        .then(data => {
            const btn = document.getElementById('btnFavoriModal');
            const icon = btn.querySelector('i');
            
            if (data.is_favori) {
                btn.classList.add('active');
                icon.classList.remove('far');
                icon.classList.add('fas');
            } else {
                btn.classList.remove('active');
                icon.classList.remove('fas');
                icon.classList.add('far');
            }
        })
        .catch(error => console.error('Erreur:', error));
}

// Ajouter/Retirer des favoris
function toggleFavori() {
    if (!currentRecetteId) return;
    
    fetch('toggle_favori.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'recette_id=' + currentRecetteId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const btn = document.getElementById('btnFavoriModal');
            const icon = btn.querySelector('i');
            
            if (data.action === 'added') {
                btn.classList.add('active');
                icon.classList.remove('far');
                icon.classList.add('fas');
            } else {
                btn.classList.remove('active');
                icon.classList.remove('fas');
                icon.classList.add('far');
            }
        }
    })
    .catch(error => console.error('Erreur:', error));
}

// Charger les commentaires
function chargerCommentaires(recetteId) {
    fetch('get_commentaires.php?recette_id=' + recetteId)
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('commentairesList');
            const countSpan = document.getElementById('commentCount');
            
            countSpan.textContent = '(' + data.length + ')';
            
            if (data.length === 0) {
                container.innerHTML = `
                    <div class="no-comments">
                        <i class="fas fa-comment-slash" style="font-size: 3rem; margin-bottom: 1rem; color: #ddd;"></i>
                        <p>Aucun commentaire pour le moment. Soyez le premier à commenter !</p>
                    </div>
                `;
            } else {
                container.innerHTML = data.map(comment => `
                    <div class="commentaire-item">
                        <div class="commentaire-header">
                            <div class="commentaire-author">
                                <div class="author-avatar">
                                    ${comment.prenom.charAt(0).toUpperCase()}
                                </div>
                                <div class="author-info">
                                    <span class="author-name">${comment.prenom} ${comment.nom}</span>
                                    <span class="comment-date">${comment.date_formatted}</span>
                                </div>
                            </div>
                        </div>
                        <p class="commentaire-text">${comment.commentaire}</p>
                    </div>
                `).join('');
            }
        })
        .catch(error => console.error('Erreur:', error));
}

// Ajouter un commentaire
function ajouterCommentaire(event) {
    event.preventDefault();
    
    if (!currentRecetteId) return;
    
    const commentaire = document.getElementById('commentaireText').value;
    const alertContainer = document.getElementById('alertContainer');
    
    fetch('add_commentaire.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `recette_id=${currentRecetteId}&commentaire=${encodeURIComponent(commentaire)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Afficher message de succès
            alertContainer.innerHTML = `
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> ${data.message}
                </div>
            `;
            
            // Vider le formulaire
            document.getElementById('commentaireText').value = '';
            
            // Recharger les commentaires
            chargerCommentaires(currentRecetteId);
            
            // Masquer l'alerte après 3 secondes
            setTimeout(() => {
                alertContainer.innerHTML = '';
            }, 3000);
        } else {
            alertContainer.innerHTML = `
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> ${data.message}
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alertContainer.innerHTML = `
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> Une erreur est survenue
            </div>
        `;
    });
}