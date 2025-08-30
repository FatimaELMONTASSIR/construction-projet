<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Projets - Système de Gestion</title>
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
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #2980b9 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 15px 20px;
            font-weight: 600;
        }
        
        .btn {
            border-radius: 8px;
            padding: 8px 16px;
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
        
        .btn-sm {
            padding: 5px 10px;
            font-size: 0.875rem;
        }
        
        .table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
        }
        
        .table th {
            background-color: #f8f9fa;
            color: var(--secondary-color);
            font-weight: 600;
            padding: 12px 15px;
            border-bottom: 2px solid var(--primary-color);
        }
        
        .table td {
            padding: 12px 15px;
            vertical-align: middle;
            border-bottom: 1px solid #e1e5eb;
        }
        
        .table tr:last-child td {
            border-bottom: none;
        }
        
        .table tr:hover {
            background-color: rgba(52, 152, 219, 0.05);
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .status-pending {
            background-color: rgba(108, 117, 125, 0.2);
            color: #6c757d;
        }
        
        .status-started {
            background-color: rgba(255, 193, 7, 0.2);
            color: #ffc107;
        }
        
        .status-finished {
            background-color: rgba(40, 167, 69, 0.2);
            color: #28a745;
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box input {
            padding-left: 40px;
            border-radius: 20px;
        }
        
        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
        
        .stats-card {
            text-align: center;
            padding: 20px;
        }
        
        .stats-icon {
            font-size: 2rem;
            margin-bottom: 15px;
            color: var(--primary-color);
        }
        
        .stats-number {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--secondary-color);
        }
        
        .stats-label {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .action-buttons .btn {
            margin-right: 5px;
        }
        
        .action-buttons .btn:last-child {
            margin-right: 0;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 0;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #e1e5eb;
        }
        
        .budget-cell {
            font-weight: 600;
            color: var(--success-color);
        }
        
        .progress-cell {
            min-width: 120px;
        }
        
        .progress {
            height: 8px;
            border-radius: 4px;
        }
        
        @media (max-width: 768px) {
            .table-responsive {
                border-radius: 10px;
                overflow: hidden;
            }
            
            .action-buttons {
                display: flex;
                flex-direction: column;
            }
            
            .action-buttons .btn {
                margin-bottom: 5px;
                margin-right: 0;
            }
        }
        
        .filter-section {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .filter-badge {
            cursor: pointer;
            margin-right: 8px;
            margin-bottom: 8px;
        }
        
        .priority-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 5px;
        }
        
        .priority-high {
            background-color: var(--danger-color);
        }
        
        .priority-medium {
            background-color: var(--warning-color);
        }
        
        .priority-low {
            background-color: var(--success-color);
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- En-tête de page -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-project-diagram me-2"></i>Gestion des Projets</h1>
                    <p class="mt-2">Suivez et gérez tous vos projets de construction</p>
                </div>
                <div>
                    <a href="{{ route('projects.create') }}" class="btn btn-light">
                        <i class="fas fa-plus me-1"></i> Nouveau Projet
                    </a>
                </div>
            </div>
        </div>

        <!-- Cartes de statistiques -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <div class="stats-number" id="total-projects">{{ $projects->count() }}</div>
                    <div class="stats-label">Projets Totaux</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stats-number" id="total-budget">{{ number_format($projects->sum('budget'), 2) }} €</div>
                    <div class="stats-label">Budget Total</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="stats-number" id="active-projects">{{ $projects->where('status', 'started')->count() }}</div>
                    <div class="stats-label">Projets Actifs</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stats-number" id="completed-projects">{{ $projects->where('status', 'finished')->count() }}</div>
                    <div class="stats-label">Projets Terminés</div>
                </div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="filter-section">
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-filter me-2"></i>Filtres par statut:</h6>
                    <div>
                        <span class="badge bg-primary filter-badge" data-status="">Tous</span>
                        <span class="badge bg-secondary filter-badge" data-status="pending">En attente</span>
                        <span class="badge bg-warning filter-badge" data-status="started">En cours</span>
                        <span class="badge bg-success filter-badge" data-status="finished">Terminés</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-sort me-2"></i>Trier par:</h6>
                    <select class="form-select" id="sort-select">
                        <option value="name">Nom (A-Z)</option>
                        <option value="name_desc">Nom (Z-A)</option>
                        <option value="budget">Budget (Croissant)</option>
                        <option value="budget_desc">Budget (Décroissant)</option>
                        <option value="duration">Durée (Croissant)</option>
                        <option value="duration_desc">Durée (Décroissant)</option>
                        <option value="status">Statut</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Carte principale avec tableau -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-list me-2"></i>Liste des Projets
                </div>
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" id="search-input" placeholder="Rechercher un projet..." style="max-width: 250px;">
                </div>
            </div>
            <div class="card-body">
                @if($projects->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover" id="projects-table">
                        <thead>
                            <tr>
                                <th>#ID</th>
                                <th>Projet</th>
                                <th>Budget</th>
                                <th>Durée</th>
                                <th>Statut</th>
                                <th>Client</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($projects as $project)
                            <tr>
                                <td><strong>#{{ $project->id }}</strong></td>
                                <td>
                                    <div class="fw-bold">{{ $project->project_name }}</div>
                                    <small class="text-muted">
                                        @if(isset($project->priority))
                                            @if($project->priority == 'Élevée' || $project->priority == 'High')
                                                <span class="priority-indicator priority-high"></span>Priorité élevée
                                            @elseif($project->priority == 'Moyenne' || $project->priority == 'Medium')
                                                <span class="priority-indicator priority-medium"></span>Priorité moyenne
                                            @else
                                                <span class="priority-indicator priority-low"></span>Priorité basse
                                            @endif
                                        @endif
                                    </small>
                                </td>
                                <td class="budget-cell">{{ number_format($project->budget, 2) }} €</td>
                                <td>{{ $project->duration }} jours</td>
                                <td>
                                    @if($project->status === 'finished')
                                        <span class="status-badge status-finished">
                                            <i class="fas fa-check-circle me-1"></i>Terminé
                                        </span>
                                    @elseif($project->status === 'started')
                                        <span class="status-badge status-started">
                                            <i class="fas fa-play-circle me-1"></i>En cours
                                        </span>
                                    @else
                                        <span class="status-badge status-pending">
                                            <i class="fas fa-clock me-1"></i>En attente
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $project->client->name }}</td>
                                <td class="action-buttons">
                                    <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-info" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-warning" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if($project->status === 'pending')
                                        <form action="{{ route('projects.start', $project) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" title="Démarrer">
                                                <i class="fas fa-play"></i>
                                            </button>
                                        </form>
                                    @elseif($project->status === 'started')
                                        <form action="{{ route('projects.finish', $project) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-primary" title="Terminer">
                                                <i class="fas fa-flag-checkered"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce projet?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <i class="fas fa-project-diagram"></i>
                    <h4>Aucun projet trouvé</h4>
                    <p>Vous n'avez pas encore de projets dans votre système.</p>
                    <a href="{{ route('projects.create') }}" class="btn btn-primary mt-3">
                        <i class="fas fa-plus me-1"></i> Créer votre premier projet
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Fonction de recherche
            const searchInput = document.getElementById('search-input');
            const tableRows = document.querySelectorAll('#projects-table tbody tr');
            const totalProjects = document.getElementById('total-projects');
            const totalBudget = document.getElementById('total-budget');
            const activeProjects = document.getElementById('active-projects');
            const completedProjects = document.getElementById('completed-projects');
            
            // Filtres par statut
            const filterBadges = document.querySelectorAll('.filter-badge');
            let currentFilter = '';
            
            // Tri
            const sortSelect = document.getElementById('sort-select');
            
            searchInput.addEventListener('input', filterProjects);
            
            filterBadges.forEach(badge => {
                badge.addEventListener('click', function() {
                    currentFilter = this.getAttribute('data-status');
                    filterBadges.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    filterProjects();
                });
            });
            
            sortSelect.addEventListener('change', filterProjects);
            
            function filterProjects() {
                const searchText = searchInput.value.toLowerCase();
                const sortValue = sortSelect.value;
                let visibleCount = 0;
                let totalBudgetSum = 0;
                let activeCount = 0;
                let completedCount = 0;
                
                tableRows.forEach(row => {
                    const projectName = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                    const projectId = row.querySelector('td:first-child').textContent.replace('#', '');
                    const projectStatus = row.querySelector('td:nth-child(5)').textContent.toLowerCase();
                    
                    // Filtre par recherche
                    const matchesSearch = projectName.includes(searchText) || projectId.includes(searchText);
                    
                    // Filtre par statut
                    const matchesFilter = currentFilter === '' || projectStatus.includes(currentFilter.toLowerCase());
                    
                    if (matchesSearch && matchesFilter) {
                        row.style.display = '';
                        visibleCount++;
                        
                        // Calculer les totaux
                        const budget = parseFloat(row.querySelector('td:nth-child(3)').textContent.replace(' €', '').replace(' ', ''));
                        totalBudgetSum += budget;
                        
                        // Compter les projets actifs et terminés
                        if (projectStatus.includes('en cours')) activeCount++;
                        if (projectStatus.includes('terminé')) completedCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });
                
                // Mettre à jour les statistiques
                totalProjects.textContent = visibleCount;
                totalBudget.textContent = totalBudgetSum.toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';
                activeProjects.textContent = activeCount;
                completedProjects.textContent = completedCount;
                
                // Trier les lignes visibles
                sortTableRows(sortValue);
            }
            
            function sortTableRows(sortValue) {
                const tbody = document.querySelector('#projects-table tbody');
                const rows = Array.from(tbody.querySelectorAll('tr:not([style*="display: none"])'));
                
                rows.sort((a, b) => {
                    let aValue, bValue;
                    
                    switch(sortValue) {
                        case 'name':
                            aValue = a.querySelector('td:nth-child(2)').textContent;
                            bValue = b.querySelector('td:nth-child(2)').textContent;
                            return aValue.localeCompare(bValue);
                        case 'name_desc':
                            aValue = a.querySelector('td:nth-child(2)').textContent;
                            bValue = b.querySelector('td:nth-child(2)').textContent;
                            return bValue.localeCompare(aValue);
                        case 'budget':
                            aValue = parseFloat(a.querySelector('td:nth-child(3)').textContent.replace(' €', '').replace(' ', ''));
                            bValue = parseFloat(b.querySelector('td:nth-child(3)').textContent.replace(' €', '').replace(' ', ''));
                            return aValue - bValue;
                        case 'budget_desc':
                            aValue = parseFloat(a.querySelector('td:nth-child(3)').textContent.replace(' €', '').replace(' ', ''));
                            bValue = parseFloat(b.querySelector('td:nth-child(3)').textContent.replace(' €', '').replace(' ', ''));
                            return bValue - aValue;
                        case 'duration':
                            aValue = parseInt(a.querySelector('td:nth-child(4)').textContent);
                            bValue = parseInt(b.querySelector('td:nth-child(4)').textContent);
                            return aValue - bValue;
                        case 'duration_desc':
                            aValue = parseInt(a.querySelector('td:nth-child(4)').textContent);
                            bValue = parseInt(b.querySelector('td:nth-child(4)').textContent);
                            return bValue - aValue;
                        case 'status':
                            aValue = a.querySelector('td:nth-child(5)').textContent;
                            bValue = b.querySelector('td:nth-child(5)').textContent;
                            return aValue.localeCompare(bValue);
                        default:
                            return 0;
                    }
                });
                
                // Réorganiser les lignes dans le tbody
                rows.forEach(row => tbody.appendChild(row));
            }
            
            // Confirmation de suppression
            const deleteButtons = document.querySelectorAll('form button.btn-danger');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!confirm('Êtes-vous sûr de vouloir supprimer ce projet? Cette action est irréversible.')) {
                        e.preventDefault();
                    }
                });
            });
            
            // Activer le filtre "Tous" par défaut
            document.querySelector('.filter-badge[data-status=""]').classList.add('active');
        });
    </script>
</body>
</html>