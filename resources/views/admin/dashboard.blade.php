
@extends('layouts.app')

@section('title', 'Dashboard')

@section('contents')
    <style>
        /* Reset basique */
       
       
        h1 {
            text-align: center;
            color: #34495e;
            margin-bottom: 40px;
        }
        .dashboard {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }
        .card {
            background: white;
            box-shadow: 0 4px 10px rgb(0 0 0 / 0.1);
            border-radius: 12px;
            width: 260px;
            padding: 25px 30px;
            text-align: center;
            transition: transform 0.3s ease;
            cursor: default;
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 20px rgb(0 0 0 / 0.15);
        }
        .card .icon {
            font-size: 50px;
            margin-bottom: 15px;
        }
        .users { color: #3498db; }
        .livres { color: #2ecc71; }
        .emprunts { color: #e67e22; }
        .count {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #2c3e50;
        }
        .label {
            font-size: 18px;
            font-weight: 600;
            color: #7f8c8d;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }
    </style>

    <h1>Tableau de bord Admin</h1>
    <div class="dashboard">
        <div class="card users">
            <div class="icon">👥</div>
            <div class="count">{{ $totalUsers }}</div>
            <div class="label">Utilisateurs</div>
        </div>
        <div class="card livres">
            <div class="icon">📚</div>
            <div class="count">{{ $totalLivres }}</div>
            <div class="label">Livres</div>
        </div>
        <div class="card emprunts">
            <div class="icon">📖</div>
            <div class="count">{{ $totalEmprunts }}</div>
            <div class="label">Emprunts</div>
        </div>
    </div>
@endsection