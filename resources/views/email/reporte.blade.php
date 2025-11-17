<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Notificación de falta de notas</title>
    <style>
        /* Estilos para el correo */
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        p {
            color: #555;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #777;
        }
        .support-info {
            font-size: 12px;
            text-align: center;
            margin-top: 20px;
        }
        .header {
            text-align: center;
        }
        .logo {
            width: 200px; /* Tamaño de tu logotipo */
        }
        hr {
            border: none; /* Quita el borde existente */
            border-top: 3px solid #CE0058; /* Agrega un nuevo borde con un grosor de 3px y color rojo */

        }
        .title{
            text-align: center;
        }
        .barraTop{
            background-color: #CE0058 !important;
            height: 30px;
            color: #f4f4f4;
            display: flex;
            justify-content: center; /* Centrar horizontalmente */
            align-items: center; /* Centrar verticalmente */
        }

        .texto-centrado {
            text-align: left; /* Alinear el texto a la izquierda */
        }
    </style>
</head>
<body>
<div class="barraTop">

</div>
<div class="container">

    <div class="header mt-3">
        <img src="https://imagenes.utp-sistemas.com/uma/logo1.png" alt="UMA" class="logo">
    </div>
    <h3 class="title">REPORTE TRAMITE DE {{$mailData['informe']->tipo == 'B' ? 'BACHILLER' : 'TITULO'}}</h3>
    <p>Código de Trámite:  <strong> {{$mailData['informe']->codigo_tramite}}</strong> </p>
    <p>Se ha emitido este correo electrónico en relación al trámite de  {{$mailData['informe']->tipo == 'B' ? 'bachiller' : 'titulo'}}
        con el número de trámite {{$mailData['informe']->codigo_tramite}},
        con el fin de proporcionarte un resumen detallado de los datos que faltan
        {{$mailData['observaciones'] == ''? '': ',
        así como algunas observaciones que ha descrito el reportante durante la revisión'}}.</p>
    <ul>

        @foreach($mailData['lista'] as $key => $item)
                    <li>Campo faltante : <span><strong>{{$item['espacio']}}</strong></span></li>

        @endforeach
            <br>
            <hr>
        <!-- Añade más elementos según sea necesario -->
    </ul>
    @if($mailData['observaciones'] != '')
        <p>Se describe la observación del reportante:</p>
        <p><strong>{{$mailData['observaciones']}}</strong></p>
    @endif
    <br>
    <p>Quedamos a su disposición para cualquier consulta.</p>
    <div class="support-info">
        <p style="color: #AD033B "><strong>Oficina de Tecnología de la Información</strong></p>
        <p style="color: #AD033B ">(01) 389-1212 Anexo 334 / 317</p>
        <p style="color: #AD033B ">helpdesk@uma.edu.pe</p>
    </div>

</div>
<div class="barraTop">
    <label class="texto-centrado">Copyright &copy 2024 Universidad María Auxiliadora</label>
</div>
</body>
</html>

