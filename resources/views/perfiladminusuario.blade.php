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
            <button onclick="showform(1)">INFORMACION</button>
            <button onclick="showform(2)">REGISTRAR USUARIO</button>
            <button onclick="showform(3)">EDITAR USUARIO</button>
            <button onclick="showform(4)">ELIMINAR USUARIO</button>
            <button onclick="showform(5)">VER USUARIO</button>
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
    function showform(number) {
        const container = document.getElementById("vistascontainer");
        cuerpo = '';
        switch (number) {
            case 1:
                cuerpo = informacion();
                break;
            case 2:
                cuerpo = registrar();
                break;
            case 3:
                cuerpo = editar();
                break;
            case 4:
                cuerpo = eliminar();
                break;
            case 5:
                cuerpo = ver();
                break;
        }
        container.innerHTML = cuerpo;
    }

    function informacion() {
        return ` <h1>INFORMACION</h1><br><h2>Nombre: {{$nombre}}</h2><br> <h2>Correo: {{$correo}}</h2><br> <h2>Telefono: {{$telefono}}</h2><br>
                <h2>Sexo: {{$sexo}}</h2><br>
                <h2>ID: {{$ID}}</h2> `;
    }

    function registrar() {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        return `  <h1>REGISTRAR USUARIO</h1> <br> <p>{{$info}}</p> 
                    <form action="/perfiladmin/usuario" method="post">
                    <input type="hidden" name="_token" value="${token}">
                    
                    <label for="id">ID:</label>
                    <input type="text" id="ID" name="ID" placeholder="ID" required>

                    <label for="nombre">Nombre:</label>
                    <input type="text" id="Nombre" name="Nombre" placeholder="Nombre" required>
                    
                    <label for="email">Correo Electrónico:</label>
                    <input type="email" id="Correo" name="Email" placeholder="ejemplo@dominio" required>
                    
                    <label for="telefono">Telefono:</label>
                    <input type="tel" id="Telefono" name="Telefono" placeholder="Ejm. 71234567" required>
                    
                    <label for="contrasena">Contraseña:</label>
                    <input type="password" id="Contrasena" name="Contrasena" placeholder="Contrasena" required>
                    
                    <label for="Fecha_nacimiento">Fecha de Nacimiento:</label>
                    <input type="date" id="Fecha_nacimiento" name="Fecha_nacimiento" required>
                    
                    <label> Roles: </label>
                    <div class="checkboxes">
                        <label><input type="checkbox" name="Roles[]" value="C"> Cliente </label>
                        <label><input type="checkbox" name="Roles[]" value="A"> Administrativo </label>
                        <label><input type="checkbox" name="Roles[]" value="I"> Instructor </label>
                        <label><input type="checkbox" name="Roles[]" value="N"> Nutricionista </label>
                    </div>

                    <label>Sexo:</label>
                    <div class="radio">
                        <label>
                            <input type="radio" name="Sexo" value="M">Masculino
                        </label>
                        <label>
                            <input type="radio" name="Sexo" value="F">Femenino
                        </label>
                    </div>

                    <input type="hidden" name="AdminID" value=1234> <!-- modificaaaaar -->
                    <input type="hidden" name="Peticion" value="Registrar">
                    <button type="button" onclick="EnviarRegistro()">REGISTRAR</button> 
                    </form>`;
    }

    function editar() {
        let csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        return ` <h1>EDITAR USUARIO</h1> <br> <p>{{$info}}</p> 
                <form action="/perfiladmin/usuario" method="post">
                    
                    <input type="hidden" name="_token" value="${csrfToken}">
                    <label for="id">ID:</label>
                    <input type="text" id="ID" name="id" placeholder="ID" required>
                    
                    <label for="email">Correo Electrónico:</label>
                    <input type="email" id="Correo" name="email" placeholder="ejemplo@dominio" required>
                    
                    <label for="telefono">Telefono:</label>
                    <input type="tel" id="Telefono" name="telefono" placeholder="Ejm. 71234567" required>
                    
                    <label for="name">Nombre:</label>
                    <input type="text" id="Nombre" name="name" placeholder="Nombre" required>
                    
                    <label for="dob">Fecha de Nacimiento:</label>
                    <input type="date" id="Fecha_nacimiento" name="dob" required>
                    
                    <label>Sexo:</label>
                    <div class="radio">
                        <label>
                            <input type="radio" name="Sexo" value="M">Masculino
                        </label>
                        <label>
                            <input type="radio" name="Sexo" value="F">Femenino
                        </label>
                    </div>

                    <input type="hidden" name="AdminID" value="{{$ID}}">
                    <input type="hidden" name="Peticion" value="Editar">
                    
                    <button type="submit">EDITAR</button>
                </form> `;
    }
</script>


</html>