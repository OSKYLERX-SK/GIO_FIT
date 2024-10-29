<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('css/stylelogout.css')}}">
    <title>PerfilAdministrativo</title>
</head>

<body>
    <div class="dashboard">
        <div class="base">
            <h1>Perfil Administrativo</h1>
            <button>Cerrar Sesion</button>
            <button>HOME</button>
        </div>

        <div class="botones">
            <button onclick="showform(1)">INFORMACION</button>
            <button onclick="showform(2)">REGISTRAR USUARIO</button>
            <button onclick="showform(3)">EDITAR USUARIO</button>
            <button onclick="showform(4)">ELIMINAR USUARIO</button>
            <button onclick="showform(5)">ADMINISTRAR PAGO</button>
        </div>
    </div>



    <div class="vistas">
        <div id="vistascontainer">
            aqui se muestran los formularios 
        </div>
    </div>


</body>

<script>

    function showform(number) {
        const formcontainer = document.getElementById('vistascontainer');
        formbody = '';
        switch (number) {
            case 1:
                formbody = informacion();
                break;
            case 2:
                formbody = registrar();
                break;
            case 3:
                formbody = editar();
                break;
            case 4:
                formbody = eliminar();
                break;
            case 5:
                formbody = pago();
                break;
        }
        formcontainer.innerHTML = formbody;
    }

    function informacion() {
        return '<h1>INFORMACION</h1><brr><h2>{{$nombre}}</h2><br> <h2>{{$correo}}</h2><br> <h2>{{$telefono}}</h2><br>\
                <h2>{{$sexo}}</h2><br>';

    }

    function registrar() {
        return ' <h1>REGISTRAR USUARIO</h1> <br> <p>{{$info}}</p> \
                <form action="/register" method="post">\
                    @csrf \
                    <label for="id">ID:</label>\
                    <input type="text" id="ID" name="id" placeholder="ID" required>\
                    \
                    <label for="email">Correo Electrónico:</label>\
                    <input type="email" id="Correo" name="email" placeholder="ejemplo@dominio" required>\
                    \
                    <label for="telefono">Telefono:</label>\
                    <input type="tel" id="Telefono" name="id" placeholder="Ejm. 71234567" required>\
                    \
                    <label for="nombre">Nombre:</label>\
                    <input type="text" id="Nombre" name="nombre" placeholder="Nombre" required>\
                    \
                    <label for="dob">Fecha de Nacimiento:</label>\
                    <input type="date" id="Fecha_nacimiento" name="dob" required>\
                    \
                    <label>Sexo:</label>\
                    <label>\
                        <input type="radio" name="Sexo" value="M" required>Masculino\
                    </label>\
                    <label>\
                        <input type="radio" name="Sexo" value="F" required>Femenino\
                    </label>\
                    \
                    <input type="hidden" name="AdminID" value="{{$AdminId}}">\
                    \
                    <button type="submit">REGISTRAR</button>\
                </form>';
    }

    function editar() {
        return ' <h1>EDITAR USUARIO</h1> <br> <p>{{$info}}</p> \
                <form action="/perfiladmin/editar" method="post">\
                    @csrf \
                    <label for="id">ID:</label>\
                    <input type="text" id="ID" name="id" placeholder="ID" required>\
                    \
                    <label for="email">Correo Electrónico:</label>\
                    <input type="email" id="Correo" name="email" placeholder="ejemplo@dominio" required>\
                    \
                    <label for="telefono">Telefono:</label>\
                    <input type="tel" id="Telefono" name="id" placeholder="Ejm. 71234567" required>\
                    \
                    <label for="name">Nombre:</label>\
                    <input type="text" id="Nombre" name="name" placeholder="Nombre" required>\
                    \
                    <label for="dob">Fecha de Nacimiento:</label>\
                    <input type="date" id="Fecha_nacimiento" name="dob" required>\
                    \
                    <label>Sexo:</label>\
                    <label>\
                        <input type="radio" name="Sexo" value="M" required>Masculino\
                    </label>\
                    <label>\
                        <input type="radio" name="Sexo" value="F" required>Femenino\
                    </label>\
                    \
                    <input type="hidden" name="AdminID" value="{{$AdminId}}">\
                    \
                    <button type="submit">EDITAR</button>\
                </form>';
    }

</script>

<style>
    * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    display: flex;
    height: 100vh;
}

.dashboard {
    background-color: yellow; /* Sección amarilla */
    width: 30%; /* 30% de la pantalla */
    padding: 20px;
}

.vistas {
    background-color: #333; /* Sección oscura */
    color: white;
    width: 70%; /* 70% de la pantalla */
    padding: 20px;
    overflow-y: auto; /* Permitir scroll si el contenido es muy largo */
}

h1, h2, button {
    margin-bottom: 10px;
}

button {
    cursor: pointer;
    padding: 10px 15px;
    margin-right: 5px;
    background-color: #444; /* Botones con color oscuro */
    color: white;
    border: none;
    border-radius: 5px;
}

button:hover {
    background-color: #555; /* Cambio de color en hover */
}

#vistascontainer {
    margin-top: 20px;
}

</style>

</html>