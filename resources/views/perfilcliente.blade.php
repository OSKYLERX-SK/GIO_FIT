<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil Usuario</title>
    <link rel="stylesheet" href="{{asset('css/styleperfilcliente.css')}}">
</head>

<body>
    <div class="container">
        <!-- Barra Lateral -->
        <div class="sidebar">
            <div class="profile-section">
                <img src="{{asset('images/profile.png')}}" alt="Foto de perfil" class="profile-pic">
                <h2>{{$nombre}}</h2>
            </div>
            <nav class="menu">
                <a href="#" class="menu-item"><img src="{{asset('images/datos.png')}}" alt=""> Mis datos</a>
                <a href="#" class="menu-item"><img src="{{asset('images/pagos.png')}}" alt=""> Mis pagos</a>
                <a href="#" class="menu-item"><img src="{{asset('images/informes.png')}}" alt=""> Mis informes</a>
            </nav>

            <button class="logout-btn" onclick="window.location.href='/logout'">Cerrar sesión</button>
        </div>


        <!-- Contenido principal -->
        <div class="main-content">
            <div id="vistas">
                aqui se veran los atributos de cliente
            </div>
        </div>
    </div>
</body>

<script>
    function showform($num) {
        const container = document.getElementById("vistas");
        let cuerpodiv = "";
        switch ($num) {
            case 1:
                cuerpodiv = info();
                break;

            case 2:
                cuerpodiv = pago();
                break;

            case 3:
                cuerpodiv = suscripcion();
                break;

            case 4:
                cuerpodiv = seguimiento();
                break;

            case 5:
                cuerpodiv = antecedente();
                break;

            default:
                break;
        }
        container.innerHTML = cuerpodiv;
    }

    function antecedente(){
        let cuerpo = "";

        return cuerpo;
    }
</script>

</html>