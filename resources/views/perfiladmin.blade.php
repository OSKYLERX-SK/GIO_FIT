<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('css/styleperfiladmin.css')}}">
    <title>PerfilAdministrativo</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <div class="dashboard">

        <h1>Perfil Administrativo</h1>
        <div class="base">
            <button>Cerrar Sesion</button>
            <button>HOME</button>
        </div>

        <div class="botones">
            <button onclick="Usuario()">USUARIO</button>
            <button onclick="Perfil()">PERFIL</button>
            <button onclick="Pago()">PAGO</button>
            <button onclick="Suscripcion()">SUSCRIPCION</button>
            <button onclick="Promociones()">PROMOCIONES</button>
        </div>
    </div>

    <div class="vistas">
        <div id="vistascontainer">
            <h1>INFORMACION</h1>
            <brr>
                <h2>Nombre: {{$nombre}}</h2><br>
                <h2>Correo: {{$correo}}</h2><br>
                <h2>Telefono: {{$telefono}}</h2><br>
                <h2>Sexo: {{$sexo}}</h2><br>
                <h2>ID: {{$ID}}</h2><br>
        </div>
    </div>

</body>

<script>
function Usuario(){
    window.location.href = "perfiladmin/usuario";
}

function Perfil(){
    window.location.href = "perfiladmin/perfil";
}

function Pago(){
    window.location.href = "perfiladmin/pago";
}

function Suscripcion(){
    window.location.href = "perfiladmin/suscripcion";
}

function Promociones(){
    window.location.href = "perfiladmin/promociones";
}

</script>