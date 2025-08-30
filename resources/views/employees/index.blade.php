<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Employés - Système de Gestion</title>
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
        
        .position-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .position-manager {
            background-color: rgba(52, 152, 219, 0.2);
            color: var(--primary-color);
        }
        
        .position-technician {
            background-color: rgba(46, 204, 113, 0.2);
            color: #2ecc71;
        }
        
        .position-worker {
            background-color: rgba(155, 89, 182, 0.2);
            color: #9b59b6;
        }
        
        .position-admin {
            background-color: rgba(241, 196, 15, 0.2);
            color: #f1c40f;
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
        
        .salary-cell {
            font-weight: 600;
            color: var(--success-color);
        }
        
        .projects-cell {
            text-align: center;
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
    </style>
</head>
<body>
    <div class="container">
        <!-- En-tête de page -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-users me-2"></i>Gestion des Employés</h1>
                    <p class="mt-2">Consultez et gérez tous vos employés en un seul endroit</p>
                </div>
                <div>
                    <a href="{{ route('employees.create') }}" class="btn btn-light">
                        <i class="fas fa-plus me-1"></i> Nouvel Employé
                    </a>
                </div>
            </div>
        </div>

        <!-- Cartes de statistiques -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stats-number" id="total-employees">{{ $employees->count() }}</div>
                    <div class="stats-label">Employés Totaux</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stats-number" id="total-salary">{{ number_format($employees->sum('salary'), 2) }} €</div>
                    <div class="stats-label">Masse Salariale Mensuelle</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="stats-number" id="total-projects">
                        @php
                            $totalProjects = 0;
                            foreach($employees as $employee) {
                                $totalProjects += $employee->projects->count();
                            }
                            echo $totalProjects;
                        @endphp
                    </div>
                    <div class="stats-label">Projets Assignés</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stats-number" id="avg-salary">
                        @php
                            echo $employees->count() > 0 ? number_format($employees->avg('salary'), 2) : 0;
                        @endphp €
                    </div>
                    <div class="stats-label">Salaire Moyen</div>
                </div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="filter-section">
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-filter me-2"></i>Filtres par poste:</h6>
                    <div>
                        <span class="badge bg-primary filter-badge" data-position="">Tous</span>
                        <span class="badge bg-info filter-badge" data-position="Manager">Managers</span>
                        <span class="badge bg-success filter-badge" data-position="Technician">Techniciens</span>
                        <span class="badge bg-purple filter-badge" data-position="Worker">Ouvriers</span>
                        <span class="badge bg-warning filter-badge" data-position="Administrative">Administratifs</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-sort me-2"></i>Trier par:</h6>
                    <select class="form-select" id="sort-select">
                        <option value="name">Nom (A-Z)</option>
                        <option value="name_desc">Nom (Z-A)</option>
                        <option value="salary">Salaire (Croissant)</option>
                        <option value="salary_desc">Salaire (Décroissant)</option>
                        <option value="projects">Projets (Croissant)</option>
                        <option value="projects_desc">Projets (Décroissant)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Carte principale avec tableau -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-list me-2"></i>Liste des Employés
                </div>
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" id="search-input" placeholder="Rechercher un employé..." style="max-width: 250px;">
                </div>
            </div>
            <div class="card-body">
                @if($employees->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover" id="employees-table">
                        <thead>
                            <tr>
                                <th>#ID</th>
                                <th>Employé</th>
                                <th>Poste</th>
                                <th>Salaire</th>
                                <th class="projects-cell">Projets</th>
                                <th>Département</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employees as $employee)
                            <tr>
                                <td><strong>#{{ $employee->id }}</strong></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            {{ substr($employee->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $employee->name }}</div>
                                            <small class="text-muted">{{ $employee->email ?? 'N/A' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if(stripos($employee->position, 'manager') !== false)
                                        <span class="position-badge position-manager">{{ $employee->position }}</span>
                                    @elseif(stripos($employee->position, 'technician') !== false || stripos($employee->position, 'technicien') !== false)
                                        <span class="position-badge position-technician">{{ $employee->position }}</span>
                                    @elseif(stripos($employee->position, 'worker') !== false || stripos($employee->position, 'ouvrier') !== false)
                                        <span class="position-badge position-worker">{{ $employee->position }}</span>
                                    @else
                                        <span class="position-badge position-admin">{{ $employee->position }}</span>
                                    @endif
                                </td>
                                <td class="salary-cell">{{ number_format($employee->salary, 2) }} €</td>
                                <td class="projects-cell">
                                    <span class="badge bg-primary rounded-pill">{{ $employee->projects->count() }}</span>
                                </td>
                                <td>{{ $employee->department ?? 'N/A' }}</td>
                                <td>
                                    @if(isset($employee->status) && $employee->status == 'Actif')
                                        <span class="badge bg-success">Actif</span>
                                    @elseif(isset($employee->status) && $employee->status == 'Inactif')
                                        <span class="badge bg-secondary">Inactif</span>
                                    @elseif(isset($employee->status) && $employee->status == 'Congé')
                                        <span class="badge bg-warning">Congé</span>
                                    @else
                                        <span class="badge bg-info">N/A</span>
                                    @endif
                                </td>
                                <td class="action-buttons">
                                    <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-info" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-warning" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet employé?')">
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
                    <i class="fas fa-users"></i>
                    <h4>Aucun employé trouvé</h4>
                    <p>Vous n'avez pas encore d'employés dans votre système.</p>
                    <a href="{{ route('employees.create') }}" class="btn btn-primary mt-3">
                        <i class="fas fa-plus me-1"></i> Ajouter votre premier employé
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
            const tableRows = document.querySelectorAll('#employees-table tbody tr');
            const totalEmployees = document.getElementById('total-employees');
            const totalSalary = document.getElementById('total-salary');
            const totalProjects = document.getElementById('total-projects');
            const avgSalary = document.getElementById('avg-salary');
            
            // Filtres par poste
            const filterBadges = document.querySelectorAll('.filter-badge');
            let currentFilter = '';
            
            // Tri
            const sortSelect = document.getElementById('sort-select');
            
            searchInput.addEventListener('input', filterEmployees);
            
            filterBadges.forEach(badge => {
                badge.addEventListener('click', function() {
                    currentFilter = this.getAttribute('data-position');
                    filterBadges.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    filterEmployees();
                });
            });
            
            sortSelect.addEventListener('change', filterEmployees);
            
            function filterEmployees() {
                const searchText = searchInput.value.toLowerCase();
                const sortValue = sortSelect.value;
                let visibleCount = 0;
                let totalSalarySum = 0;
                let totalProjectsSum = 0;
                
                tableRows.forEach(row => {
                    const employeeName = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                    const employeePosition = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                    const employeeId = row.querySelector('td:first-child').textContent.replace('#', '');
                    
                    // Filtre par recherche
                    const matchesSearch = employeeName.includes(searchText) || 
                                         employeePosition.includes(searchText) || 
                                         employeeId.includes(searchText);
                    
                    // Filtre par position
                    const matchesFilter = currentFilter === '' || 
                                         employeePosition.includes(currentFilter.toLowerCase());
                    
                    if (matchesSearch && matchesFilter) {
                        row.style.display = '';
                        visibleCount++;
                        
                        // Calculer les totaux
                        const salary = parseFloat(row.querySelector('td:nth-child(4)').textContent.replace(' €', '').replace(' ', ''));
                        const projects = parseInt(row.querySelector('td:nth-child(5)').textContent);
                        
                        totalSalarySum += salary;
                        totalProjectsSum += projects;
                    } else {
                        row.style.display = 'none';
                    }
                });
                
                // Mettre à jour les statistiques
                totalEmployees.textContent = visibleCount;
                totalSalary.textContent = totalSalarySum.toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';
                totalProjects.textContent = totalProjectsSum;
                avgSalary.textContent = visibleCount > 0 ? (totalSalarySum / visibleCount).toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €' : '0,00 €';
                
                // Trier les lignes visibles
                sortTableRows(sortValue);
            }
            
            function sortTableRows(sortValue) {
                const tbody = document.querySelector('#employees-table tbody');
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
                        case 'salary':
                            aValue = parseFloat(a.querySelector('td:nth-child(4)').textContent.replace(' €', '').replace(' ', ''));
                            bValue = parseFloat(b.querySelector('td:nth-child(4)').textContent.replace(' €', '').replace(' ', ''));
                            return aValue - bValue;
                        case 'salary_desc':
                            aValue = parseFloat(a.querySelector('td:nth-child(4)').textContent.replace(' €', '').replace(' ', ''));
                            bValue = parseFloat(b.querySelector('td:nth-child(4)').textContent.replace(' €', '').replace(' ', ''));
                            return bValue - aValue;
                        case 'projects':
                            aValue = parseInt(a.querySelector('td:nth-child(5)').textContent);
                            bValue = parseInt(b.querySelector('td:nth-child(5)').textContent);
                            return aValue - bValue;
                        case 'projects_desc':
                            aValue = parseInt(a.querySelector('td:nth-child(5)').textContent);
                            bValue = parseInt(b.querySelector('td:nth-child(5)').textContent);
                            return bValue - aValue;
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
                    if (!confirm('Êtes-vous sûr de vouloir supprimer cet employé? Cette action est irréversible.')) {
                        e.preventDefault();
                    }
                });
            });
            
            // Activer le filtre "Tous" par défaut
            document.querySelector('.filter-badge[data-position=""]').classList.add('active');
        });
    </script>
</body>
</html>