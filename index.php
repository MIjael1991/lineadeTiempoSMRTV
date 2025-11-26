<?php
date_default_timezone_set('America/Mexico_City');

// Obtener fecha actual
$hoy = new DateTime();

$dia_actual = $hoy->format('N');      // 1=lunes, 7=domingo
$hora_actual = $hoy->format('h:i');
$am_pm_actual = $hoy->format('A');

$hora_actual_completa = $hora_actual . " " . $am_pm_actual;

// ----------------------------------------------------
// Fechas de la semana
$lunes = clone $hoy;
$lunes->modify('monday this week');

$nombres = ['Lunes','Martes','Miercoles','Jueves','Viernes','Sabado','Domingo'];
$colores = ['#6D7D27','#B63A3A','#1F4E79','#D1B000','#4A4A4A','#B63A3A','#6D7D27'];

$dias = [];
for ($i = 0; $i < 7; $i++) {
    $fecha = clone $lunes;
    $fecha->modify("+$i day");
    $dias[] = [
        'fecha' => $fecha->format('d-m-Y'),
        'dia'   => $nombres[$i],
        'color' => $colores[$i]
    ];
}

// ----------------------------------------------------
// HORAS
$horas = [
    '06:00 AM','06:30 AM','07:00 AM','07:30 AM',
    '08:00 AM','08:30 AM','09:00 AM','09:30 AM',
    '10:00 AM','10:30 AM','11:00 AM','11:30 AM',
    '12:00 PM','12:02 PM','12:30 PM','01:00 PM',
    '01:02 PM','01:30 PM',
    '02:00 PM','02:30 PM','03:00 PM','03:30 PM',
    '04:00 PM','04:30 PM','05:00 PM','05:30 PM',
    '06:00 PM','06:30 PM','07:00 PM','07:02 PM','07:30 PM',
    '08:00 PM','08:30 PM','09:00 PM','09:30 PM',
    '10:00 PM','10:30 PM','11:00 PM','11:30 PM',
    '12:00 AM'
];

$ultima_hora_del_dia = end($horas);

// ----------------------------------------------------
// ACTIVIDADES (toda tu programación completa que pegaste)
// (NO SE MODIFICA)
// ----------------------------------------------------

$actividades = [
    'Lunes' => [
        '06:00 AM' => 'Noticias Canal 11',
        '06:30 AM' => 'Noticias Canal 11',
        '07:00 AM' => 'Reportajes SMRTV',
        '07:30 AM' => 'Conferencia De Prensa Claudia Shiembaum Pardo',
        '08:00 AM' => 'Conferencia De Prensa Claudia Shiembaum Pardo',
        '08:30 AM' => 'Conferencia De Prensa Claudia Shiembaum Pardo',
        '09:00 AM' => 'Conferencia De Prensa Gobernador',
        '09:30 AM' => 'Conferencia De Prensa Gobernador',
        '10:00 AM' => 'Reportajes Investigaciones Reel SMRTV',
        '10:30 AM' => 'Ana Descalza',
        '11:00 AM' => 'Palabra En Punto RTQ',
        '11:30 AM' => 'Reportajes / Investigaciones Especiales /Reel SMRTV',
        '12:00 PM' => 'Corte Informativo',
        '12:02 PM' => 'La Post Mañanera SMRTV',
        '12:30 PM' => 'La Post Mañanera SMRTV',
        '01:00 PM' => 'Corte Informativo',
        '01:02 PM' => '¡Como No!',
        '01:30 PM' => 'La Unam Responde',
        '02:00 PM' => 'Smrtv Noticias Periodismo Radiofonico',
        '02:30 PM' => 'Smrtv Noticias Periodismo Radiofonico',
        '03:00 PM' => 'La Post Mañanera SMRTV ®',
        '03:30 PM' => 'La Post Mañanera SMRTV ®',
        '04:00 PM' => 'El Ultimo Cazonci SMRTV',
        '04:30 PM' => 'El Ultimo Cazonci6 SMRTV',
        '05:00 PM' => 'Quienes Hacen Nuestro Cine C - 14',
        '05:30 PM' => 'Quienes Hacen Nuestro Cine C - 14',
        '06:00 PM' => 'Masiosare Retransmisión C - 14',
        '06:30 PM' => 'Masiosare Retransmisión C - 14',
        '07:00 PM' => 'Corte Informativo',
        '07:02 PM' => 'Un Dia en la Vida SMRTV',
        '07:30 PM' => 'Un Dia en la Vida SMRTV',
        '08:00 PM' => 'Ecos del Quinceo en Vivo SMRTV',
        '08:30 PM' => 'Ecos del Quinceo en Vivo SMRTV',
        '09:00 PM' => 'El Arte De Lo Bueno y lo Justo',
        '09:30 PM' => 'Escena Michoacana',
        '10:00 PM' => 'La Base',
        '10:30 PM' => 'La Base',
        '11:00 PM' => '41 Tropiezos de la Heteronorma TV UNAM',
        '11:30 PM' => '41 Tropiezos de la Heteronorma TV UNAM',
        '12:00 AM' => 'Cierre De Estacion'
    ],
    'Martes' => [
        '06:00 AM' => 'Informativo C-14',
        '06:30 AM' => 'Informativo C-14',
        '07:00 AM' => 'Reportajes SMRTV',
        '07:30 AM' => 'Conferencia De Prensa Claudia Shiembaum Pardo',
        '08:00 AM' => 'Conferencia De Prensa Claudia Shiembaum Pardo',
        '08:30 AM' => 'Conferencia De Prensa Claudia Shiembaum Pardo',
        '09:00 AM' => 'Conferencia De Prensa Claudia Shiembaum Pardo',
        '09:30 AM' => 'Agronoticias',
        '10:00 AM' => 'Reportajes Investigaciones Reel SMRTV',
        '10:30 AM' => 'Una Mirada TV UNAM',
        '11:00 AM' => 'México Bajo Reserva C-14',
        '11:30 AM' => 'Reportajes / Investigaciones Especiales /Reel SMRTV',
        '12:00 PM' => 'Corte Informativo',
        '12:02 PM' => 'La Post Mañanera SMRTV',
        '12:30 PM' => 'La Post Mañanera SMRTV',
        '01:00 PM' => 'Corte Informativo',
        '01:02 PM' => '¡Bien a Gusto! C-14',
        '01:30 PM' => 'La Unam Responde',
        '02:00 PM' => 'Smrtv Noticias Periodismo Radiofonico',
        '02:30 PM' => 'Smrtv Noticias Periodismo Radiofonico',
        '03:00 PM' => 'La Post Mañanera SMRTV ®',
        '03:30 PM' => 'La Post Mañanera SMRTV ®',
        '04:00 PM' => 'Culturas Úrbanas C-14',
        '04:30 PM' => 'Transformar C-14',
        '05:00 PM' => 'Sesiones SMRTV ®',
        '05:30 PM' => 'Sesiones SMRTV ®',
        '06:00 PM' => 'Masiosare Retransmisión C - 14',
        '06:30 PM' => 'Masiosare Retransmisión C - 14',
        '07:00 PM' => 'Corte Informativo',
        '07:02 PM' => 'Un Dia en la Vida SMRTV',
        '07:30 PM' => 'Un Dia en la Vida SMRTV',
        '08:00 PM' => 'Ecos del Quinceo en Vivo SMRTV',
        '08:30 PM' => 'Ecos del Quinceo en Vivo SMRTV',
        '09:00 PM' => 'Querido Monsiváis CAP-21',
        '09:30 PM' => 'Querido Monsiváis CAP-21',
        '10:00 PM' => 'La Base',
        '10:30 PM' => 'La Base',
        '11:00 PM' => 'Léemelo 3 Temp. TV UNAM',
        '11:30 PM' => 'Léemelo 3 Temp. TV UNAM',
        '12:00 AM' => 'Cierre De Estacion'
    ],
    'Miercoles' => [
        '06:00 AM' => 'Informativo C-14',
        '06:30 AM' => 'Informativo C-14',
        '07:00 AM' => 'Reportajes SMRTV',
        '07:30 AM' => 'Conferencia De Prensa Claudia Shiembaum Pardo',
        '08:00 AM' => 'Conferencia De Prensa Claudia Shiembaum Pardo',
        '08:30 AM' => 'Conferencia De Prensa Claudia Shiembaum Pardo',
        '09:00 AM' => 'Conferencia De Prensa Claudia Shiembaum Pardo',
        '09:30 AM' => 'Aprobecha mi Experiencia C-14',
        '10:00 AM' => 'Reportajes Investigaciones Reel SMRTV',
        '10:30 AM' => 'Sesiones SMRTV Yo me Acuerdo Que',
        '11:00 AM' => 'A la Conquista del Sabor TV UNAM',
        '11:30 AM' => 'Reportajes / Investigaciones Especiales /Reel SMRTV',
        '12:00 PM' => 'Corte Informativo',
        '12:02 PM' => 'La Post Mañanera SMRTV',
        '12:30 PM' => 'La Post Mañanera SMRTV',
        '01:00 PM' => 'Corte Informativo',
        '01:02 PM' => 'Aqueología TV UNAM',
        '01:30 PM' => 'La Unam Responde',
        '02:00 PM' => 'Smrtv Noticias Periodismo Radiofonico',
        '02:30 PM' => 'Smrtv Noticias Periodismo Radiofonico',
        '03:00 PM' => 'La Post Mañanera SMRTV ®',
        '03:30 PM' => 'La Post Mañanera SMRTV ®',
        '04:00 PM' => 'Ocaranza Otoño Encarcelado',
        '04:30 PM' => 'El Arte de lo Bueno y lo Justo ®',
        '05:00 PM' => 'Residente de la Calle al Zocalo Cap-21 ®',
        '05:30 PM' => 'Suena C-14',
        '06:00 PM' => 'Masiosare Retransmisión C - 14',
        '06:30 PM' => 'Masiosare Retransmisión C - 14',
        '07:00 PM' => 'Corte Informativo',
        '07:02 PM' => 'Un Dia en la Vida SMRTV',
        '07:30 PM' => 'Un Dia en la Vida SMRTV',
        '08:00 PM' => 'Ecos del Quinceo en Vivo SMRTV',
        '08:30 PM' => 'Ecos del Quinceo en Vivo SMRTV',
        '09:00 PM' => 'La Fogata SMRTV',
        '09:30 PM' => 'La Fogata SMRTV',
        '10:00 PM' => 'La Base',
        '10:30 PM' => 'La Base',
        '11:00 PM' => 'Michoacán Origen y Futuro SMRTV',
        '11:30 PM' => 'Michoacán Origen y Futuro SMRTV',
        '12:00 AM' => 'Cierre De Estacion'
    ],
    'Jueves' => [
        '06:00 AM' => 'Informativo C-14',
        '06:30 AM' => 'Informativo C-14',
        '07:00 AM' => 'Reportajes SMRTV',
        '07:30 AM' => 'Conferencia De Prensa Claudia Shiembaum Pardo',
        '08:00 AM' => 'Conferencia De Prensa Claudia Shiembaum Pardo',
        '08:30 AM' => 'Conferencia De Prensa Claudia Shiembaum Pardo',
        '09:00 AM' => 'Conferencia De Prensa Claudia Shiembaum Pardo',
        '09:30 AM' => 'Reporte Climatico',
        '10:00 AM' => 'Reportajes Investigaciones Reel SMRTV',
        '10:30 AM' => 'Barrios del Tiempos C-14',
        '11:00 AM' => 'Comidas con Festejo C-14',
        '11:30 AM' => 'Reportajes / Investigaciones Especiales /Reel SMRTV',
        '12:00 PM' => 'Corte Informativo',
        '12:02 PM' => 'La Post Mañanera SMRTV',
        '12:30 PM' => 'La Post Mañanera SMRTV',
        '01:00 PM' => 'Corte Informativo',
        '01:02 PM' => 'Arte Vivo C-14',
        '01:30 PM' => 'La Unam Responde',
        '02:00 PM' => 'Smrtv Noticias Periodismo Radiofonico',
        '02:30 PM' => 'Smrtv Noticias Periodismo Radiofonico',
        '03:00 PM' => 'La Post Mañanera SMRTV ®',
        '03:30 PM' => 'La Post Mañanera SMRTV ®',
        '04:00 PM' => 'Nunca nos Fuimos SMRTV',
        '04:30 PM' => 'Nunca nos Fuimos SMRTV',
        '05:00 PM' => 'Consulta Medica SMRTV',
        '05:30 PM' => 'Consulta Medica SMRTV',
        '06:00 PM' => 'Masiosare Retransmisión C - 14',
        '06:30 PM' => 'Masiosare Retransmisión C - 14',
        '07:00 PM' => 'Corte Informativo',
        '07:02 PM' => 'Un Dia en la Vida SMRTV',
        '07:30 PM' => 'Un Dia en la Vida SMRTV',
        '08:00 PM' => 'Ecos del Quinceo en Vivo SMRTV',
        '08:30 PM' => 'Ecos del Quinceo en Vivo SMRTV',
        '09:00 PM' => 'Pueblos que Voy Pasando ®',
        '09:30 PM' => 'Linea del Tiempo SMRTV',
        '10:00 PM' => 'La Base',
        '10:30 PM' => 'La Base',
        '11:00 PM' => 'Tabú SMRTV',
        '11:30 PM' => 'Tabú SMRTV',
        '12:00 AM' => 'Cierre De Estacion'
    ],
    'Viernes' => [
        '06:00 AM' => 'Informativo C-14',
        '06:30 AM' => 'Informativo C-14',
        '07:00 AM' => 'Reportajes SMRTV',
        '07:30 AM' => 'Conferencia De Prensa Claudia Shiembaum Pardo',
        '08:00 AM' => 'Conferencia De Prensa Claudia Shiembaum Pardo',
        '08:30 AM' => 'Conferencia De Prensa Claudia Shiembaum Pardo',
        '09:00 AM' => 'Conferencia De Prensa Claudia Shiembaum Pardo',
        '09:30 AM' => 'NCC Salud',
        '10:00 AM' => 'Reportajes Investigaciones Reel SMRTV',
        '10:30 AM' => 'Ciencia en Todos Lados C-14',
        '11:00 AM' => 'Ana Descalza RTQ ®',
        '11:30 AM' => 'Reportajes / Investigaciones Especiales /Reel SMRTV',
        '12:00 PM' => 'Corte Informativo',
        '12:02 PM' => 'La Post Mañanera SMRTV',
        '12:30 PM' => 'La Post Mañanera SMRTV',
        '01:00 PM' => 'Corte Informativo',
        '01:02 PM' => 'Gente como Todos C-14',
        '01:30 PM' => 'La Unam Responde',
        '02:00 PM' => 'Smrtv Noticias Periodismo Radiofonico',
        '02:30 PM' => 'Smrtv Noticias Periodismo Radiofonico',
        '03:00 PM' => 'La Post Mañanera SMRTV ®',
        '03:30 PM' => 'La Post Mañanera SMRTV ®',
        '04:00 PM' => 'Mi Cuerpo Libre C-14',
        '04:30 PM' => 'Mi Cuerpo Libre C-14',
        '05:00 PM' => 'Curiosamente SMRTV',
        '05:30 PM' => 'Curiosamente SMRTV',
        '06:00 PM' => 'Masiosare Retransmisión C - 14',
        '06:30 PM' => 'Masiosare Retransmisión C - 14',
        '07:00 PM' => 'Corte Informativo',
        '07:02 PM' => 'Un Dia en la Vida SMRTV',
        '07:30 PM' => 'Un Dia en la Vida SMRTV',
        '08:00 PM' => 'Ecos del Quinceo en Vivo SMRTV',
        '08:30 PM' => 'Ecos del Quinceo en Vivo SMRTV',
        '09:00 PM' => 'Hablemos Podcast',
        '09:30 PM' => 'Voces del Congreso',
        '10:00 PM' => 'La Base',
        '10:30 PM' => 'La Base',
        '11:00 PM' => 'Versiones Públicas C-14',
        '11:30 PM' => 'Versiones Públicas C-14',
        '12:00 AM' => 'Cierre De Estacion'
    ],
    'Sabado' => [
        '06:00 AM' => 'Noticiario Ncc',
        '06:30 AM' => 'Reporte Climatico ®',
        '07:00 AM' => 'NCC Salud',
        '07:30 AM' => 'Reportajes Smrtv ®',
        '08:00 AM' => 'Intelige C-11',
        '08:30 AM' => 'Intelige C-11',
        '09:00 AM' => 'Un Dia en... ON C-11',
        '09:30 AM' => 'La Mesa C-11',
        '10:00 AM' => 'Vientos Noticias que Vuelan VC',
        '10:30 AM' => 'Una Mirada  tv UNAM ®',
        '11:00 AM' => 'A la Conquista del Sabor ®',
        '11:30 AM' => '¡Como No! C-14 ®',
        '12:00 PM' => 'Aprovecha ,o Experiencia C-14 ®',
        '12:02 PM' => 'Aprovecha ,o Experiencia C-14 ®',
        '12:30 PM' => 'Ciencia en Todos Lados C-14 ®',
        '01:00 PM' => 'Culturas Úrbanas C-14 ®',
        '01:02 PM' => 'Culturas Úrbanas C-14 ®',
        '01:30 PM' => 'Nunca Nos Fuimos SMRTV ®',
        '02:00 PM' => 'Nunca Nos Fuimos SMRTV ®',
        '02:30 PM' => 'Transformar C-14 ®',
        '03:00 PM' => 'UCEMICH ®',
        '03:30 PM' => 'Arqueología TV UNAM ®',
        '04:00 PM' => 'Suena C-14 ®',
        '04:30 PM' => 'Somos la Resistencia SMRTV',
        '05:00 PM' => 'Somos la Resistencia SMRTV',
        '05:30 PM' => 'Somos la Resistencia SMRTV',
        '06:00 PM' => 'Sesiones SMRTV',
        '06:30 PM' => 'Sesiones SMRTV',
        '07:00 PM' => 'Los Hijos del Maíz Cap-21 ®',
        '07:02 PM' => 'Los Hijos del Maíz Cap-21 ®',
        '07:30 PM' => 'Linea de Tiempo SMRTV ®',
        '08:00 PM' => 'Tabú SMRTV',
        '08:30 PM' => 'Tabú SMRTV',
        '09:00 PM' => 'Ocaranza Otoño Encarcelado',
        '09:30 PM' => 'Residente de la Calle al Zocalo Cap-21',
        '10:00 PM' => 'Chamuco TV C-22',
        '10:30 PM' => 'Chamuco TV C-22',
        '11:00 PM' => 'Chile en Nuestra Mirada C-14',
        '11:30 PM' => 'Chile en Nuestra Mirada C-14',
        '12:00 AM' => 'Cierre De Estacion'
    ],
    'Domingo' => [
        '06:00 AM' => 'Noticiario Ncc',
        '06:30 AM' => 'Reporte Climatico ®',
        '07:00 AM' => 'NCC Salud',
        '07:30 AM' => 'Reportajes Smrtv ®',
        '08:00 AM' => 'Intelige C-11',
        '08:30 AM' => 'Intelige C-11',
        '09:00 AM' => 'Un Dia en... ON C-11',
        '09:30 AM' => 'La Mesa C-11',
        '10:00 AM' => 'Vientos Noticias que Vuelan VC',
        '10:30 AM' => 'Nurio Joya Renaciente ®',
        '11:00 AM' => 'El Último Cazonci SMRTV ®',
        '11:30 AM' => 'El Último Cazonci SMRTV ®',
        '12:00 PM' => 'Comidas con Festejo ®',
        '12:02 PM' => 'Comidas con Festejo ®',
        '12:30 PM' => 'Bien a Gusto ®',
        '01:00 PM' => 'Barrios del Tiempos C-14 ®',
        '01:02 PM' => 'Barrios del Tiempos C-14 ®',
        '01:30 PM' => 'Michoacán Origen y Futuro SMRTV',
        '02:00 PM' => 'Michoacán Origen y Futuro SMRTV',
        '02:30 PM' => 'México Textil Aprende MX ®',
        '03:00 PM' => 'Somos la Resistencia SMRTV',
        '03:30 PM' => 'Somos la Resistencia SMRTV',
        '04:00 PM' => 'Somos la Resistencia SMRTV',
        '04:30 PM' => 'Curiosamente ®',
        '05:00 PM' => 'Querido Monsiváis Cap-21 ®',
        '05:30 PM' => 'Querido Monsiváis Cap-21 ®',
        '06:00 PM' => 'Voces del Congreso ®',
        '06:30 PM' => 'Los Hijos del Maíz Cap-21 ®',
        '07:00 PM' => 'Pueblos que Voy Pasando',
        '07:02 PM' => 'Pueblos que Voy Pasando',
        '07:30 PM' => 'Polvo en el Tiempo SMRTV ®',
        '08:00 PM' => 'Escene Michoacana ®',
        '08:30 PM' => 'Linea de Tiempo ®',
        '09:00 PM' => 'La Fogata SMRTV',
        '09:30 PM' => 'La Fogata SMRTV',
        '10:00 PM' => 'La Hora Nacional',
        '10:30 PM' => 'La Hora Nacional',
        '11:00 PM' => 'Cartas para La Libertad C-14',
        '11:30 PM' => 'Cartas para La Libertad C-14',
        '12:00 AM' => 'Cierre De Estacion'
    ]
    
];


?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Línea de Tiempo TV</title>
<link rel="stylesheet" href="css/estilo.css?v=6.0">

<style>
/* ESTILO DEL TEXTO CLICKEABLE DEL PROGRAMA ACTUAL */
.programa-link {
    color: #ffcccc;
    font-weight: 700;
    text-decoration: underline;
    cursor: pointer;
}

/* highlight para la celda */
.cell-highlight {
    outline: 3px solid #ffdd57;
    box-shadow: 0 0 16px rgba(255, 213, 79, 0.75);
    background: #fff8e6 !important;
}

.programa-info {
    color: #fff;
    margin-top: 8px;
    font-weight: 600;
}

.programa-no-siguiente { color: #ffd1d1; }

.programa-time {
    opacity: 0.95;
    margin-top: 6px;
    font-weight: 600;
}
</style>

</head>
<body>

<header class="site-header">
    <div class="container">

        <div style="height:30px"></div>
        <br><br><br>  <br><br><br>  <br><br><br>  <br><br><br>

        <!-- Reloj -->
        <div id="reloj" class="reloj-digital">00:00 AM</div>

        <!-- PROGRAMAS -->
        <div id="programa-anterior" class="programa-info">Programa Anterior: ---</div>

        <div id="programa-actual" class="programa-info">
            Programa Actual:
            <a id="programa-actual-link"
               class="programa-link"
               href="#"
               target="_blank"
               rel="noopener noreferrer">---</a>
        </div>

        <div id="programa-siguiente" class="programa-info">Programa Siguiente: ---</div>

    </div>
</header>


<main class="container">
    <section class="table-area">
        <div class="table-wrap">

            <table class="timeline">
                <thead>
                    <tr>
                        <th class="col-time">Hora</th>

                        <?php foreach($dias as $i => $d): ?>
                            <th class="day-cell <?= ($i+1 == $dia_actual ? 'dia-actual' : '') ?>"
                                style="background:<?= htmlspecialchars($d['color']) ?>;">
                                <div class="day-date"><?= htmlspecialchars($d['fecha']) ?></div>
                                <div class="day-name"><?= htmlspecialchars($d['dia']) ?></div>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>

                <tbody>
                <?php
                    // pre-calcular hora fin
                    $hora_fin_map = [];
                    for ($i = 0; $i < count($horas); $i++) {
                        $hora_fin_map[$horas[$i]] = isset($horas[$i+1]) ? $horas[$i+1] : 'Fin del Día';
                    }
                ?>

                <?php foreach($horas as $idx => $h): ?>
                    <tr class="<?= ($h == $hora_actual_completa ? 'hora-actual' : '') ?>">

                        <td class="col-time"><?= htmlspecialchars($h) ?></td>

                        <?php foreach($dias as $i => $d): ?>

                            <?php
                                $dia = $d['dia'];
                                $text = $actividades[$dia][$h] ?? '';
                                $safe_time = str_replace([':', ' '], ['_', '_'], $h);
                                $cell_id = 'cell-' . $dia . '-' . $safe_time;
                                $start = $h;
                                $end = $hora_fin_map[$h] ?? 'Fin del Día';
                            ?>

                            <td id="<?= htmlspecialchars($cell_id) ?>"
                                class="cell-activity <?= ($h == $hora_actual_completa && $dia == $nombres[$dia_actual - 1] ? 'celda-actual' : '') ?>"
                                data-start="<?= htmlspecialchars($start) ?>"
                                data-end="<?= htmlspecialchars($end) ?>">

                                <?php if($text): ?>
                                    <div class="activity"><?= htmlspecialchars($text) ?></div>
                                    <div class="programa-time">
                                        <?= htmlspecialchars($start) ?> - <?= htmlspecialchars($end) ?>
                                    </div>
                                <?php else: ?>
                                    <div class="empty">&nbsp;</div>
                                <?php endif; ?>

                            </td>

                        <?php endforeach; ?>

                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

        </div>
    </section>
</main>


<script>
// =========================
// Reloj digital
// =========================
function relojEnVivo() {
    let ahora = new Date();
    let h = ahora.getHours();
    let m = ahora.getMinutes();
    let s = ahora.getSeconds();
    let ampm = h >= 12 ? "PM" : "AM";
    let h12 = h % 12 || 12;

    let txt = `${h12.toString().padStart(2,'0')}:${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')} ${ampm}`;
    document.getElementById("reloj").innerText = txt;
}
setInterval(relojEnVivo,1000);
relojEnVivo();


// =========================
// PROGRAMA ACTUAL
// =========================
function actualizarProgramas() {

    const ahora = new Date();

    let horas = ahora.getHours();
    let minutos = ahora.getMinutes();
    let ampm = horas >= 12 ? "PM" : "AM";
    let h12 = horas % 12 || 12;

    let hora_actual =
        `${h12.toString().padStart(2,'0')}:${minutos.toString().padStart(2,'0')} ${ampm}`;

    // Día actual
    let diasPHP = ["Lunes","Martes","Miercoles","Jueves","Viernes","Sabado","Domingo"];

    let indiceDia = ahora.getDay();
    indiceDia = indiceDia === 0 ? 6 : indiceDia - 1;
    let diaActual = diasPHP[indiceDia];

    let horasPHP = <?= json_encode($horas) ?>;
    let actividadesPHP = <?= json_encode($actividades) ?>;

    function toMinutes(t) {
        let [hm, ap] = t.split(" ");
        let [h, m] = hm.split(":").map(Number);
        if (ap === "PM" && h !== 12) h += 12;
        if (ap === "AM" && h === 12) h = 0;
        return h*60 + m;
    }

    let indexActual = horasPHP.indexOf(hora_actual);

    if (indexActual === -1) {
        for (let i=0;i<horasPHP.length;i++){
            if (toMinutes(horasPHP[i]) > toMinutes(hora_actual)) {
                indexActual = i - 1;
                break;
            }
        }
        if (indexActual < 0) indexActual = horasPHP.length - 1;
    }

    let indexAnterior = indexActual - 1;
    let indexSiguiente = indexActual + 1;

    let hAnterior = horasPHP[indexAnterior] || null;
    let hActual = horasPHP[indexActual] || null;
    let hSiguiente = horasPHP[indexSiguiente] || null;

    let textoAnterior = hAnterior ? (actividadesPHP[diaActual][hAnterior] ?? '---') : '---';
    let textoActual = hActual ? (actividadesPHP[diaActual][hActual] ?? '---') : '---';
    let textoSiguiente = hSiguiente ? (actividadesPHP[diaActual][hSiguiente] ?? null) : null;

    function capWords(str) {
        if (!str || str === '---') return '---';
        return str.split(' ').map(w =>
            w.charAt(0).toUpperCase() + w.slice(1).toLowerCase()
        ).join(' ');
    }

    document.getElementById("programa-anterior").innerText =
        "Programa Anterior: " + (textoAnterior === '---'
        ? '---'
        : capWords(textoAnterior) + " (" + (hAnterior||'---') + ")");

    // PROGRAMA ACTUAL COMO ENLACE
    const actualLink = document.getElementById("programa-actual-link");

    let displayText = (textoActual==='---')
        ? '---'
        : capWords(textoActual)+" ("+hActual+" - "+(hSiguiente?hSiguiente:'Fin del Día')+")";

    actualLink.innerText = displayText;
    actualLink.onclick = function(){
        window.open("https://sistemamichoacano.tv/television/","_blank","noopener");
        return false;
    };

    // Resaltar celda actual
    let safe = (hActual||'').replace(':','_').replace(' ','_');
    let cellId = 'cell-' + diaActual + '-' + safe;

    document.querySelectorAll('.cell-highlight')
        .forEach(x=>x.classList.remove('cell-highlight'));

    let el = document.getElementById(cellId);
    if (el) el.classList.add('cell-highlight');

    // PROGRAMA SIGUIENTE
    const siguienteEl = document.getElementById("programa-siguiente");

    if (!textoSiguiente) {
        siguienteEl.innerText =
            "Programa Siguiente: No hay más programación — Último: "+
            capWords(textoActual)+" ("+hActual+")";
        siguienteEl.classList.add('programa-no-siguiente');
    } else {
        siguienteEl.innerText =
            "Programa Siguiente: " +
            capWords(textoSiguiente) +
            " (" + hSiguiente + ")";
        siguienteEl.classList.remove('programa-no-siguiente');
    }
}

setInterval(actualizarProgramas, 10000);
actualizarProgramas();
</script>

</body>
</html>