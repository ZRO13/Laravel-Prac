<?php
session_start();
$_SESSION['nombre']='julio';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Formulario Básico</title>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

    <h1>Formulario de Contacto</h1>

    @if(session('mensaje'))
        <p style="color: green;">{{ session('mensaje') }}</p>
    @endif

    <form action="{{ route('formulario.enviar') }}" method="POST">
        @csrf

        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" required><br><br>

        <label for="email">Correo Electrónico:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="mensaje">Mensaje:</label><br>
        <textarea id="mensaje" name="mensaje" required></textarea><br><br>

        <button type="submit">Enviar</button>
    </form>

</body>
</html>
