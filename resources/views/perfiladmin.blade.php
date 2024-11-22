<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('css/styleperfiladmin.css')}}">
    <title>PerfilAdministrativo</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
            <button onclick="info()">INFORMACION</button>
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

<script>
    function info() {
        const container = document.getElementById('vistascontainer');
        container.innerHTML = ` <h1>INFORMACION</h1><br>
            <br>
                <form id='formulario'>
                    <p id='info'>{{$info}}</p>
                    <label for='ID'>ID:
                        <input type='text' name='ID' id='ID' placeholder='ID' value="{{$ID}}" required readonly>
                    </label>

                     <label for='Nombre'>Nombre:
                        <input type='text' name='Nombre' id='Nombre' placeholder='Nombre' value="{{$nombre}}" required>
                    </label>

                     <label for='Telefono'>Telefono:
                        <input type='text' name='Telefono' id='Telefono' placeholder='Telefono' value="{{$telefono}}" required>
                    </label>

                     <label for='Correo'>Correo:
                        <input type='email' name='Correo' id='Correo' placeholder='Correo' value="{{$correo}}" required>
                    </label>

                     <label for='Sexo'>Sexo:
                        <input type='Text' name='Sexo' id='Sexo' placeholder='Sexo' value="{{$sexo}}" required>
                    </label>

                    <label for='Fecha'>Fecha:
                        <input type='date' name='Fecha' id='Fecha' placeholder='Fecha' value="{{$fecha}}" required>
                    </label>

                    <label for='Contrasena'>Contraseña:
                        <input type='text' name='Contrasena' id='Contrasena' placeholder='Contrasena' value="{{$contrasena}}" required>
                    </label>
                    
                    <input type="hidden" id="perfilid" value={{$perfilid}}>
                
                    <button type='button' onclick='enviar("InfoPost")'>EDITAR</button>
                </form>`;
    }

    function enviar(peticion) {
        let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let data = {
            '_token': token,
            'ID': '{{ $ID }}',
            'Peticion': peticion,
        };

        switch (peticion) {
            case 'InfoPost':
                data['UsuarioID']=document.getElementById('ID').value;
                data['Nombre']=document.getElementById('Nombre').value;
                data['Correo']=document.getElementById('Correo').value;
                data['Telefono']=document.getElementById('Telefono').value;
                data['Sexo']=document.getElementById('Sexo').value;
                data['Fecha']=document.getElementById('Fecha').value;
                data['Contrasena']=document.getElementById('Contrasena').value;
                data['PerfilID']=document.getElementById('perfilid').value;
                break;
        }
        console.log(data);
        $.ajax({
            url: '/perfiladmin', // Cambia esto por la URL a la que deseas enviar los datos
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data), // Convierte el objeto a JSON
            headers: {
                'X-CSRF-TOKEN': token // Incluir el token CSRF en los encabezados
            },
            success: function(response) {
                console.log(response);
                let datos = JSON.parse(response);
            },
            error: function(xhr, status, error) {
                console.error('Error:', error, xhr, status);
            }
        });
    }
</script>

</html>