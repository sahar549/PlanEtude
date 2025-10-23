<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Plan d'Étude Détaillé - {{ $filiere->nom }}</title>
    <style>
        body { 
            font-family: DejaVu Sans, sans-serif; 
            margin: 20px;
            line-height: 1.4;
        }
        h1 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        h2 { color: #34495e; margin-top: 25px; }
        h3 { color: #16a085; margin-top: 20px; }
        h4 { color: #27ae60; margin-top: 15px; }
        h5 { color: #2980b9; margin-top: 12px; }
        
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
        
        .section { 
            margin-bottom: 30px; 
            page-break-inside: avoid;
        }
        .ue { 
            margin-bottom: 25px; 
            padding: 15px;
            border-left: 4px solid #3498db;
            background-color: #f8f9fa;
        }
        .ecue { 
            margin-bottom: 20px; 
            padding: 15px;
            border: 1px solid #e9ecef;
            border-radius: 5px;
            background-color: #ffffff;
        }
        
        .header-info {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        ul {
            margin: 8px 0;
            padding-left: 20px;
        }
        li {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="header-info">
        <h1>Plan d'Étude Détaillé - {{ $filiere->nom }}</h1>
        <p><strong>Code:</strong> {{ $filiere->code }} | <strong>Niveau:</strong> {{ $filiere->niveau }}</p>
        <p><strong>Date de génération:</strong> {{ $generated_at->format('d/m/Y H:i') }}</p>
        <p><strong>Total Crédits:</strong> {{ $total_credits }} | <strong>Total Heures:</strong> {{ $total_heures }}h</p>
    </div>
    
    @foreach($semestres as $semestre)
    <div class="section">
        <h2>{{ $semestre['nom'] }}</h2>
        <p><strong>Total Semestre:</strong> {{ $semestre['total_credits_semestre'] }} crédits | {{ $semestre['total_heures_semestre'] }}h</p>
        
        @foreach($semestre['ues'] as $ue)
        <div class="ue">
            <h3>UE: {{ $ue['titre'] }} ({{ $ue['type'] }})</h3>
            <p><strong>Total UE:</strong> {{ $ue['total_heures_ue'] }}h - {{ $ue['total_credits_ue'] }} crédits</p>
            
            @foreach($ue['ecues'] as $ecue)
            <div class="ecue">
                <h4>ECUE: {{ $ecue['titre'] }} ({{ $ecue['code'] }})</h4>
                
                <table>
                    <tr>
                        <th>Heures Cours</th>
                        <th>Heures TD</th>
                        <th>Heures TP</th>
                        <th>Total Heures</th>
                        <th>Crédits</th>
                        <th>Coefficient</th>
                        <th>Statut</th>
                    </tr>
                    <tr>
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
                </table>
                
                <p><strong>Régime:</strong> {{ $ecue['regime'] }} | <strong>Méthode d'évaluation:</strong> {{ $ecue['methode_eval'] }}</p>
                
                @if($options['includeObjectifs'] && !empty($ecue['objectifs']))
                <h5>Objectifs:</h5>
                <ul>
                    @foreach($ecue['objectifs'] as $objectif)
                    <li>{{ $objectif }}</li>
                    @endforeach
                </ul>
                @endif
                
                @if($options['includePrerequis'] && !empty($ecue['prerequis']))
                <h5>Prérequis:</h5>
                <ul>
                    @foreach($ecue['prerequis'] as $prerequis)
                    <li>{{ $prerequis }}</li>
                    @endforeach
                </ul>
                @endif
                
                @if($options['includeDescriptifs'] && !empty($ecue['descriptifs']))
                <h5>Descriptifs:</h5>
                <ul>
                    @foreach($ecue['descriptifs'] as $descriptif)
                    <li>{{ $descriptif }}</li>
                    @endforeach
                </ul>
                @endif
            </div>
            @endforeach
        </div>
        @endforeach
    </div>
    @endforeach
    
    <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #bdc3c7; text-align: center;">
        <p>Généré le {{ $generated_at->format('d/m/Y à H:i') }} | {{ $filiere->nom }}</p>
    </div>
</body>
</html>