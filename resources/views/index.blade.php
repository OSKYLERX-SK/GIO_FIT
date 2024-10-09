<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NOVA FIT</title>
    <link rel="stylesheet" href="{{asset('css/styleindex.css')}}">
</head>

<script>
    function irAbeforeLogin() {
        window.location.href = "beforeLogin.blade.php"; // Cambia "login.html" por el nombre de tu archivo de inicio de sesión
    }
</script>

<script>
    function irALogin() {
        window.location.href = "login.blade.php"; // Cambia "login.html" por el nombre de tu archivo de inicio de sesión
    }
</script>

<script>
    function irARegister() {
        window.location.href = "register.blade.php"; // Cambia "login.html" por el nombre de tu archivo de inicio de sesión
    }
</script>

<body>
    <header class="navbar">
        <div class="logo">
            <h1>NOVA FIT</h1>
        </div>
        <div class="menu">
            <<button class="btn" onclick="irARegister()">REGÍSTRATE</button> 
            <<button class="btn" onclick="irAbeforeLogin()">INICIAR SESIÓN</button> 
            
                

        </div>
    </header>

    <div class="container">
        <section class="banner">
            <img src="banner.jpg.png" alt="Banner NOVA FIT">
                
            </div>
        </section>


    

</body>
</html> 



