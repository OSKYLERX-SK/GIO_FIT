<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interfaz NOVAFIT</title>
    <link rel="stylesheet" href="{{asset('css/stylebeforelogin.css')}}">
</head>
<body>
    <div class="sidebar">
        <h1>
            <h1>N<br>
                O<br>
                V<br>
                A<br>
                F<br>
                I<br>
                T
            </h1>
        </h1>
    </div>

    <div class="container">
        <a href="login" class="card"> <!-- Enlace para CLIENTE -->
            <img src="{{asset('images/cliente.png' )}}"alt="Cliente">
            <h2>CLIENTE</h2>
        </a>
        <a href="login" class="card"> <!-- Enlace para INSTRUCTOR -->
            <img src="{{asset('images/instructor.png' )}}" alt="Instructor">
            <h2>INSTRUCTOR</h2>
        </a>
        <a href="login" class="card"> <!-- Enlace para ADMINISTRATIVO -->
            <img src="{{asset('images/administrativo.png' )}}" alt="Administrativo">
            <h2>ADMINISTRATIVO</h2>
        </a>
        <a href="login" class="card"> <!-- Enlace para NUTRICIONISTA -->
            <img src="{{asset('images/nutricionista.png' )}}" alt="Nutricionista">
            <h2>NUTRICIONISTA</h2>
        </a>
    </div>
    
</body>
</html>
