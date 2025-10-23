<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Plan d'Étude - {{ $filiere->nom }}</title>
    <style>
        body { 
            font-family: DejaVu Sans, sans-serif; 
            margin: 20px;
            line-height: 1.4;
        }
        h1 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        h2 { color: #34495e; margin-top: 25px; }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 15px 0;
            font-size: 14px;
        }
        th, td { 
            border: 1px solid #bdc3c7; 
            padding: 10px; 
            text-align: left; 
        }
        th { 
            background-color: #ecf0f1; 
            font-weight: bold;
        }
        
        .header-info {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            margin-right: 5px;
        }
        .badge-success { background-color: #27ae60; color: white; }
        .badge-info { background-color: #3498db; color: white; }
    </style>
</head>
<body>
    <div class="header-info">
        <h1>Plan d'Étude - {{ $filiere->nom }}</h1>
        <p><strong>Code:</strong> {{ $filiere->code }} | <strong>Niveau:</strong> {{ $filiere->niveau }}</p>
        <p><strong>Date de génération:</strong> {{ $generated_at->format('d/m/Y H:i') }}</p>
        <p><strong>Total Crédits:</strong> 
            <span class="badge badge-info">{{ $total_credits }}</span> | 
            <strong>Total Heures:</strong> 
            <span class="badge badge-info">{{ $total_heures }}h</span>
        </p>
    </div>
    
    @foreach($semestres as $semestre)
    <div class="section">
        <h2>{{ $semestre['nom'] }}</h2>
        <p><strong>Total Semestre:</strong> 
            <span class="badge badge-success">{{ $semestre['total_credits_semestre'] }} crédits</span> | 
            <span class="badge badge-success">{{ $semestre['total_heures_semestre'] }}h</span>
        </p>
        
        <table>
            <thead>
                <tr>
                    <th>UE</th>
                    <th>ECUE</th>
                    <th>Code</th>
                    <th>HC</th>
                    <th>HTD</th>
                    <th>HTP</th>
                    <th>Total Heures</th>
                    <th>Crédits</th>
                    <th>Coefficient</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($semestre['ues'] as $ue)
                    @foreach($ue['ecues'] as $ecue)
                    <tr>
                        <td><strong>{{ $ue['titre'] }}</strong></td>
                        <td>{{ $ecue['titre'] }}</td>
                        <td>{{ $ecue['code'] }}</td>
                        <td>{{ $ecue['hc'] }}h</td>
                        <td>{{ $ecue['htd'] }}h</td>
                        <td>{{ $ecue['htp'] }}h</td>
                        <td><strong>{{ $ecue['total_heures'] }}h</strong></td>
                        <td><strong>{{ $ecue['credit_ecu'] }}</strong></td>
                        <td>{{ $ecue['coef_ecu'] }}</td>
                        <td>
                            @if($ecue['statut'] === 'validé')
                                <span style="color: green;">✓ {{ $ecue['statut'] }}</span>
                            @elseif($ecue['statut'] === 'en_cours')
                                <span style="color: orange;">⏳ {{ $ecue['statut'] }}</span>
                            @else
                                <span style="color: blue;">📝 {{ $ecue['statut'] }}</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
    @endforeach
    
    <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #bdc3c7; text-align: center;">
        <p>Généré le {{ $generated_at->format('d/m/Y à H:i') }} | {{ $filiere->nom }}</p>
    </div>
</body>
</html>