<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Boleta de Calificaciones</title>
    <style>
        @page {
            size: auto;
            margin: 15mm 15mm 15mm 15mm;
        }

        body {
            font-family: Arial, sans-serif;
            color: #1f2937;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            font-size: 12px;
        }

        .top-date {
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .header-table td {
            vertical-align: middle;
            border: none !important;
            padding: 0;
        }
        .logo-left { width: 20%; text-align: left; }
        .logo-right { width: 20%; text-align: right; }
        .logo-img { height: 90px; width: auto; object-fit: contain; }
        
        .header-title-container {
            width: 60%;
            text-align: center;
        }
        .header-title-container h1 {
            margin: 0;
            font-size: 20px;
            color: #0b2347;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .info-card {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            border: 1px solid #b4c2d3;
        }
        .info-card td {
            padding: 10px 12px;
            font-size: 12px;
            border: 1px solid #e2e8f0;
        }
        .info-card .label {
            font-weight: bold;
            color: #334155;
            background-color: #f8fafc;
            text-transform: uppercase;
            width: 18%;
        }
        .info-card .value {
            color: #000000;
        }

        .tabla-notas {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .tabla-notas th {
            background-color: #cbd5e1;
            color: #0f172a;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
            padding: 10px 8px;
            border: 2px solid #94a3b8;
            text-align: center;
        }
        .tabla-notas td {
            border: 2px solid #cbd5e1;
            padding: 10px 8px;
            font-size: 11px;
            color: #000000;
            text-transform: uppercase;
        }
        
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        
        .promedio-row {
            background-color: #e2e8f0;
            font-weight: bold;
        }
        .promedio-row td {
            border: 2px solid #94a3b8;
            font-size: 12px;
        }

        .signature-container {
            margin-top: 60px;
            width: 100%;
            border-collapse: collapse;
        }
        .signature-container td {
            text-align: center;
            border: none !important;
            font-size: 12px;
        }
        .signature-line {
            width: 40%;
            margin: 0 auto 6px auto;
            border-top: 1px solid #475569;
        }
        .signature-title {
            font-weight: bold;
            color: #1e293b;
        }

        .footer-text {
            margin-top: 40px;
            font-size: 11px;
            font-weight: bold;
            color: #000000;
        }

        @media print {
            .tabla-notas th {
                background-color: #cbd5e1 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .promedio-row {
                background-color: #e2e8f0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

    <div class="top-date">Fecha de Impresión: {{ now()->format('d-m-Y') }}</div>

    <table class="header-table">
        <tr>
            <td class="logo-left">
                <img src="{{ asset('images/secedu.png') }}" alt="Secretaría de Educación" class="logo-img">
            </td>
            <td class="header-title-container">
                <h1>Preparatoria Abierta<br>Zacatecas</h1>
            </td>
            <td class="logo-right">
                <img src="{{ asset('images/paz.png') }}" alt="Preparatoria Abierta" class="logo-img">
            </td>
        </tr>
    </table>

    <table class="info-card">
        <tr>
            <td class="label">Alumno:</td>
            <td class="value" style="width: 40%;">{{ $alumno->user->name ?? ($user->name ?? 'N/A') }}</td>
            <td class="label">Matrícula:</td>
            <td class="value">{{ $alumno->matricula ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">CURP:</td>
            <td class="value" style="font-family: monospace; font-size: 13px; letter-spacing: 0.5px;">{{ $alumno->curp ?? 'N/A' }}</td>
            
            <td class="label">Programa:</td>
            <td class="value" style="font-weight: bold; color: #0b2347;">
                @if(isset($alumno->tipo_programa))
                    {{ $alumno->tipo_programa === 'global' ? 'EXAMEN GLOBAL ÚNICO' : 'PLAN MODULAR' }}
                @else
                    N/A
                @endif
            </td>
        </tr>
        <tr>
            <td class="label">Emisión:</td>
            <td class="value" colspan="3">{{ now()->format('d/m/Y') }}</td>
        </tr>
    </table>

    <table class="tabla-notas">
        <thead>
            <tr>
                <th style="width: 30%; text-align: left;">Asignatura</th>
                <th style="width: 12%;">Calificación</th>
                <th style="width: 20%;">Acta</th>
                <th style="width: 12%;">No.Intentos</th>
                <th style="width: 13%;">Fecha Aplicación</th>
                <th style="width: 13%;">Estatus Calificación</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $sumaNotas = 0; 
                $totalMaterias = 0;
            @endphp

            @if(isset($calificaciones) && count($calificaciones) > 0)
                @foreach($calificaciones as $calificacion)
                    @php
                        if(is_numeric($calificacion->nota)) {
                            $sumaNotas += $calificacion->nota;
                            $totalMaterias++;
                        }
                        
                        preg_match('/\d+/', $calificacion->periodo, $matches);
                        $numeroIntento = !empty($matches) ? $matches[0] : '1';
                    @endphp
                    <tr>
                        <td class="font-bold text-left">{{ $calificacion->materia->nombre ?? 'N/A' }}</td>
                        <td class="text-center font-bold">{{ $calificacion->nota }}</td>
                        <td class="text-center">{{ $calificacion->acta ?? '-' }}</td>
                        <td class="text-center">{{ $numeroIntento }}</td>
                        <td class="text-center">
                            {{ $calificacion->fecha_aplicacion ? \Carbon\Carbon::parse($calificacion->fecha_aplicacion)->format('d/m') : '-' }}
                        </td>
                        <td class="text-center font-bold">Última Calificación</td>
                    </tr>
                @endforeach
                
                <tr class="promedio-row">
                    <td class="text-right" style="padding-right: 15px;">Promedio:</td>
                    <td class="text-center">
                        {{ $totalMaterias > 0 ? round($sumaNotas / $totalMaterias, 1) : '-' }}
                    </td>
                    <td colspan="4"></td>
                </tr>
            @else
                <tr>
                    <td colspan="6" class="text-center" style="padding: 20px; color: #64748b;">
                        No hay asignaturas ni calificaciones validadas para este ciclo.
                    </td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer-text">RAT = Reconocimiento de aprendizajes para el trabajo.</div>
    <div class="footer-text" style="margin-top: 5px;">Sistema de Registro para Examen de Certificación</div>

    <table class="signature-container">
        <tr>
            <td>
                <div class="signature-line"></div>
                <div class="signature-title">Sello y Firma Institucional</div>
                <div style="font-size: 11px; color: #475569; margin-top: 2px;">Preparatoria Abierta Zacatecas</div>
            </td>
        </tr>
    </table>

    <script>
        window.onload = function() {
            if(document.querySelectorAll('.tabla-notas tbody tr').length > 1) {
                window.print();
            }
        };
    </script>
</body>
</html>