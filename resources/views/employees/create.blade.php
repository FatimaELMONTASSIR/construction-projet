<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un Employé - Système de Gestion</title>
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
        
        .salary-preview {
            background-color: rgba(52, 152, 219, 0.1);
            border-radius: 8px;
            padding: 15px;
            margin-top: 10px;
        }
        
        .salary-preview h6 {
            color: var(--primary-color);
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- En-tête de page -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-user-plus me-2"></i>Créer un Nouvel Employé</h1>
                    <p class="mt-2">Ajoutez un nouvel employé à votre système de gestion</p>
                </div>
                <div>
                    <a href="{{ route('employees.index') }}" class="btn btn-light">
                        <i class="fas fa-arrow-left me-1"></i> Retour à la liste
                    </a>
                </div>
            </div>
        </div>

        <!-- Indicateur de progression -->
        <div class="step-progress mb-5">
            <div class="step active">
                1
                <span class="step-label">Informations personnelles</span>
            </div>
            <div class="step">
                2
                <span class="step-label">Poste et département</span>
            </div>
            <div class="step">
                3
                <span class="step-label">Rémunération</span>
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
                        <i class="fas fa-user-tie me-2"></i>Informations de l'Employé
                    </div>
                    <div class="card-body">
                        <form action="{{ route('employees.store') }}" method="POST" id="employeeForm">
                            @csrf
                            
                            <!-- Section informations personnelles -->
                            <div class="form-section">
                                <h3 class="form-section-title">Informations Personnelles</h3>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label required-field">Nom complet</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required placeholder="Ex: Dupont Martin">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label required-field">Adresse Email</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required placeholder="Ex: martin.dupont@example.com">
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
                                        <label for="address" class="form-label">Adresse</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                            <input type="text" class="form-control" id="address" name="address" value="{{ old('address') }}" placeholder="Ex: 123 Avenue de la République">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Section poste et département -->
                            <div class="form-section">
                                <h3 class="form-section-title">Poste et Département</h3>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="position" class="form-label required-field">Poste</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-briefcase"></i></span>
                                            <input type="text" class="form-control" id="position" name="position" value="{{ old('position') }}" required placeholder="Ex: Chef de projet">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="department" class="form-label">Département</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-building"></i></span>
                                            <select class="form-select" id="department" name="department">
                                                <option value="">Sélectionnez un département</option>
                                                <option value="Construction" {{ old('department') == 'Construction' ? 'selected' : '' }}>Construction</option>
                                                <option value="Design" {{ old('department') == 'Design' ? 'selected' : '' }}>Design</option>
                                                <option value="Finance" {{ old('department') == 'Finance' ? 'selected' : '' }}>Finance</option>
                                                <option value="Ressources Humaines" {{ old('department') == 'Ressources Humaines' ? 'selected' : '' }}>Ressources Humaines</option>
                                                <option value="Marketing" {{ old('department') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                                                <option value="Technologie" {{ old('department') == 'Technologie' ? 'selected' : '' }}>Technologie</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="hire_date" class="form-label">Date d'embauche</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                            <input type="date" class="form-control" id="hire_date" name="hire_date" value="{{ old('hire_date') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="status" class="form-label">Statut</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-user-check"></i></span>
                                            <select class="form-select" id="status" name="status">
                                                <option value="Actif" {{ old('status') == 'Actif' ? 'selected' : '' }}>Actif</option>
                                                <option value="Inactif" {{ old('status') == 'Inactif' ? 'selected' : '' }}>Inactif</option>
                                                <option value="Congé" {{ old('status') == 'Congé' ? 'selected' : '' }}>Congé</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Section rémunération -->
                            <div class="form-section">
                                <h3 class="form-section-title">Rémunération</h3>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="salary" class="form-label required-field">Salaire mensuel (€)</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-euro-sign"></i></span>
                                            <input type="number" step="0.01" class="form-control" id="salary" name="salary" value="{{ old('salary') }}" required placeholder="Ex: 2500.00" min="0">
                                        </div>
                                        <div class="salary-preview">
                                            <h6>Prévisualisation:</h6>
                                            <div>Salaire annuel: <span id="annual-salary">0,00 €</span></div>
                                            <div>Salaire horaire (35h/semaine): <span id="hourly-salary">0,00 €</span></div>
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
                                            <label for="payment_frequency" class="form-label">Fréquence de paiement</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-calendar-day"></i></span>
                                                <select class="form-select" id="payment_frequency" name="payment_frequency">
                                                    <option value="Mensuel" selected>Mensuel</option>
                                                    <option value="Hebdomadaire">Hebdomadaire</option>
                                                    <option value="Bimensuel">Bimensuel</option>
                                                    <option value="Trimestriel">Trimestriel</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Section informations supplémentaires -->
                            <div class="form-section">
                                <h3 class="form-section-title">Informations Supplémentaires</h3>
                                <div class="mb-3">
                                    <label for="qualifications" class="form-label">Qualifications</label>
                                    <textarea class="form-control" id="qualifications" name="qualifications" rows="2" placeholder="Diplômes, certifications...">{{ old('qualifications') }}</textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="experience" class="form-label">Expérience (années)</label>
                                    <input type="number" class="form-control" id="experience" name="experience" value="{{ old('experience') }}" min="0" max="50" placeholder="Ex: 5">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="notes" class="form-label">Notes</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Notes supplémentaires sur l'employé">{{ old('notes') }}</textarea>
                                </div>
                            </div>
                            
                            <!-- Boutons d'action -->
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i> Annuler
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Créer l'Employé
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
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Renseignez au minimum le nom, l'email, le poste et le salaire</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Les champs marqués d'un * sont obligatoires</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Un email valide facilite la communication</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5><i class="fas fa-info-circle text-primary me-2"></i>Types de Postes</h5>
                                <ul class="list-unstyled">
                                    <li><strong>Ouvrier:</strong> Personnel de construction</li>
                                    <li><strong>Chef de chantier:</strong> Supervision des travaux</li>
                                    <li><strong>Ingénieur:</strong> Conception et planification</li>
                                    <li><strong>Administratif:</strong> Gestion et support</li>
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
            // Calcul du salaire annuel et horaire
            const salaryInput = document.getElementById('salary');
            const annualSalary = document.getElementById('annual-salary');
            const hourlySalary = document.getElementById('hourly-salary');
            
            function calculateSalaryPreview() {
                const monthlySalary = parseFloat(salaryInput.value) || 0;
                const annual = monthlySalary * 12;
                const hourly = monthlySalary / (35 * 4.33); // 35h/semaine, 4.33 semaines/mois
                
                annualSalary.textContent = annual.toLocaleString('fr-FR', { 
                    minimumFractionDigits: 2, 
                    maximumFractionDigits: 2 
                }) + ' €';
                
                hourlySalary.textContent = hourly.toLocaleString('fr-FR', { 
                    minimumFractionDigits: 2, 
                    maximumFractionDigits: 2 
                }) + ' €';
            }
            
            salaryInput.addEventListener('input', calculateSalaryPreview);
            
            // Initialiser le calcul
            calculateSalaryPreview();
            
            // Validation du formulaire
            const form = document.getElementById('employeeForm');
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
                
                // Validation spécifique pour le salaire
                const salary = parseFloat(salaryInput.value);
                if (isNaN(salary) || salary < 0) {
                    isValid = false;
                    salaryInput.classList.add('is-invalid');
                } else {
                    salaryInput.classList.remove('is-invalid');
                }
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Veuillez remplir correctement tous les champs obligatoires');
                }
            });
        });
    </script>
</body>
</html>