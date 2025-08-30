<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un Client - Système de Gestion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --accent-color: #e74c3c;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f5f7f9;
            color: #333;
            padding-top: 20px;
        }
        
        .page-header {
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .page-header h1 {
            font-weight: 700;
            margin-bottom: 0;
        }
        
        .page-header p {
            opacity: 0.9;
            margin-bottom: 0;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #2980b9 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 15px 20px;
            font-weight: 600;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 8px;
        }
        
        .form-control, .form-select {
            border: 2px solid #e1e5eb;
            border-radius: 8px;
            padding: 12px 15px;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
        }
        
        .btn {
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, #2980b9 100%);
            border: none;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
            border: none;
        }
        
        .form-section {
            padding: 20px;
            border-bottom: 1px solid #e1e5eb;
        }
        
        .form-section:last-child {
            border-bottom: none;
        }
        
        .form-section-title {
            font-size: 1.2rem;
            color: var(--secondary-color);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-color);
            display: inline-block;
        }
        
        .required-field::after {
            content: "*";
            color: var(--danger-color);
            margin-left: 4px;
        }
        
        .input-group-text {
            background-color: var(--primary-color);
            color: white;
            border: none;
        }
        
        .step-progress {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }
        
        .step-progress::before {
            content: "";
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 4px;
            background-color: #e1e5eb;
            z-index: 1;
        }
        
        .step {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: #e1e5eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #6c757d;
            position: relative;
            z-index: 2;
        }
        
        .step.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .step-label {
            position: absolute;
            top: 40px;
            left: 50%;
            transform: translateX(-50%);
            white-space: nowrap;
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        .step.active .step-label {
            color: var(--primary-color);
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .step-label {
                display: none;
            }
        }
        
        .client-type-card {
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
            padding: 20px;
        }
        
        .client-type-card:hover {
            transform: translateY(-5px);
        }
        
        .client-type-card.selected {
            border: 2px solid var(--primary-color);
            background-color: rgba(52, 152, 219, 0.1);
        }
        
        .client-type-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- En-tête de page -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-user-plus me-2"></i>Créer un Nouveau Client</h1>
                    <p class="mt-2">Ajoutez un nouveau client à votre système de gestion</p>
                </div>
                <div>
                    <a href="{{ route('clients.index') }}" class="btn btn-light">
                        <i class="fas fa-arrow-left me-1"></i> Retour à la liste
                    </a>
                </div>
            </div>
        </div>

        <!-- Indicateur de progression -->
        <div class="step-progress mb-5">
            <div class="step active">
                1
                <span class="step-label">Information de base</span>
            </div>
            <div class="step">
                2
                <span class="step-label">Coordonnées</span>
            </div>
            <div class="step">
                3
                <span class="step-label">Détails supplémentaires</span>
            </div>
            <div class="step">
                4
                <span class="step-label">Confirmation</span>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-user-circle me-2"></i>Informations du Client
                    </div>
                    <div class="card-body">
                        <form action="{{ route('clients.store') }}" method="POST" id="clientForm">
                            @csrf
                            
                            <!-- Section type de client -->
                            <div class="form-section">
                                <h3 class="form-section-title">Type de Client</h3>
                                <div class="row mb-4">
                                    <div class="col-md-4 mb-3">
                                        <div class="card client-type-card" data-type="Individual">
                                            <div class="client-type-icon">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            <h5>Individuel</h5>
                                            <p class="text-muted">Client particulier</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card client-type-card" data-type="Corporate">
                                            <div class="client-type-icon">
                                                <i class="fas fa-building"></i>
                                            </div>
                                            <h5>Entreprise</h5>
                                            <p class="text-muted">Client professionnel</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card client-type-card" data-type="Government">
                                            <div class="client-type-icon">
                                                <i class="fas fa-landmark"></i>
                                            </div>
                                            <h5>Gouvernement</h5>
                                            <p class="text-muted">Client institutionnel</p>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="client_type" name="client_type" value="{{ old('client_type') }}">
                            </div>
                            
                            <!-- Section informations de base -->
                            <div class="form-section">
                                <h3 class="form-section-title">Informations de Base</h3>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label required-field">Nom du Client</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required placeholder="Ex: Dupont Martin">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Adresse Email</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="Ex: contact@exemple.com">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Téléphone</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                            <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Ex: 06 12 34 56 78">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="company" class="form-label">Entreprise</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-building"></i></span>
                                            <input type="text" class="form-control" id="company" name="company" value="{{ old('company') }}" placeholder="Ex: Société ABC">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Section adresse -->
                            <div class="form-section">
                                <h3 class="form-section-title">Adresse</h3>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="address" class="form-label">Adresse</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                            <input type="text" class="form-control" id="address" name="address" value="{{ old('address') }}" placeholder="Ex: 123 Avenue de la République">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="city" class="form-label">Ville</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-city"></i></span>
                                            <input type="text" class="form-control" id="city" name="city" value="{{ old('city') }}" placeholder="Ex: Paris">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="zip_code" class="form-label">Code Postal</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-mail-bulk"></i></span>
                                            <input type="text" class="form-control" id="zip_code" name="zip_code" value="{{ old('zip_code') }}" placeholder="Ex: 75001">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="country" class="form-label">Pays</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-globe"></i></span>
                                            <input type="text" class="form-control" id="country" name="country" value="{{ old('country') }}" placeholder="Ex: France">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Section informations supplémentaires -->
                            <div class="form-section">
                                <h3 class="form-section-title">Informations Supplémentaires</h3>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="tax_number" class="form-label">Numéro de TVA</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-receipt"></i></span>
                                            <input type="text" class="form-control" id="tax_number" name="tax_number" value="{{ old('tax_number') }}" placeholder="Ex: FR12345678901">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="website" class="form-label">Site Web</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-globe"></i></span>
                                            <input type="url" class="form-control" id="website" name="website" value="{{ old('website') }}" placeholder="Ex: https://www.exemple.com">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="notes" class="form-label">Notes</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Notes supplémentaires sur le client">{{ old('notes') }}</textarea>
                                </div>
                            </div>
                            
                            <!-- Boutons d'action -->
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="{{ route('clients.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i> Annuler
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Créer le Client
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Aide contextuelle -->
                <div class="card mt-4">
                    <div class="card-header">
                        <i class="fas fa-question-circle me-2"></i>Aide
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5><i class="fas fa-lightbulb text-warning me-2"></i>Conseils</h5>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Renseignez au minimum le nom et le type de client</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Les champs marqués d'un * sont obligatoires</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Un email valide facilite la communication</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5><i class="fas fa-info-circle text-primary me-2"></i>Types de Clients</h5>
                                <ul class="list-unstyled">
                                    <li><strong>Individuel:</strong> Client personne physique</li>
                                    <li><strong>Entreprise:</strong> Client personne morale</li>
                                    <li><strong>Gouvernement:</strong> Administration publique</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Sélection du type de client
            const clientTypeCards = document.querySelectorAll('.client-type-card');
            const clientTypeInput = document.getElementById('client_type');
            
            // Valeur initiale si elle existe
            const initialType = "{{ old('client_type') }}";
            if (initialType) {
                clientTypeInput.value = initialType;
                document.querySelector(`.client-type-card[data-type="${initialType}"]`).classList.add('selected');
            }
            
            clientTypeCards.forEach(card => {
                card.addEventListener('click', function() {
                    clientTypeCards.forEach(c => c.classList.remove('selected'));
                    this.classList.add('selected');
                    clientTypeInput.value = this.getAttribute('data-type');
                });
            });
            
            // Validation du formulaire
            const form = document.getElementById('clientForm');
            form.addEventListener('submit', function(e) {
                let isValid = true;
                const nameInput = document.getElementById('name');
                const clientTypeValue = clientTypeInput.value;
                
                if (!nameInput.value.trim()) {
                    isValid = false;
                    nameInput.classList.add('is-invalid');
                } else {
                    nameInput.classList.remove('is-invalid');
                }
                
                if (!clientTypeValue) {
                    isValid = false;
                    clientTypeCards.forEach(card => {
                        card.style.border = '1px solid #dc3545';
                    });
                } else {
                    clientTypeCards.forEach(card => {
                        card.style.border = '';
                    });
                }
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Veuillez remplir les champs obligatoires: Nom et Type de client');
                }
            });
            
            // Masquer/afficher les champs en fonction du type de client
            function toggleFieldsBasedOnType() {
                const type = clientTypeInput.value;
                const companyField = document.getElementById('company');
                const taxField = document.getElementById('tax_number');
                
                if (type === 'Individual') {
                    companyField.closest('.mb-3').style.display = 'none';
                    taxField.closest('.mb-3').style.display = 'none';
                } else {
                    companyField.closest('.mb-3').style.display = 'block';
                    taxField.closest('.mb-3').style.display = 'block';
                }
            }
            
            // Initialiser l'affichage des champs
            toggleFieldsBasedOnType();
            
            // Écouter les changements de type
            clientTypeInput.addEventListener('change', toggleFieldsBasedOnType);
        });
    </script>
</body>
</html>