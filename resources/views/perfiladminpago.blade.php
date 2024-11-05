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
        switch (number) {
            case 1:
                informacion();
                break;
            case 2:
                registrar();
                break;
            case 3:
                editar();
                break;
            case 4:
                eliminar();
                break;
            case 5:
                ver();
                break;
        }
    }

    function informacion() {
        return ` <h1>INFORMACION</h1><br><h2>Nombre: {{$nombre}}</h2><br> <h2>Correo: {{$correo}}</h2><br> <h2>Telefono: {{$telefono}}</h2><br>
                <h2>Sexo: {{$sexo}}</h2><br>
                <h2>ID: {{$ID}}</h2> `;
    }

    function registrar() {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const container = document.getElementById("vistascontainer");
        cuerpo = `
                     <h1>REGISTRAR USUARIO</h1> <br> <p>{{$info}}</p> 
                    <form method="post" action="/perfiladmin/usuario">
                    <input type="hidden" name="_token" value="${csrfToken}">
                    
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
                    <label><input type="checkbox" name="Roles[]" value="C"> Cliente </label>
                    <label><input type="checkbox" name="Roles[]" value="A"> Administrativo </label>
                    <label><input type="checkbox" name="Roles[]" value="I"> Instructor </label>
                    <label><input type="checkbox" name="Roles[]" value="N"> Nutricionista </label>
                    
                    <label>Sexo:</label>
                    <label>
                        <input type="radio" name="Sexo" value="M">Masculino
                    </label>
                    <label>
                        <input type="radio" name="Sexo" value="F">Femenino
                    </label>

                    <input type="hidden" name="AdminID" value=1234> <!-- modificaaaaar -->
                    <input type="hidden" name="Peticion" value="Registrar">
                    <button type="submit">REGISTRAR</button> 
                    </form>`;
        container.innerHTML = cuerpo;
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
                    <label>
                        <input type="radio" name="Sexo" value="M">Masculino
                    </label>
                    <label>
                        <input type="radio" name="Sexo" value="F">Femenino
                    </label>
                    
                    <input type="hidden" name="AdminID" value="{{$ID}}">
                    <input type="hidden" name="Peticion" value="Editar">
                    
                    <button type="submit">EDITAR</button>
                </form> `;
    }

    function mandar(peticion) {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const data = {
            Peticion: peticion,
            ID: {
                {
                    $ID
                }
            },
            _token: token,
        };

        $.ajax({
            url: '/perfilcliente', // Cambia esto por la URL a la que deseas enviar los datos
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data), // Convierte el objeto a JSON
            headers: {
                'X-CSRF-TOKEN': token // Incluir el token CSRF en los encabezados
            },
            success: function(response) {
                tbody = ''; // Inicializar tbody
                dato = JSON.parse(response);
                for (let i = 0; i < dato.length; i++) {
                    pago = dato[i];
                    tbody += `<tr>
                                <td>${pago.Fecha}</td>
                                <td>${pago.SuscripcionID}</td>
                                <td>${pago.PromocionesID}</td>
                                <td>${pago.Monto_total}</td>
                                <td>${pago.Metodo_de_pago}</td>
                              </tr>`;
                }
                cuerpo = `<h2>Lista de Pagos</h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Suscripcion</th>
                                    <th>Promoción</th>
                                    <th>Monto Total</th>
                                    <th>Metodo de Pago</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${tbody}
                            </tbody>
                        </table>`;

                const container = document.getElementById("vistascontainer");
                container.innerHTML = cuerpo;
                // Agregar el contenido generado al tbody de la tabla
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }
</script>


</html>