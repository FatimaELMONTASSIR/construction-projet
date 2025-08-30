<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un Projet - Système de Gestion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
        
        .form-control, .form-select, .select2-selection {
            border: 2px solid #e1e5eb;
            border-radius: 8px;
            padding: 12px 15px;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus, .select2-selection--focus {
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
        
        .budget-preview {
            background-color: rgba(52, 152, 219, 0.1);
            border-radius: 8px;
            padding: 15px;
            margin-top: 10px;
        }
        
        .budget-preview h6 {
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        
        .select2-container--default .select2-selection--multiple {
            border: 2px solid #e1e5eb;
            border-radius: 8px;
            min-height: 46px;
        }
        
        .select2-container--default.select2-container--focus .select2-selection--multiple {
            border-color: var(--primary-color);
        }
        
        .employee-card {
            border: 1px solid #e1e5eb;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            transition: all 0.3s;
        }
        
        .employee-card:hover {
            border-color: var(--primary-color);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .employee-card.selected {
            border-color: var(--primary-color);
            background-color: rgba(52, 152, 219, 0.1);
        }
        
        .employee-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-right: 15px;
        }
        
        .timeline-preview {
            margin-top: 20px;
        }
        
        .progress {
            height: 10px;
            border-radius: 5px;
        }
        
        .date-preview {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 0.9rem;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- En-tête de page -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-project-diagram me-2"></i>Créer un Nouveau Projet</h1>
                    <p class="mt-2">Planifiez et lancez un nouveau projet de construction</p>
                </div>
                <div>
                    <a href="{{ route('projects.index') }}" class="btn btn-light">
                        <i class="fas fa-arrow-left me-1"></i> Retour à la liste
                    </a>
                </div>
            </div>
        </div>

        <!-- Indicateur de progression -->
        <div class="step-progress mb-5">
            <div class="step active">
                1
                <span class="step-label">Informations de base</span>
            </div>
            <div class="step">
                2
                <span class="step-label">Parties prenantes</span>
            </div>
            <div class="step">
                3
                <span class="step-label">Équipe</span>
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
                        <i class="fas fa-project-diagram me-2"></i>Informations du Projet
                    </div>
                    <div class="card-body">
                        <form action="{{ route('projects.store') }}" method="POST" id="projectForm">
                            @csrf
                            
                            <!-- Section informations de base -->
                            <div class="form-section">
                                <h3 class="form-section-title">Informations de Base</h3>
                                <div class="row">
                                    <div class="col-md-8 mb-3">
                                        <label for="project_name" class="form-label required-field">Nom du Projet</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                            <input type="text" class="form-control" id="project_name" name="project_name" value="{{ old('project_name') }}" required placeholder="Ex: Résidence Les Jardins">
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="status" class="form-label">Statut</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-tasks"></i></span>
                                            <select class="form-select" id="status" name="status">
                                                <option value="Planifié" {{ old('status') == 'Planifié' ? 'selected' : '' }}>Planifié</option>
                                                <option value="En cours" {{ old('status') == 'En cours' ? 'selected' : '' }}>En cours</option>
                                                <option value="En pause" {{ old('status') == 'En pause' ? 'selected' : '' }}>En pause</option>
                                                <option value="Terminé" {{ old('status') == 'Terminé' ? 'selected' : '' }}>Terminé</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="start_date" class="form-label">Date de début</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-calendar-plus"></i></span>
                                            <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old('start_date') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="duration" class="form-label required-field">Durée (jours)</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                            <input type="number" class="form-control" id="duration" name="duration" value="{{ old('duration') }}" required min="1" placeholder="Ex: 90">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="timeline-preview" id="timeline-preview">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Calendrier du projet:</span>
                                        <span id="end-date">Sélectionnez une date de début</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="date-preview">
                                        <span id="start-date-preview">Date de début</span>
                                        <span id="end-date-preview">Date de fin</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Section budget -->
                            <div class="form-section">
                                <h3 class="form-section-title">Budget et Financement</h3>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="budget" class="form-label required-field">Budget (€)</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-euro-sign"></i></span>
                                            <input type="number" step="0.01" class="form-control" id="budget" name="budget" value="{{ old('budget') }}" required min="0" placeholder="Ex: 150000.00">
                                        </div>
                                        <div class="budget-preview">
                                            <h6>Répartition budgétaire:</h6>
                                            <div>Main d'œuvre: <span id="labor-cost">0,00 €</span></div>
                                            <div>Matériaux: <span id="materials-cost">0,00 €</span></div>
                                            <div>Frais divers: <span id="other-cost">0,00 €</span></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="currency" class="form-label">Devise</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-money-bill-wave"></i></span>
                                            <select class="form-select" id="currency" name="currency">
                                                <option value="EUR" selected>Euro (€)</option>
                                                <option value="USD">Dollar US ($)</option>
                                                <option value="GBP">Livre Sterling (£)</option>
                                                <option value="MAD">Dirham Marocain (MAD)</option>
                                            </select>
                                        </div>
                                        
                                        <div class="mt-3">
                                            <label for="priority" class="form-label">Priorité</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-exclamation-circle"></i></span>
                                                <select class="form-select" id="priority" name="priority">
                                                    <option value="Faible" {{ old('priority') == 'Faible' ? 'selected' : '' }}>Faible</option>
                                                    <option value="Moyenne" selected>Moyenne</option>
                                                    <option value="Élevée" {{ old('priority') == 'Élevée' ? 'selected' : '' }}>Élevée</option>
                                                    <option value="Urgente" {{ old('priority') == 'Urgente' ? 'selected' : '' }}>Urgente</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Section parties prenantes -->
                            <div class="form-section">
                                <h3 class="form-section-title">Parties Prenantes</h3>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="entreprise_construction_id" class="form-label required-field">Entreprise de Construction</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-building"></i></span>
                                            <select class="form-select" id="entreprise_construction_id" name="entreprise_construction_id" required>
                                                <option value="">Sélectionnez une entreprise</option>
                                                @foreach($companies as $company)
                                                    <option value="{{ $company->id }}" {{ old('entreprise_construction_id') == $company->id ? 'selected' : '' }}>
                                                        {{ $company->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="client_id" class="form-label required-field">Client</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-user-tie"></i></span>
                                            <select class="form-select" id="client_id" name="client_id" required>
                                                <option value="">Sélectionnez un client</option>
                                                @foreach($clients as $client)
                                                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                                        {{ $client->name }} ({{ $client->client_type }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description du Projet</label>
                                    <textarea class="form-control" id="description" name="description" rows="3" placeholder="Décrivez brièvement le projet...">{{ old('description') }}</textarea>
                                </div>
                            </div>
                            
                            <!-- Section équipe -->
                            <div class="form-section">
                                <h3 class="form-section-title">Équipe du Projet</h3>
                                <div class="mb-3">
                                    <label for="employees" class="form-label">Assigner des Employés</label>
                                    <select class="form-control" id="employees" name="employees[]" multiple>
                                        @foreach($employees as $employee)
                                            <option value="{{ $employee->id }}">{{ $employee->name }} - {{ $employee->position }}</option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Sélectionnez un ou plusieurs employés</small>
                                </div>
                                
                                <div id="selected-employees" class="mt-3">
                                    <h6>Employés sélectionnés:</h6>
                                    <div id="employees-list" class="d-flex flex-wrap gap-2">
                                        <span class="text-muted">Aucun employé sélectionné</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Boutons d'action -->
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="{{ route('projects.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i> Annuler
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Créer le Projet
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
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Renseignez au minimum le nom, le budget, la durée et les parties prenantes</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Les champs marqués d'un * sont obligatoires</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Assignez des employés pour mieux gérer les ressources</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5><i class="fas fa-info-circle text-primary me-2"></i>Types de Projets</h5>
                                <ul class="list-unstyled">
                                    <li><strong>Résidentiel:</strong> Maisons, appartements</li>
                                    <li><strong>Commercial:</strong> Bureaux, centres commerciaux</li>
                                    <li><strong>Industriel:</strong> Usines, entrepôts</li>
                                    <li><strong>Infrastructure:</strong> Routes, ponts, réseaux</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialiser Select2
            $('#employees').select2({
                placeholder: "Sélectionnez des employés",
                allowClear: true,
                width: '100%'
            });
            
            // Mettre à jour la liste des employés sélectionnés
            $('#employees').on('change', function() {
                const selectedOptions = $(this).find('option:selected');
                const employeesList = $('#employees-list');
                
                employeesList.empty();
                
                if (selectedOptions.length > 0) {
                    selectedOptions.each(function() {
                        const employeeText = $(this).text();
                        employeesList.append(`
                            <span class="badge bg-primary">${employeeText}</span>
                        `);
                    });
                } else {
                    employeesList.html('<span class="text-muted">Aucun employé sélectionné</span>');
                }
            });
            
            // Calcul de la date de fin
            const startDateInput = document.getElementById('start_date');
            const durationInput = document.getElementById('duration');
            const endDateElement = document.getElementById('end-date');
            const startDatePreview = document.getElementById('start-date-preview');
            const endDatePreview = document.getElementById('end-date-preview');
            const progressBar = document.querySelector('.progress-bar');
            
            function updateEndDate() {
                const startDate = startDateInput.value;
                const duration = parseInt(durationInput.value) || 0;
                
                if (startDate && duration > 0) {
                    const start = new Date(startDate);
                    const end = new Date(start);
                    end.setDate(start.getDate() + duration);
                    
                    const options = { day: '2-digit', month: '2-digit', year: 'numeric' };
                    endDateElement.textContent = end.toLocaleDateString('fr-FR', options);
                    startDatePreview.textContent = start.toLocaleDateString('fr-FR', options);
                    endDatePreview.textContent = end.toLocaleDateString('fr-FR', options);
                    
                    // Mise à jour de la barre de progression
                    progressBar.style.width = '0%';
                    progressBar.textContent = '0%';
                } else {
                    endDateElement.textContent = 'Sélectionnez une date de début';
                    startDatePreview.textContent = 'Date de début';
                    endDatePreview.textContent = 'Date de fin';
                    progressBar.style.width = '0%';
                    progressBar.textContent = '0%';
                }
            }
            
            startDateInput.addEventListener('change', updateEndDate);
            durationInput.addEventListener('input', updateEndDate);
            
            // Calcul de la répartition budgétaire
            const budgetInput = document.getElementById('budget');
            const laborCostElement = document.getElementById('labor-cost');
            const materialsCostElement = document.getElementById('materials-cost');
            const otherCostElement = document.getElementById('other-cost');
            
            function updateBudgetDistribution() {
                const budget = parseFloat(budgetInput.value) || 0;
                const laborCost = budget * 0.5; // 50% pour la main d'œuvre
                const materialsCost = budget * 0.35; // 35% pour les matériaux
                const otherCost = budget * 0.15; // 15% pour les frais divers
                
                laborCostElement.textContent = laborCost.toLocaleString('fr-FR', { 
                    minimumFractionDigits: 2, 
                    maximumFractionDigits: 2 
                }) + ' €';
                
                materialsCostElement.textContent = materialsCost.toLocaleString('fr-FR', { 
                    minimumFractionDigits: 2, 
                    maximumFractionDigits: 2 
                }) + ' €';
                
                otherCostElement.textContent = otherCost.toLocaleString('fr-FR', { 
                    minimumFractionDigits: 2, 
                    maximumFractionDigits: 2 
                }) + ' €';
            }
            
            budgetInput.addEventListener('input', updateBudgetDistribution);
            
            // Validation du formulaire
            const form = document.getElementById('projectForm');
            form.addEventListener('submit', function(e) {
                let isValid = true;
                const requiredFields = form.querySelectorAll('[required]');
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('is-invalid');
                    } else {
                        field.classList.remove('is-invalid');
                    }
                });
                
                // Validation spécifique pour le budget
                const budget = parseFloat(budgetInput.value);
                if (isNaN(budget) || budget < 0) {
                    isValid = false;
                    budgetInput.classList.add('is-invalid');
                } else {
                    budgetInput.classList.remove('is-invalid');
                }
                
                // Validation spécifique pour la durée
                const duration = parseInt(durationInput.value);
                if (isNaN(duration) || duration < 1) {
                    isValid = false;
                    durationInput.classList.add('is-invalid');
                } else {
                    durationInput.classList.remove('is-invalid');
                }
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Veuillez remplir correctement tous les champs obligatoires');
                }
            });
            
            // Initialiser les calculs
            updateEndDate();
            updateBudgetDistribution();
        });
    </script>
</body>
</html>