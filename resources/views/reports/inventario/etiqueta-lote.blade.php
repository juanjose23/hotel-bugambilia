<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Etiqueta {{ $etiqueta['codigo'] }}</title>
    <style>
        @page { size: 80mm 50mm; margin: 3mm; }
        body { margin: 20px; font-family: Arial, sans-serif; color: #111; }
        .etiqueta { box-sizing: border-box; width: 74mm; min-height: 44mm; border: 1px solid #222; padding: 3mm; overflow-wrap: anywhere; }
        h1 { font-size: 15px; margin: 0 0 3px; }
        p { margin: 3px 0; font-size: 11px; }
        .codigo { font-family: monospace; font-size: 12px; font-weight: bold; }
        .vence { font-size: 15px; font-weight: bold; border-top: 1px solid #aaa; padding-top: 3px; }
        button { margin-bottom: 16px; padding: 8px 16px; }
        @media print { body { margin: 0; } button { display: none; } .etiqueta { border: 0; } }
    </style>
</head>
<body>
    <button type="button" onclick="window.print()">Imprimir etiqueta</button>
    <article class="etiqueta">
        <h1>{{ $etiqueta['producto'] }}</h1>
        <p>{{ $etiqueta['presentacion'] }} · {{ $etiqueta['unidad'] }}</p>
        <p class="codigo">{{ $etiqueta['codigo'] }}</p>
        <p>{{ $etiqueta['tipo_fecha'] }} {{ $etiqueta['fecha'] }}</p>
        <p class="vence">Usar hasta {{ $etiqueta['vencimiento'] }}</p>
        <p>{{ $etiqueta['ubicacion'] }}</p>
    </article>
</body>
</html>
