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
        <div class=contenido>
            <h1>Perfil Administrativo</h1>
        </div>
        <div class="base">
            <button>Cerrar Sesion</button>
            <button>HOME</button>
        </div>

        <div class="botones">
            <form action="/perfiladmin" method='post'>
                @csrf
                <button type="submit" name="Peticion" value="Usuario">USUARIO</button>
                <button type="submit" name="Peticion" value="Perfil">PERFIL</button>
                <button type="submit" name="Peticion" value="Pago">PAGO</button>
                <button type="submit" name="Peticion" value="Suscripcion">SUSCRIPCION</button>
                <button type="submit" name="Peticion" value="Promociones">PROMOCIONES</button>
                <button type="submit" name="Peticion" value="Disciplinas">DISCIPLINAS</button>
                <button type="submit" name="Peticion" value="Salas">SALAS</button>
                <input type="hidden" name="ID" value={{$ID}}>
            </form>
        </div>
    </div>

    <div class="vistas">
        <div id="vistascontainer">
            <h1>INFORMACION</h1>
            <br>
                Nombre: {{$nombre}}<br>
                Correo: {{$correo}}<br>
                Telefono: {{$telefono}}<br>
                Sexo: {{$sexo}}<br>
                ID: {{$ID}}<br>
        </div>
    </div>

</body>

</html>