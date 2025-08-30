<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Clients - Système de Gestion</title>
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
        
        .client-type-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .type-individual {
            background-color: rgba(52, 152, 219, 0.2);
            color: var(--primary-color);
        }
        
        .type-corporate {
            background-color: rgba(46, 204, 113, 0.2);
            color: #2ecc71;
        }
        
        .type-government {
            background-color: rgba(155, 89, 182, 0.2);
            color: #9b59b6;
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
    </style>
</head>
<body>
    <div class="container">
        <!-- En-tête de page -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-users me-2"></i>Gestion des Clients</h1>
                    <p class="mt-2">Consultez et gérez tous vos clients en un seul endroit</p>
                </div>
                <div>
                    <a href="{{ route('clients.create') }}" class="btn btn-light">
                        <i class="fas fa-plus me-1"></i> Nouveau Client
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
                    <div class="stats-number" id="total-clients">{{ $clients->count() }}</div>
                    <div class="stats-label">Clients Totaux</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="stats-number" id="individual-clients">{{ $clients->where('client_type', 'Individual')->count() }}</div>
                    <div class="stats-label">Clients Individuels</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="stats-number" id="corporate-clients">{{ $clients->where('client_type', 'Corporate')->count() }}</div>
                    <div class="stats-label">Clients Entreprises</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-landmark"></i>
                    </div>
                    <div class="stats-number" id="government-clients">{{ $clients->where('client_type', 'Government')->count() }}</div>
                    <div class="stats-label">Clients Gouvernement</div>
                </div>
            </div>
        </div>

        <!-- Carte principale avec tableau -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-list me-2"></i>Liste des Clients
                </div>
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" id="search-input" placeholder="Rechercher un client..." style="max-width: 250px;">
                </div>
            </div>
            <div class="card-body">
                @if($clients->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover" id="clients-table">
                        <thead>
                            <tr>
                                <th>#ID</th>
                                <th>Nom</th>
                                <th>Type</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Projets</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($clients as $client)
                            <tr>
                                <td><strong>#{{ $client->id }}</strong></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            {{ substr($client->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $client->name }}</div>
                                            <small class="text-muted">{{ $client->company ?? 'Aucune entreprise' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($client->client_type == 'Individual')
                                        <span class="client-type-badge type-individual">Individuel</span>
                                    @elseif($client->client_type == 'Corporate')
                                        <span class="client-type-badge type-corporate">Entreprise</span>
                                    @else
                                        <span class="client-type-badge type-government">Gouvernement</span>
                                    @endif
                                </td>
                                <td>{{ $client->email ?? 'N/A' }}</td>
                                <td>{{ $client->phone ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-primary rounded-pill">{{ $client->projects->count() }}</span>
                                </td>
                                <td class="action-buttons">
                                    <a href="{{ route('clients.show', $client) }}" class="btn btn-sm btn-info" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-warning" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce client?')">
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
                    <h4>Aucun client trouvé</h4>
                    <p>Vous n'avez pas encore de clients dans votre système.</p>
                    <a href="{{ route('clients.create') }}" class="btn btn-primary mt-3">
                        <i class="fas fa-plus me-1"></i> Ajouter votre premier client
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
            const tableRows = document.querySelectorAll('#clients-table tbody tr');
            
            searchInput.addEventListener('input', function() {
                const searchText = this.value.toLowerCase();
                let visibleCount = 0;
                let individualCount = 0;
                let corporateCount = 0;
                let governmentCount = 0;
                
                tableRows.forEach(row => {
                    const clientName = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                    const clientEmail = row.querySelector('td:nth-child(4)').textContent.toLowerCase();
                    const clientType = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                    
                    if (clientName.includes(searchText) || clientEmail.includes(searchText) || clientType.includes(searchText)) {
                        row.style.display = '';
                        visibleCount++;
                        
                        // Compter les types de clients visibles
                        if (clientType.includes('individuel')) individualCount++;
                        else if (clientType.includes('entreprise')) corporateCount++;
                        else if (clientType.includes('gouvernement')) governmentCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });
                
                // Mettre à jour les statistiques
                document.getElementById('total-clients').textContent = visibleCount;
                document.getElementById('individual-clients').textContent = individualCount;
                document.getElementById('corporate-clients').textContent = corporateCount;
                document.getElementById('government-clients').textContent = governmentCount;
            });
            
            // Confirmation de suppression
            const deleteButtons = document.querySelectorAll('form button.btn-danger');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!confirm('Êtes-vous sûr de vouloir supprimer ce client? Cette action est irréversible.')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</body>
</html>