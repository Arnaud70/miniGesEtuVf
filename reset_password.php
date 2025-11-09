<?php
// reset_password.php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation du mot de passe - GestionÉtudiants</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .reset-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 500px;
            width: 100%;
        }
        
        .reset-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .reset-body {
            padding: 30px;
        }
        
        .btn-primary {
            background: var(--primary-color);
            border-color: var(--primary-color);
            padding: 12px 30px;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
        }
        
        .success-message {
            text-align: center;
            padding: 20px;
        }
        
        .success-icon {
            font-size: 4rem;
            color: #28a745;
            margin-bottom: 20px;
        }
        
        .countdown {
            font-size: 14px;
            color: #6c757d;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="reset-card">
        <div class="reset-header">
            <h2><i class="fas fa-lock"></i> Réinitialisation</h2>
            <p class="mb-0">Créez votre nouveau mot de passe</p>
        </div>
        <div class="reset-body">
            <div id="reset-message"></div>
            
            <!-- Formulaire de réinitialisation -->
            <div id="reset-form-container">
                <form id="reset-password-form">
                    <input type="hidden" id="reset-token" value="<?php echo htmlspecialchars($_GET['token'] ?? ''); ?>">
                    
                    <div class="mb-3">
                        <label for="new-password" class="form-label">Nouveau mot de passe</label>
                        <input type="password" class="form-control" id="new-password" required minlength="6">
                        <div class="form-text">Le mot de passe doit contenir au moins 6 caractères.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm-password" class="form-label">Confirmer le mot de passe</label>
                        <input type="password" class="form-control" id="confirm-password" required>
                        <div id="password-match" class="form-text"></div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Réinitialiser le mot de passe
                        </button>
                    </div>
                </form>
                
                <div class="text-center mt-3">
                    <a href="index.php" class="text-decoration-none">
                        <i class="fas fa-arrow-left"></i> Retour à la connexion
                    </a>
                </div>
            </div>
            
            <!-- Message de succès (caché par défaut) -->
            <div id="success-message" class="success-message" style="display: none;">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3 style="color: #28a745; margin-bottom: 15px;">Mot de passe réinitialisé !</h3>
                <p>Votre mot de passe a été modifié avec succès.</p>
                <div class="alert alert-success">
                    <i class="fas fa-info-circle"></i>
                    Redirection vers la page de connexion...
                </div>
                <div class="countdown" id="countdown">
                    Redirection dans <span id="countdown-number">5</span> secondes
                </div>
                <div class="mt-3">
                    <a href="index.php" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Se connecter maintenant
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Variables globales
        let countdownInterval;

        // Vérification de la correspondance des mots de passe en temps réel
        document.getElementById('confirm-password').addEventListener('input', function() {
            const newPassword = document.getElementById('new-password').value;
            const confirmPassword = this.value;
            const matchElement = document.getElementById('password-match');
            
            if (confirmPassword && newPassword !== confirmPassword) {
                matchElement.innerHTML = '<span style="color: #dc3545;"><i class="fas fa-times-circle"></i> Les mots de passe ne correspondent pas</span>';
            } else if (confirmPassword && newPassword === confirmPassword) {
                matchElement.innerHTML = '<span style="color: #28a745;"><i class="fas fa-check-circle"></i> Les mots de passe correspondent</span>';
            } else {
                matchElement.innerHTML = '';
            }
        });

        // Gestion du formulaire
        document.getElementById('reset-password-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const token = document.getElementById('reset-token').value;
            const newPassword = document.getElementById('new-password').value;
            const confirmPassword = document.getElementById('confirm-password').value;
            
            // Validation
            if (newPassword !== confirmPassword) {
                showMessage('Les mots de passe ne correspondent pas.', 'danger');
                return;
            }
            
            if (newPassword.length < 6) {
                showMessage('Le mot de passe doit contenir au moins 6 caractères.', 'danger');
                return;
            }
            
            // Désactiver le formulaire pendant le traitement
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Traitement...';
            
            try {
                const response = await fetch('api_auth.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'reset_password',
                        token: token,
                        new_password: newPassword
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    // Afficher le message de succès
                    showSuccessMessage();
                } else {
                    showMessage(result.message, 'danger');
                    // Réactiver le formulaire en cas d'erreur
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            } catch (error) {
                showMessage('Erreur de connexion au serveur.', 'danger');
                // Réactiver le formulaire en cas d'erreur
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
        
        function showMessage(message, type) {
            const messageDiv = document.getElementById('reset-message');
            messageDiv.innerHTML = `
                <div class="alert alert-${type} alert-dismissible fade show">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            // Auto-fermeture après 5 secondes pour les erreurs
            if (type === 'danger') {
                setTimeout(() => {
                    const alert = messageDiv.querySelector('.alert');
                    if (alert) {
                        alert.remove();
                    }
                }, 5000);
            }
        }
        
        function showSuccessMessage() {
            // Masquer le formulaire
            document.getElementById('reset-form-container').style.display = 'none';
            
            // Afficher le message de succès
            document.getElementById('success-message').style.display = 'block';
            
            // Démarrer le compte à rebours
            let countdown = 5;
            const countdownElement = document.getElementById('countdown-number');
            
            countdownInterval = setInterval(() => {
                countdown--;
                countdownElement.textContent = countdown;
                
                if (countdown <= 0) {
                    clearInterval(countdownInterval);
                    redirectToLogin();
                }
            }, 1000);
        }
        
        function redirectToLogin() {
            // Utiliser une redirection absolue pour éviter les problèmes de chemin
            const baseUrl = window.location.origin + window.location.pathname;
            const loginUrl = baseUrl.replace('reset_password.php', 'index.php');
            window.location.href = loginUrl;
        }
        
        // Arrêter le compte à rebours si l'utilisateur clique sur le lien manuel
        document.querySelector('a[href="index.php"]').addEventListener('click', function() {
            if (countdownInterval) {
                clearInterval(countdownInterval);
            }
        });

        // Valider le token au chargement
        async function validateToken() {
            const token = document.getElementById('reset-token').value;
            
            if (!token) {
                showMessage('Lien de réinitialisation invalide.', 'danger');
                document.getElementById('reset-password-form').style.display = 'none';
                return;
            }
            
            try {
                const response = await fetch('api_auth.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'validate_reset_token',
                        token: token
                    })
                });
                
                const result = await response.json();
                
                if (!result.success) {
                    showMessage(result.message, 'danger');
                    document.getElementById('reset-password-form').style.display = 'none';
                    
                    // Afficher un lien de retour
                    const messageDiv = document.getElementById('reset-message');
                    messageDiv.innerHTML += `
                        <div class="text-center mt-3">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Retour à la connexion
                            </a>
                        </div>
                    `;
                } else {
                    // Token valide, on peut afficher un message de bienvenue
                    showMessage(`Bonjour <strong>${result.user.prenom} ${result.user.nom}</strong>, vous pouvez maintenant créer votre nouveau mot de passe.`, 'info');
                }
            } catch (error) {
                showMessage('Erreur de validation du lien.', 'danger');
            }
        }
        
        // Valider le token au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            validateToken();
            
            // Ajouter Bootstrap pour les alertes dismissible
            if (typeof bootstrap !== 'undefined') {
                const alertList = document.querySelectorAll('.alert');
                alertList.forEach(function (alert) {
                    new bootstrap.Alert(alert);
                });
            }
        });
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>