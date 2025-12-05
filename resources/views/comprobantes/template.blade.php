<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Pago</title>
    <style>
        * { margin: 0; padding: 0; }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        .container {
            width: 100%;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #1e40af;
            padding-bottom: 15px;
        }
        .header h1 {
            color: #1e40af;
            font-size: 20px;
            margin-bottom: 5px;
        }
        .header p {
            color: #666;
            margin: 2px 0;
        }
        .info-grid {
            display: table;
            width: 100%;
            margin: 15px 0;
            border: 1px solid #ddd;
        }
        .info-row {
            display: table-row;
        }
        .info-cell {
            display: table-cell;
            padding: 10px;
            border-right: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
            width: 25%;
        }
        .info-cell:last-child {
            border-right: none;
        }
        .info-label {
            font-weight: bold;
            color: #1e40af;
            font-size: 11px;
        }
        .info-value {
            margin-top: 3px;
            font-size: 13px;
        }
        .section {
            margin: 20px 0;
        }
        .section-title {
            background-color: #1e40af;
            color: white;
            padding: 8px 10px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        table th {
            background-color: #f3f4f6;
            color: #1e40af;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            border-bottom: 2px solid #1e40af;
            font-size: 11px;
        }
        table td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        table tr:last-child td {
            border-bottom: none;
        }
        .total-row {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .amount-right {
            text-align: right;
        }
        .footer {
            margin-top: 30px;
            border-top: 2px solid #1e40af;
            padding-top: 15px;
            text-align: center;
            color: #666;
            font-size: 11px;
        }
        .badge {
            display: inline-block;
            background-color: #10b981;
            color: white;
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: bold;
        }
        .print-only {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
    <div class="container print-only">
        <div class="header">
            <h1>🇧🇴 COMPROBANTE DE PAGO</h1>
            <p>Ministerio de Educación de Bolivia</p>
            <p>Sistema de Pagos de Salarios del Magisterio</p>
        </div>
        
        <div class="info-grid">
            <div class="info-row">
                <div class="info-cell">
                    <div class="info-label">Cédula</div>
                    <div class="info-value">{{ $empleado->cedula }}</div>
                </div>
                <div class="info-cell">
                    <div class="info-label">Nombre</div>
                    <div class="info-value">{{ $empleado->nombre }}</div>
                </div>
                <div class="info-cell">
                    <div class="info-label">Cargo</div>
                    <div class="info-value">{{ $empleado->cargo }}</div>
                </div>
                <div class="info-cell">
                    <div class="info-label">Período</div>
                    <div class="info-value">{{ $periodo }}</div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-cell">
                    <div class="info-label">Escalafón</div>
                    <div class="info-value">{{ $empleado->escalafon->nombre }}</div>
                </div>
                <div class="info-cell">
                    <div class="info-label">Departamento</div>
                    <div class="info-value">{{ $empleado->departamento }}</div>
                </div>
                <div class="info-cell">
                    <div class="info-label">Zona</div>
                    <div class="info-value">{{ $empleado->zona }}</div>
                </div>
                <div class="info-cell">
                    <div class="info-label">Antigüedad</div>
                    <div class="info-value">{{ $empleado->antiguedad_en_anos }} años</div>
                </div>
            </div>
        </div>
        
        <div class="section">
            <div class="section-title">Desglose de Salario</div>
            
            <h3 style="color: #1e40af; font-size: 13px; margin-bottom: 8px;">Conceptos Ganados</h3>
            <table>
                <thead>
                    <tr>
                        <th>Concepto</th>
                        <th class="amount-right">Monto (Bs.)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Salario Base</strong></td>
                        <td class="amount-right"><strong>{{ number_format($calculo['salario_base'], 2) }}</strong></td>
                    </tr>
                    @foreach($calculo['bonificaciones'] as $bonif)
                    <tr>
                        <td>{{ $bonif['concepto'] }}</td>
                        <td class="amount-right">+{{ number_format($bonif['monto'], 2) }}</td>
                    </tr>
                    @endforeach
                    <tr class="total-row">
                        <td>TOTAL GANADO</td>
                        <td class="amount-right">{{ number_format($calculo['salario_base'] + $calculo['total_bonificaciones'], 2) }}</td>
                    </tr>
                </tbody>
            </table>
            
            <h3 style="color: #1e40af; font-size: 13px; margin: 15px 0 8px 0;">Descuentos y Deducciones</h3>
            <table>
                <thead>
                    <tr>
                        <th>Concepto</th>
                        <th class="amount-right">Monto (Bs.)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($calculo['deducciones'] as $deduc)
                    <tr>
                        <td>{{ $deduc['concepto'] }}</td>
                        <td class="amount-right">-{{ number_format($deduc['monto'], 2) }}</td>
                    </tr>
                    @endforeach
                    <tr class="total-row">
                        <td>TOTAL DESCUENTOS</td>
                        <td class="amount-right">{{ number_format($calculo['total_deducciones'], 2) }}</td>
                    </tr>
                    <tr style="background-color: #10b981; color: white; font-weight: bold; font-size: 14px;">
                        <td>SALARIO LÍQUIDO A PAGAR</td>
                        <td class="amount-right">{{ number_format($calculo['salario_liquido'], 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="footer">
            <p>Documento generado por el Sistema de Nóminas del Magisterio</p>
            <p>Fecha: {{ now()->format('d/m/Y H:i:s') }}</p>
            <p style="margin-top: 10px; border-top: 1px solid #ddd; padding-top: 10px;">
                Este comprobante contiene información confidencial. Cumple normativa fiscaly laboral boliviana.
            </p>
        </div>
    </div>
</body>
</html>
