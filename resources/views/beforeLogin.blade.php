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

    
    <form action="/login" method="POST">
        <div class="container">
             <!-- <a href="login" class="card"> <!-- Enlace para CLIENTE 
                < src="{{asset('images/cliente.png' )}}" alt="Cliente">
                <h2>CLIENTE</h2>
            </a>
            <a href="login" class="card"> <!-- Enlace para INSTRUCTOR -
                <img src="{{asset('images/instructor.png' )}}" alt="Instructor">
                <h2>INSTRUCTOR</h2>
            </a>
            <a href="login" class="card"> <!-- Enlace para ADMINISTRATIVO 
                <img src="{{asset('images/administrativo.png' )}}" alt="Administrativo">
                <h2>ADMINISTRATIVO</h2>
            </a>
            <a href="login" class="card"> 
                <img src="{{asset('images/nutricionista.png' )}}" alt="Nutricionista">
                <h2>NUTRICIONISTA</h2>
            </a>
            -->
            @csrf <!-- Si usas Laravel, no olvides incluir el token CSRF -->
            
            <button type="submit" name="Rol" value="C" class="card">
                <img src="{{asset('images/cliente.png' )}}">
                <h2>CLIENTE</h2>
            </button>
            <button type="submit" name="Rol" value="A" class="card">
                <img src="{{asset('images/instructor.png' )}}">
                <h2>ADMINISTRATIVO</h2>
            </button>
            <button type="submit" name="Rol" value="I" class="card">
                <img src="{{asset('images/administrativo.png' )}}">
                <h2>INSTRUCTOR</h2>
            </button>
            <button type="submit" name="Rol" value="N" class="card">
                <img src="{{asset('images/nutricionista.png' )}}" alt="Imagen">
                <h2>NUTRICIONISTA</h2>
            </button>
        </div>
    </form>
    
</body>
</html>
