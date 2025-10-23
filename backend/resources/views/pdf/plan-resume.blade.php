// resources/views/pdf/plan-resume.blade.php
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Plan d'Étude Résumé - {{ $filiere->nom }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .filiere-info {
            margin-bottom: 20px;
            background-color: #f5f5f5;
            padding: 10px;
            border-radius: 5px;
        }
        .semestre {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        .semestre h3 {
            background-color: #e3f2fd;
            padding: 8px;
            margin: 0 0 10px 0;
            border-left: 4px solid #2196f3;
        }
        .ue {
            margin-bottom: 15px;
        }
        .ue h4 {
            color: #1976d2;
            margin: 0 0 8px 0;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .total-row {
            background-color: #e8f5e8;
            font-weight: bold;
        }
        .footer {
            position: fixed;
            bottom: 20px;
            right: 20px;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Plan d'Étude - {{ $filiere->nom }}</h1>
        <p>Code: {{ $filiere->code }} | Niveau: {{ $filiere->niveau }}</p>
    </div>

    <div class="filiere-info">
        <p><strong>Filière:</strong> {{ $filiere->nom }} ({{ $filiere->code }})</p>
        <p><strong>Niveau:</strong> {{ $filiere->niveau }}</p>
        <p><strong>Date de génération:</strong> {{ $generated_at->format('d/m/Y H:i') }}</p>
        @if($options['includeCredits'])
        <p><strong>Total Crédits:</strong> {{ $total_credits }} | <strong>Total Heures:</strong> {{ $total_heures }}h</p>
        @endif
    </div>

    @foreach($semestres as $semestre)
    <div class="semestre">
        <h3>{{ $semestre['nom'] }}</h3>
        
        @foreach($semestre['ues'] as $ue)
        <div class="ue">
            <h4>{{ $ue['titre'] }} ({{ $ue['type'] }})</h4>
            <table>
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Matière</th>
                        @if($options['includeHeuresDetails'])
                        <th>HC</th>
                        <th>HTD</th>
                        <th>HTP</th>
                        <th>Total H</th>
                        @endif
                        @if($options['includeCredits'])
                        <th>Crédits</th>
                        <th>Coef</th>
                        @endif
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ue['ecues'] as $ecue)
                    <tr>
                        <td><strong>{{ $ecue['code'] }}</strong></td>
                        <td>{{ $ecue['titre'] }}</td>
                        @if($options['includeHeuresDetails'])
                        <td>{{ $ecue['hc'] }}h</td>
                        <td>{{ $ecue['htd'] }}h</td>
                        <td>{{ $ecue['htp'] }}h</td>
                        <td>{{ $ecue['total_heures'] }}h</td>
                        @endif
                        @if($options['includeCredits'])
                        <td>{{ $ecue['credit_ecu'] }}</td>
                        <td>{{ $ecue['coef_ecu'] }}</td>
                        @endif
                        <td>{{ ucfirst($ecue['statut']) }}</td>
                    </tr>
                    @endforeach
                    <tr class="total-row">
                        <td colspan="{{ $options['includeHeuresDetails'] ? ($options['includeCredits'] ? 6 : 4) : ($options['includeCredits'] ? 4 : 2) }}">
                            <strong>Total UE</strong>
                        </td>
                        @if($options['includeHeuresDetails'])
                        <td><strong>{{ $ue['total_heures_ue'] }}h</strong></td>
                        @endif
                        @if($options['includeCredits'])
                        <td><strong>{{ $ue['total_credits_ue'] }}</strong></td>
                        <td>-</td>
                        @endif
                        <td>-</td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endforeach
        
        <div style="text-align: right; margin-top: 10px; font-weight: bold;">
            Total {{ $semestre['nom'] }}: 
            @if($options['includeCredits']){{ $semestre['total_credits_semestre'] }} crédits @endif
            @if($options['includeHeuresDetails'])| {{ $semestre['total_heures_semestre'] }}h @endif
        </div>
    </div>
    @endforeach

    <div class="footer">
        Généré le {{ now()->format('d/m/Y à H:i') }}
    </div>
</body>
</html>
