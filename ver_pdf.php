<?php
session_start();
if (empty($_SESSION['user']) || !in_array($_SESSION['user']['rol'] ?? '', ['docente', 'autor'], true)) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Guía de Laboratorio Avanzada de Vensim — PDF</title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64' fill='none'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='64' y2='64' gradientUnits='userSpaceOnUse'%3E%3Cstop offset='0%25' stop-color='%231d4ed8'/%3E%3Cstop offset='100%25' stop-color='%230d9488'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='64' height='64' rx='14' fill='url(%23g)'/%3E%3Cpath d='M16 14h4v4h4v4h-4v4h-4v-4h-4v-4h4v-4z' fill='%23fff' fill-opacity='.9'/%3E%3Cpath d='M10 42h9l5-14 7 22 6-18 5 10h12' stroke='%23fff' stroke-width='3.6' stroke-linecap='round' stroke-linejoin='round'/%3E%3Ccircle cx='48' cy='18' r='4' fill='%2399f6e4'/%3E%3Ccircle cx='54' cy='42' r='3' fill='%23fff'/%3E%3C/svg%3E">
  <link rel="alternate icon" type="image/png" href="assets/img/favicon.png?v=3">
  <style>
    html, body { margin: 0; padding: 0; width: 100%; height: 100%; overflow: hidden; background: #1e293b; }
    iframe { position: fixed; inset: 0; width: 100%; height: 100%; border: 0; }
  </style>
</head>
<body>
  <iframe src="assets/downloads/GUIA_LABORATORIO_VENSIM_CALIBRADA_2020_2023.pdf" title="Guía de Laboratorio Avanzada de Vensim"></iframe>
</body>
</html>
