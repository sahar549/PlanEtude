
// resources/views/pdf/plan-detaille.blade.php
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Plan d'Étude Détaillé - {{ $filiere->nom }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            margin: 15px;
            line-height: 1.4;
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
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        .semestre h3 {
            background-color: #e3f2fd;
            padding: 8px;
            margin: 0 0 15px 0;
            border-left: 4px solid #2196f3;
            page-break-after: avoid;
        }
        .ue {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        .ue h4 {
            color: #1976d2;
            margin: 0 0 10px 0;
            font-size: 13px;
            page-break-after: avoid;
        }
        .ecue {
            margin-bottom: 20px;
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            padding: 12px;
            background-color: #fafafa;
            page-break-inside: avoid;
        }
        .ecue-header {
            background-color: #fff;
            border-radius: 3px;
            padding: 8px;
            margin-bottom: 10px;
            border-left: 3px solid #4caf50;
        }
        .ecue-title {
            font-weight: bold;
            font-size: 12px;
            color: #2e7d32;
            margin: 0 0 5px 0;
        }
        .ecue-info {
            display: table;
            width: 100%;
            margin-bottom: 10px;
        }
        .ecue-info-row {
            display: table-row;
        }
        .ecue-info-cell {
            display: table-cell;
            padding: 3px 10px 3px 0;
            vertical-align: top;
        }
        .ecue-details {
            margin-top: 10px;
        }
        .detail-section {
            margin-bottom: 10px;
        }
        .detail-label {
            font-weight: bold;
            color: #555;
            margin-bottom: 3px;
        }
        .detail-content {
            background-color: #f9f9f9;
            padding: 5px 8px;
            border-radius: 3px;
            border-left: 2px solid #ddd;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 5px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
            font-size: 10px;
        }
        .total-row {
            background-color: #e8f5e8;
            font-weight: bold;
        }
        .footer {
            position: fixed;
            bottom: 15px;
            right: 15px;
            font-size: 9px;
            color: #666;
        }
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Plan d'Étude Détaillé - {{ $filiere->nom }}</h1>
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

    @foreach($semestres as $semestreIndex => $semestre)
    @if($semestreIndex > 0)
    <div class="page-break"></div>
    @endif
    
    <div class="semestre">
        <h3>{{ $semestre['nom'] }}</h3>
        
        @foreach($semestre['ues'] as $ue)
        <div class="ue">
            <h4>{{ $ue['titre'] }} ({{ $ue['type'] }})</h4>
            
            @foreach($ue['ecues'] as $ecue)
            <div class="ecue">
                <div class="ecue-header">
                    <div class="ecue-title">{{ $ecue['code'] }} - {{ $ecue['titre'] }}</div>
                    <div style="font-size: 10px; color: #666;">
                        Statut: <strong>{{ ucfirst($ecue['statut']) }}</strong> | 
                        Régime: {{ $ecue['regime'] }}
                    </div>
                </div>

                <div class="ecue-info">
                    @if($options['includeHeuresDetails'])
                    <div class="ecue-info-row">
                        <div class="ecue-info-cell"><strong>Heures:</strong></div>
                        <div class="ecue-info-cell">
                            HC: {{ $ecue['hc'] }}h | HTD: {{ $ecue['htd'] }}h | HTP: {{ $ecue['htp'] }}h
                            | Total: {{ $ecue['total_heures'] }}h
                        </div>
                    </div>
                    @endif
                    
                    @if($options['includeCredits'])
                    <div class="ecue-info-row">
                        <div class="ecue-info-cell"><strong>Évaluation:</strong></div>
                        <div class="ecue-info-cell">
                            Crédits: {{ $ecue['credit_ecu'] }} | Coefficient: {{ $ecue['coef_ecu'] }}
                        </div>
                    </div>
                    @endif
                    
                    <div class="ecue-info-row">
                        <div class="ecue-info-cell"><strong>Méthode d'évaluation:</strong></div>
                        <div class="ecue-info-cell">{{ $ecue['methode_eval'] }}</div>
                    </div>
                </div>

                @if($type === 'detaille')
                <div class="ecue-details">
                    @if($options['includeObjectifs'] && !empty($ecue['objectifs']))
                    <div class="detail-section">
                        <div class="detail-label">Objectifs pédagogiques:</div>
                        <div class="detail-content">
                            @foreach($ecue['objectifs'] as $objectif)
                            <p style="margin: 3px 0;">• {{ $objectif }}</p>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($options['includePrereqius'] && !empty($ecue['prerequis']))
                    <div class="detail-section">
                        <div class="detail-label">Prérequis:</div>
                        <div class="detail-content">
                            @foreach($ecue['prerequis'] as $prerequis)
                            <p style="margin: 3px 0;">• {{ $prerequis }}</p>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($options['includeDescriptifs'] && !empty($ecue['descriptifs']))
                    <div class="detail-section">
                        <div class="detail-label">Descriptif du cours:</div>
                        <div class="detail-content">
                            @foreach($ecue['descriptifs'] as $descriptif)
                            <p style="margin: 5px 0;">{{ $descriptif }}</p>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
                @endif
            </div>
            @endforeach
            
            <!-- Résumé de l'UE -->
            <div style="background-color: #e8f5e8; padding: 8px; border-radius: 3px; margin-top: 10px;">
                <strong>Résumé {{ $ue['titre'] }}:</strong>
                @if($options['includeCredits']){{ $ue['total_credits_ue'] }} crédits @endif
                @if($options['includeHeuresDetails'])| {{ $ue['total_heures_ue'] }}h @endif
                | {{ count($ue['ecues']) }} matière(s)
            </div>
        </div>
        @endforeach
        
        <!-- Résumé du semestre -->
        <div style="background-color: #e3f2fd; padding: 10px; border-radius: 5px; margin-top: 15px; text-align: center;">
            <strong>{{ $semestre['nom'] }} - Récapitulatif:</strong><br>
            {{ count($semestre['ues']) }} UE(s) | 
            {{ array_sum(array_column($semestre['ues'], 'total_credits_ue')) }} crédits |
            {{ $semestre['total_heures_semestre'] }}h | 
            {{ array_sum(array_map('count', array_column($semestre['ues'], 'ecues'))) }} matière(s)
        </div>
    </div>
    @endforeach

    <div class="footer">
        Généré le {{ now()->format('d/m/Y à H:i') }}
    </div>
</body>
</html>