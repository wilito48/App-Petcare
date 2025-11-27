<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.4;
            color: #2c3e50;
            background-color: #ffffff;
            padding: 20px 30px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        /* HEADER CORPORATIVO */
        .header {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            border-bottom: 3px solid #1a5490;
            padding-bottom: 15px;
        }
        .header-left {
            display: table-cell;
            width: 70%;
            vertical-align: middle;
        }
        .header-right {
            display: table-cell;
            width: 30%;
            text-align: right;
            vertical-align: middle;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #1a5490;
            margin-bottom: 3px;
            letter-spacing: -0.5px;
        }
        .company-subtitle {
            font-size: 12px;
            color: #5a6c7d;
            font-weight: 500;
        }
        .report-title {
            font-size: 14px;
            color: #34495e;
            margin-top: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }
        .report-code {
            font-size: 10px;
            color: #95a5a6;
            margin-top: 3px;
        }
        .logo-placeholder {
            width: 100px;
            height: 50px;
            background: linear-gradient(135deg, #1a5490 0%, #2980b9 100%);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 20px;
            letter-spacing: 2px;
        }
        /* PERÍODO */
        .periodo-box {
            background: linear-gradient(135deg, #ecf0f1 0%, #bdc3c7 100%);
            padding: 12px 20px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid #1a5490;
        }
        .periodo-label {
            font-size: 10px;
            color: #5a6c7d;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }
        .periodo-fechas {
            font-size: 16px;
            color: #2c3e50;
            font-weight: bold;
        }
        /* SECCIÓN DE TÍTULO */
.section-header {
    background: linear-gradient(90deg, #34495e 0%, #5a6c7d 100%);
    color: rgb(136, 15, 15);
    padding: 12px 18px;
    margin: 20px 0 12px 0;
    border-radius: 4px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
}


        .section-count {
            background: rgba(255, 255, 255, 0.2);
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 10px;
        }
        /* KPIs MEJORADOS */
        .kpi-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            border-collapse: separate;
            border-spacing: 10px 10px;
        }
        .kpi-row {
            display: table-row;
        }
        .kpi-card {
            display: table-cell;
            width: 50%;
            background: white;
            border: 2px solid #e8ecf0;
            border-radius: 6px;
            padding: 15px;
            position: relative;
            overflow: hidden;
        }
        .kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }
        .kpi-card.kpi-primary::before {
            background: linear-gradient(180deg, #1a5490, #2980b9);
        }
        .kpi-card.kpi-success::before {
            background: linear-gradient(180deg, #27ae60, #229954);
        }
        .kpi-card.kpi-warning::before {
            background: linear-gradient(180deg, #f39c12, #e67e22);
        }
        .kpi-card.kpi-info::before {
            background: linear-gradient(180deg, #3498db, #2980b9);
        }
        .kpi-label {
            font-size: 10px;
            color: #7f8c8d;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.4px;
            margin-bottom: 6px;
        }
        .kpi-value {
            font-size: 28px;
            font-weight: bold;
            color: #2c3e50;
            line-height: 1;
            margin-bottom: 8px;
        }
        .kpi-detail {
            font-size: 10px;
            color: #5a6c7d;
            margin-top: 6px;
            padding-top: 6px;
            border-top: 1px solid #ecf0f1;
        }
        .kpi-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: 600;
            margin-right: 6px;
            margin-top: 3px;
        }
        .badge-primary { background: #e8f4fd; color: #1a5490; }
        .badge-success { background: #d4edda; color: #27ae60; }
        .badge-warning { background: #fff3cd; color: #f39c12; }
        .badge-info { background: #d1ecf1; color: #3498db; }
        /* TABLAS PROFESIONALES */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 10px;
            background: white;
            border: 1px solid #e8ecf0;
            border-radius: 6px;
            overflow: hidden;
        }
        table thead {
            background: #2c3e50;
            color: #ffffff;
        }

        table th {
            padding: 10px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }
        table th:last-child {
            border-right: none;
        }
        table td {
            padding: 10px 12px;
            border-bottom: 1px solid #f1f3f5;
            color: #2c3e50;
            vertical-align: middle;
        }
        table tbody tr {
            transition: background-color 0.2s ease;
        }
        table tbody tr:hover {
            background-color: #f8f9fa;
        }
        table tbody tr:last-child td {
            border-bottom: none;
        }
        .table-badge {
            display: inline-block;
            padding: 3px 7px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: 600;
            text-transform: capitalize;
        }
        .table-badge.success { background: #d4edda; color: #27ae60; }
        .table-badge.warning { background: #fff3cd; color: #f39c12; }
        .table-badge.info { background: #d1ecf1; color: #3498db; }
        .table-badge.danger { background: #f8d7da; color: #e74c3c; }
        .empty-state {
            text-align: center;
            padding: 30px 15px;
            color: #95a5a6;
            font-style: italic;
            background: #f8f9fa;
        }
        .money-amount {
            font-weight: bold;
            color: #27ae60;
        }
        /* FOOTER PROFESIONAL */
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #e8ecf0;
            text-align: center;
        }
        .footer-info {
            font-size: 9px;
            color: #95a5a6;
            line-height: 1.6;
        }
        .footer-confidential {
            margin-top: 10px;
            font-size: 8px;
            color: #bdc3c7;
            font-style: italic;
        }
        .page-break {
            page-break-after: always;
        }
        /* SUMMARY BOX */
        .summary-box {
            background: #f8f9fa;
            border: 2px solid #e8ecf0;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .summary-title {
            font-size: 11px;
            font-weight: 600;
            color: #34495e;
            text-transform: uppercase;
            margin-bottom: 12px;
            letter-spacing: 0.4px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px solid #e8ecf0;
            font-size: 10px;
        }
        .summary-row:last-child {
            border-bottom: none;
            padding-top: 12px;
            margin-top: 8px;
            border-top: 2px solid #34495e;
            font-weight: bold;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        
        <!-- HEADER CORPORATIVO -->
        <div class="header">
            <div class="header-left">
                <div class="company-name">PETCARE</div>
                <div class="company-subtitle">Sistema de Gestión Veterinaria Integral</div>
                <div class="report-title">Reporte Administrativo de Operaciones</div>
                <div class="report-code">REF: ADMIN-{{ date('Ymd') }}-{{ str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT) }}</div>
            </div>
            <div class="header-right">
                <div class="logo-placeholder">PC</div>
            </div>
        </div>

        <!-- PERÍODO DEL REPORTE -->
        <div class="periodo-box">
            <div class="periodo-label">Período del Reporte</div>
            <div class="periodo-fechas">
                {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} 
                — 
                {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}
            </div>
        </div>

        <!-- KPIs PRINCIPALES -->
        <div class="section-header">
            <span>Resumen Ejecutivo</span>
        </div>
        
        <div class="kpi-grid">
            <div class="kpi-row">
                <div class="kpi-card kpi-primary">
                    <div class="kpi-label">Mascotas Registradas</div>
                    <div class="kpi-value">{{ $mascotas }}</div>
                    <div class="kpi-detail">
                        <span class="kpi-badge badge-primary">+{{ $mascotasNuevas }} nuevas</span>
                        en el período
                    </div>
                </div>
                <div class="kpi-card kpi-success">
                    <div class="kpi-label">Tratamientos Activos</div>
                    <div class="kpi-value">{{ $tratamientos }}</div>
                    <div class="kpi-detail">
                        <span class="kpi-badge badge-success">+{{ $tratamientosNuevos }} nuevos</span>
                        en el período
                    </div>
                </div>
            </div>
            <div class="kpi-row">
                <div class="kpi-card kpi-warning">
                    <div class="kpi-label">Ventas Realizadas</div>
                    <div class="kpi-value">{{ $ventas }}</div>
                    <div class="kpi-detail">
                        <span class="kpi-badge badge-warning">S/. {{ number_format($ventasTotal, 2) }}</span>
                        ingresos totales
                    </div>
                </div>
                <div class="kpi-card kpi-info">
                    <div class="kpi-label">Usuarios del Sistema</div>
                    <div class="kpi-value">{{ $usuarios }}</div>
                    <div class="kpi-detail">
                        <span class="kpi-badge badge-info">{{ $clientes }} clientes</span>
                        <span class="kpi-badge badge-info">{{ $vets }} veterinarios</span>
                    </div>
                </div>
            </div>
        </div>

<!-- TABLA: MASCOTAS -->
<div class="section-header">
    <span>Mascotas Registradas</span>
    <span class="section-count">{{ $petsPeriodo->count() }} registros</span>
</div>
<table>
    <thead>
        <tr>
            <th style="width: 15%;">Nombre</th>
            <th style="width: 12%;">Raza</th>
            <th style="width: 10%;">Color</th>
            <th style="width: 10%;">Especie</th>
            <th style="width: 8%;">Edad</th>
            <th style="width: 10%;">Sexo</th>
            <th style="width: 20%;">Propietario</th>
            <th style="width: 12%;">Fecha Registro</th>
        </tr>
    </thead>
    <tbody>
        @forelse($petsPeriodo as $pet)
            <tr>
                <td style="font-weight: 600;">{{ $pet->nombre }}</td>
                <td>{{ $pet->raza }}</td>
                <td>{{ $pet->color }}</td>
                <td>{{ $pet->specie->nombre ?? 'N/A' }}</td>
                <td>{{ $pet->edad ?? '—' }}</td>
                <td>@if($pet->sexo === 'H') Hembra @elseif($pet->sexo === 'M') Macho @else — @endif</td>
                <td>{{ $pet->owner->nombre ?? 'Sin propietario' }}</td>
                <td>{{ $pet->created_at->format('d/m/Y') }}</td>
            </tr>
        @empty
            <tr><td colspan="8" class="empty-state">No se registraron mascotas en este período</td></tr>
        @endforelse
    </tbody>
</table>

<div class="section-header">
    <span>Citas del período</span>
    <span class="section-count">{{ $citasPeriodo->count() }} registros</span>
</div>
<table>
    <thead>
        <tr>
            <th style="width: 8%;">#ID</th>
            <th style="width: 13%;">Mascota</th>
            <th style="width: 13%;">Dueño</th>
            <th style="width: 14%;">Veterinario</th>
            <th style="width: 8%;">Estado</th>
            <th style="width: 8%;">Tipo</th>
            <th style="width: 15%;">Inicio</th>
            <th style="width: 15%;">Fin</th>
            <th style="width: 18%;">Motivo</th>
        </tr>
    </thead>
    <tbody>
        @forelse($citasPeriodo as $cita)
            <tr>
                <td>{{ $cita->id }}</td>
                <td>{{ $cita->pet->nombre ?? '—' }}</td>
                <td>{{ $cita->owner->nombre ?? '—' }}</td>
                <td>{{ $cita->vet->name ?? '—' }}</td>
                <td>{{ ucfirst($cita->estado) }}</td>
                <td>{{ ucfirst($cita->tipo) }}</td>
                <td>{{ $cita->inicio?->format('d/m/Y H:i') ?? '—' }}</td>
                <td>{{ $cita->fin?->format('d/m/Y H:i') ?? '—' }}</td>
                <td>{{ $cita->motivo }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="empty-state">No se registraron citas en este período</td>
            </tr>
        @endforelse
    </tbody>
</table>



        <!-- SALTO DE PÁGINA -->
        <div class="page-break"></div>

        <!-- TABLA: TRATAMIENTOS -->
        <div class="section-header">
            <span>Tratamientos Administrados</span>
            <span class="section-count">{{ $tratamientosPeriodo->count() }} registros</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width: 25%;">Tratamiento</th>
                    <th style="width: 12%;">Tipo</th>
                    <th style="width: 12%;">Dosis</th>
                    <th style="width: 15%;">Fecha Caducidad</th>
                    <th style="width: 14%;">Frecuencia</th>
                    <th style="width: 12%;">Estado</th>
                    <th style="width: 10%;">Registro</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tratamientosPeriodo as $t)
                    <tr>
                        <td style="font-weight: 600;">{{ $t->nombre }}</td>
                        <td><span class="table-badge {{ $t->tipo === 'vacuna' ? 'warning' : 'info' }}">{{ ucfirst($t->tipo) }}</span></td>
                        <td>{{ $t->dosis }}</td>
                        <td>{{ \Carbon\Carbon::parse($t->fecha_caducidad)->format('d/m/Y') }}</td>
                        <td>{{ ucfirst($t->frecuencia) }}</td>
                        <td><span class="table-badge {{ $t->estado === 'activo' ? 'success' : 'danger' }}">{{ ucfirst($t->estado) }}</span></td>
                        <td>{{ $t->created_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty-state">No se registraron tratamientos en este período</td></tr>
                @endforelse
            </tbody>
        </table>

        <!-- TABLA: VENTAS CON RESUMEN -->
        <div class="section-header">
            <span>Registro de Ventas</span>
            <span class="section-count">{{ $ventasPeriodo->count() }} transacciones</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width: 15%;">ID Venta</th>
                    <th style="width: 35%;">Vendedor</th>
                    <th style="width: 25%;">Monto Total</th>
                    <th style="width: 25%;">Fecha y Hora</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ventasPeriodo as $sale)
                    <tr>
                        <td style="font-weight: 600; color: #1a5490;">#{{ str_pad($sale->id, 6, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $sale->user->name ?? 'No especificado' }}</td>
                        <td><span class="money-amount">S/. {{ number_format($sale->total, 2) }}</span></td>
                        <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty-state">No se registraron ventas en este período</td></tr>
                @endforelse
            </tbody>
        </table>

        @if($ventasPeriodo->count() > 0)
        <div class="summary-box">
            <div class="summary-title">Resumen Financiero</div>
            <div class="summary-row">
                <span>Número de transacciones:</span>
                <span>{{ $ventasPeriodo->count() }}</span>
            </div>
            <div class="summary-row">
                <span>Promedio por venta:</span>
                <span>S/. {{ number_format($ventasTotal / $ventasPeriodo->count(), 2) }}</span>
            </div>
            <div class="summary-row">
                <span>Total Facturado:</span>
                <span class="money-amount">S/. {{ number_format($ventasTotal, 2) }}</span>
            </div>
        </div>
        @endif

        <!-- FOOTER PROFESIONAL -->
        <div class="footer">
            <div class="footer-info">
                <strong>Reporte generado:</strong> {{ \Carbon\Carbon::now()->format('d/m/Y') }} a las {{ \Carbon\Carbon::now()->format('H:i:s') }}<br>
                <strong>Usuario:</strong> Sistema Administrativo PETCARE<br>
                <strong>Versión:</strong> 1.0.0
            </div>
            <div class="footer-confidential">
                DOCUMENTO CONFIDENCIAL - © {{ date('Y') }} PETCARE. Todos los derechos reservados.<br>
                Este reporte contiene información sensible y es de uso exclusivo interno.
            </div>
        </div>

    </div>
</body>
</html>