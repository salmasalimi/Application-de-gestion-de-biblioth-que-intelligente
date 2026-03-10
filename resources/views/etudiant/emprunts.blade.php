@extends('layouts.etudiant')

@section('title', 'Mes Emprunts')

@section('contents')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary">
            <h4 class="m-0 font-weight-bold text-white">
                <i class="fas fa-book-reader mr-2"></i>Mes Emprunts
            </h4>
        </div>
        
        <div class="card-body">
            @if($emprunts->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-book-open fa-4x text-gray-300 mb-3"></i>
                <h5 class="text-gray-500">Vous n'avez aucun livre emprunté</h5>
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th>Titre</th>
                            <th>Auteur</th>
                            <th>Photo</th>
                            <th>Date d'emprunt</th>
                            <th>Date retour prévue</th>
                            <th>Date retour effective</th>
                            <th>Pénalité</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($emprunts as $livre)
                        <tr>
                            <td class="font-weight-bold">{{ $livre->titre }}</td>
                            <td>{{ $livre->auteur }}</td>
                            <td>
                                <img src="{{ asset('storage/' . $livre->photo) }}" 
                                     alt="Couverture de {{ $livre->titre }}" 
                                     class="img-thumbnail" style="width: 60px; height: 80px; object-fit: cover;">
                            </td>
                            <td>{{ $livre->pivot->date_emprunt }}</td>
                            <td>{{ $livre->pivot->date_retour_prevue ?? 'N/A' }}</td>
                            <td>{{ $livre->pivot->date_retour_effective ?? 'N/A' }}</td>
                            <td>{{ $livre->pivot->penalite ?? '0.00' }} dh</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    /* Polices élégantes */
    @import url('https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@400;600&family=Montserrat:wght@300;400;600&display=swap');
    
    :root {
        /* Palette bibliothèque vintage */
        --leather-dark:rgb(154, 117, 92);
        --leather-light: #6d4c41;
        --paper-cream: #f5f5f0;
        --ink-dark: #2a2118;
        --gold-accent: #c9a227;
        --green-accent: #4a6b57;
    }
    
    body {
        font-family: 'Crimson Pro', serif;
        color: var(--ink-dark);
        background-color: #f9f7f3;
    }
    
    .card {
        border: none;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border-radius: 8px;
        overflow: hidden;
        background-color: var(--paper-cream);
    }
    
    .card-header {
        background: linear-gradient(135deg, var(--leather-dark), var(--leather-light));
        font-family: 'Montserrat', sans-serif;
        letter-spacing: 0.5px;
        border-bottom: 3px solid var(--gold-accent);
    }
    
    .card-header h4 {
        font-weight: 600;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
    }
    
    .img-thumbnail {
        border: 2px solid #e0d6c2;
        border-radius: 4px;
        padding: 3px;
        background-color: white;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
    }
    
    .img-thumbnail:hover {
        transform: scale(1.05);
        border-color: var(--gold-accent);
    }
    
    .table {
        font-size: 0.95rem;
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .table thead th {
        background-color: var(--green-accent);
        color: white;
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
        padding: 12px 15px;
    }
    
    .table tbody tr {
        transition: all 0.2s ease;
    }
    
    .table tbody tr:hover {
        background-color: rgba(74, 107, 87, 0.05);
    }
    
    .table td {
        padding: 12px 15px;
        border-bottom: 1px solid #e0d6c2;
        vertical-align: middle;
    }
    
    .font-weight-bold {
        color: var(--leather-light);
    }
    
    .text-center.py-5 {
        color: #7a6b5f;
    }
    
    .text-gray-500 {
        color: #9c8d81 !important;
    }
    
    /* Style pour les dates et pénalités */
    td:nth-child(4), td:nth-child(5), td:nth-child(6) {
        font-family: 'Montserrat', sans-serif;
        font-weight: 300;
        color: #5a4a42;
    }
    
    td:nth-child(7) {
        font-weight: 600;
        color: var(--leather-light);
    }
    
    /* Style responsive */
    @media (max-width: 768px) {
        .table-responsive {
            border: 1px solid #e0d6c2;
            border-radius: 6px;
        }
        
        .table thead {
            display: none;
        }
        
        .table tr {
            display: block;
            margin-bottom: 1.5rem;
            border: 1px solid #e0d6c2;
            border-radius: 6px;
            padding: 0.5rem;
            background-color: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        
        .table td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #f0e6d8;
            padding: 0.75rem;
        }
        
        .table td::before {
            content: attr(data-label);
            font-weight: 600;
            margin-right: 1rem;
            color: var(--leather-light);
            font-family: 'Montserrat', sans-serif;
            font-size: 0.85rem;
            min-width: 120px;
        }
        
        .table td:last-child {
            border-bottom: 0;
        }
        
        .img-thumbnail {
            width: 50px !important;
            height: 70px !important;
        }
    }
    
    /* Animation subtile */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .table tbody tr {
        animation: fadeIn 0.4s ease forwards;
    }
    
    .table tbody tr:nth-child(1) { animation-delay: 0.1s; }
    .table tbody tr:nth-child(2) { animation-delay: 0.2s; }
    .table tbody tr:nth-child(3) { animation-delay: 0.3s; }
    /* Continuez selon le nombre de lignes attendues */
</style>
<script>
    // Ajouter des labels pour le responsive
    document.addEventListener('DOMContentLoaded', function() {
        const headers = ['Titre', 'Auteur', 'Photo', 'Date d\'emprunt', 'Date retour prévue', 'Date retour effective', 'Pénalité'];
        document.querySelectorAll('tbody tr').forEach(row => {
            const cells = row.querySelectorAll('td');
            cells.forEach((cell, index) => {
                cell.setAttribute('data-label', headers[index]);
            });
        });
    });
</script>
@endsection