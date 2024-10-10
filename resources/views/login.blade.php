<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - NOVA FIT</title>
    <link rel="stylesheet" href="{{asset('css/stylelogin.css')}}"> <!-- Enlace a tu archivo CSS -->
</head>


<body>
    <div class="sidebar">
        <h1>N<br>
            O<br>
            V<br>
            A<br>
            F<br>
            I<br>
            T
        </h1>
            
        </div><!-- Logo o nombre de la marca -->
    <div class="container">
       
        </div>
        <div class="form-container">
            <h2>INICIAR SESIÓN</h2>
            <p>Inicie sesión para continuar</p>
            <form action="perfiladmin" method="POST"> <!-- Cambia "dashboard.html" por la página que desees -->
                @csrf
                <input type="text" placeholder="USUARIO" required>
                <input type="password" placeholder="CONTRASEÑA" required>
                <button class="btn" onclick="window.location.href='perfiladmin'">ACCEDER</button>
                <input type="hidden" name="Rol" value="{{datos}}"></input>
            </form>
            <p><br>¿No tienes una cuenta? <a href="register">Regístrate</a></p>

        </div>
    </div>
</body>
</html>


