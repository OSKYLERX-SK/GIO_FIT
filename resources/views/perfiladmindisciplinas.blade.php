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
            <button onclick="showform(1)">INFORMACION</button>
            <button onclick="showform(2)">AÑADIR DISCIPLINA</button>
            <button onclick="showform(3)">EDITAR DISPLINA</button>
            <button onclick="showform(4)">ELIMINAR DISCIPLINA</button>
            <button onclick="showform(5)">VER DISCIPLINAS</button>
        </div>
    </div>

     <!-- hacer una opcion para que se vea por roles, por ejemplo solo los administrativos, solo clientes, etc
          o que se vea una opcion para buscar perfiles por nombre de usuario-->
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
    <!-- revisar comillas simples y dobles en los otros blade.php de admin -->
</body>

<script>

    function showform(number) {
        switch (number) {
            case 1:
                informacion();
                break;
            case 2:
                anadir();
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

    function informacion(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = ` <h1>INFORMACION</h1><br>
                                    Nombre: {{$nombre}}<br>
                                    Correo: {{$correo}}<br>
                                    Telefono: {{$telefono}}<br>
                                    Sexo: {{$sexo}}<br>
                                    ID: {{$ID}}<br>`;
    }

    function anadir(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `   <h1>REGISTRAR PERFIL</h1> <br>
                    <form action="/perfiladmin/disciplinas" method="post" id="formulario">

                        <p id="info">{{$info}}</p> 
                        <label for="Nombre">Nombre:</label>
                        <input type="text" id="Nombre" name="Nombre" placeholder="Nombre" required>
                        <label for="Grupo">Grupo:</label>
                        <input type="text" id="Grupo" name="Grupo" placeholder="Grupo" required>
                        <label for="Sala">Sala:</label>
                        <input type="number" id="IDsala" name="Sala" placeholder="Sala" required>
                        <button type="button" onclick="enviar('AnadirGet')">AÑADIR</button> 

                    </form> `;
    }

    function editar(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `   <h1>EDITAR PERFIL</h1> <br>
                    <form action="/perfiladmin/perfil" method="post" id="formulario">

                        <p id="info">{{$info}}</p> 
                        <label for="ID">ID:</label>
                        <input type="text" id="ID" name="ID" placeholder="ID" required>

                        <button type="button" onclick="enviar('EditarGet')">BUSCAR</button> 
                      
                    </form> `;
    }

    function eliminar(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = ` <h1>ELIMINAR PERFIL</h1>
                                <form action='/perfiladmin/perfil' method='post' id=formulario>
                                    <p id='info'> {{$info}} </p>
                                    <label for='ID'>ID:
                                        <input id='ID' name='ID' placeholder='ID USUARIO' required>
                                    </label>

                                    <button type='button' onclick="enviar('EliminarGet')">BUSCAR</button>
                                </form>`;
    }

    function ver(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = ` 
                            <div class="table-container">
                                <h2>LISTA PERFILES</h2>
                                <p id='info'>{{$info}}</p>
                                
                                <table>
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Tipo</th>
                                            <th>Estado</th>
                                            <th>UsuarioID</th>
                                            <th>AdminID</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodycontent">

                                    </tbody>
                                </table>
                          </div>
        `;
        enviar('Listar');
    }

    function enviar(peticion){
        const container = document.getElementById('formulario');
        let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        let datos = {
            'ID' : '{{$ID}}',
            'Peticion' : peticion,
            '_token' : token,
        }
        switch (peticion){
            case 'RegistrarGet':
                datos['ClienteID'] = document.getElementById('ID').value;
                break;

            case 'RegistrarPost':
                datos['ClienteID'] = document.getElementById('ID').value;
                datos['Contrasena'] = document.getElementById('Contrasena').value;
                datos['Tipo'] = document.getElementById('Tipo').value;
                switch (datos['Tipo']){
                    case 'A':
                        datos['Cargo'] = document.getElementById('Cargo').value; 
                        datos['Turno'] = document.getElementById('Turno').value; 
                        break;

                    case 'C': 
                        datos['Suscripcion'] = document.getElementById('Suscripcion').value;
                        datos['Fecha_ini'] = document.getElementById('Fecha_ini').value;
                        datos['Fecha_fin'] = document.getElementById('Fecha_fin').value;
                        break;

                    case 'I': 
                        datos['Especialidad'] = document.getElementById('Especialidad').value;
                        break;

                    case 'N': 
                        datos['Horario'] = document.getElementById('Horario').value;
                        break;
                }
                break;

            case 'Listar':
                break;

            case 'EditarGet':
                datos['ClienteID'] = document.getElementById('ID').value;
                break;

            case 'EditarPost':
                datos['ClienteID'] = document.getElementById('ID').value;
                datos['Contrasena'] = document.getElementById('Contrasena').value;
                datos['Tipo'] = document.getElementById('Tipo').value;
                switch (datos['Tipo']){
                    case 'A':
                        datos['Cargo'] = document.getElementById('Cargo').value; 
                        datos['Turno'] = document.getElementById('Turno').value; 
                        break;

                    case 'C': 
                        datos['Suscripcion'] = document.getElementById('Suscripcion').value;
                        datos['Fecha_ini'] = document.getElementById('Fecha_ini').value;
                        datos['Fecha_fin'] = document.getElementById('Fecha_fin').value;
                        break;

                    case 'I': 
                        datos['Especialidad'] = document.getElementById('Especialidad').value;
                        break;

                    case 'N': 
                        datos['Horario'] = document.getElementById('Horario').value;
                        break;
                }
                break;

            case 'EliminarGet':
                datos['ClienteID'] = document.getElementById('ID').value;
                break;

            case 'EliminarPost':
                datos['ClienteID'] = document.getElementById('ID').value;
                datos['Tipo'] = document.getElementById('Tipo').value;
                break;
        }
        $.ajax({
            url: '/perfiladmin/perfil',
            type: 'post',
            contentType: 'application/json',
            data: JSON.stringify(datos),
            headers: {
                'X-CSRF-TOKEN': token // Incluir el token CSRF en los encabezados
            }, success: function (response){
                console.log(JSON.parse(response));
                let pinfo = document.getElementById('info');
                let datos = JSON.parse(response);
                
                switch (datos['Peticion']){
                    case 'Listar':
                        listar(datos['Perfiles']); 
                        break;

                    case 'RegistrarGet':
                        if (Array.isArray(datos['Perfiles'])){
                            //obtiene los roles no incluidos del usuario
                            get(datos['Perfiles'], false, 'RegistrarPost', 'REGISTRAR', datos['ClienteID']);
                        }else{
                            pinfo.innerHTML = 'Error/No existen perfiles disponibles';
                        }
                        break;

                    case 'RegistrarPost':
                        //muestra formulario inicial
                        registrar(); 
                        pinfo.innerHTML = datos['info'];
                        break;

                    case 'EditarGet':
                        if (Array.isArray(datos['Perfiles'])){
                            get(datos['Perfiles'], true, 'EditarPost', 'EDITAR', datos['ClienteID']);
                        }else {
                            pinfo.innerHTML = 'Error/No existen perfiles disponibles';
                        }
                        break;

                    case 'EditarPost':
                        editar();
                        pinfo.innerHTML = datos['info'];
                        break;

                    case 'EliminarGet': 
                        if (Array.isArray(datos['Perfiles'])){
                            get(datos['Perfiles'], true, 'EliminarPost', 'ELIMINAR', datos['ClienteID']);
                        }else {
                            pinfo.innerHTML = 'Error/No existen perfiles disponibles';
                        }
                        break;

                    case 'EliminarPost':
                        eliminar();
                        pinfo.innerHTML = datos['info'];
                        break;

                    default: 
                        container.reset();
                        pinfo.innerText = datos['info'];
                        break;
                }
            }, error: function(xhr, status, error){
                console.error('Error:', error);
            }
        });
    }

    function get(usuarios, incluye, peticionbutton, peticion, ClienteID){ 
        //usuarios es un array de perfiles, inex es un bool que incluye o excluye
        const container = document.getElementById('vistascontainer');
        //contendra el cuerpo del html
        let tipocontent = `<option value=' '>N/A</option>`; 
        let tipos = {
            'A': incluye,
            'C': incluye,
            'I': incluye,
            'N': incluye,
        };
        //verifico los tipos de perfiles que ya existen
        usuarios.forEach(usuario => tipos[usuario['Tipo']]= !incluye);

        for (let key in tipos) {
            let rol = '';
            switch (key){
                case 'A':
                    rol = 'Administrativo';
                    break;

                case 'C':
                    rol = 'Cliente';
                    break;

                case 'I':
                    rol = 'Instructor';
                    break;

                case 'N':
                    rol = 'Nutricionista';
                    break;
            }
            //si no existe se adiciona a las opciones para crear
            if (!tipos[key]){ 
                tipocontent += `<option value='${key}'> ${rol} </option>`;
            }
        }
        //si ya existen todos los perfiles 
        container.innerHTML = ` <h1>${peticion} PERFIL</h1>
                                <p id='info'> {{$info}} </p>
                                <form method='post' action='perfiladmin/perfil' id='formulario'>
                                    <label for='ID'> ID:
                                        <input type='text' id='ID' name='ID' placeholder='ID' value='${ClienteID}' required readonly>
                                    </label>
                                    <label for='Tipo'> Tipo:
                                        <select name='Tipo' id='Tipo' onchange='formmostrar("${peticionbutton}", "${peticion}")'>
                                            ${tipocontent}
                                        </select>
                                    </label>
                                    <div id='formcontent'>

                                    </div>
                                </form>`; 
    }

    function formmostrar(peticionbutton, peticion){
        //peticionbutton sera la peticion del boton del formulario
        const select = document.getElementById('Tipo');
        const formcontent = document.getElementById('formcontent');
        console.log(peticionbutton);
        if (peticion!='ELIMINAR'){
            switch (select.value){
                case 'A':
                    formcontent.innerHTML = `
                        <form>
                        <label for='Cargo'> Cargo:
                            <select name='Cargo' id='Cargo'>
                                <option value='Gerente'>Gerente</option>
                                <option value='Supervisor'>Supervisor</option>
                                <option value='Recepcionista'>Recepcionista</option>
                            </select>
                        </label>

                        <label for='Turno'> Turno:
                            <select name='Turno' id='Turno'>
                                    <option value='Mañana'>Mañana</option>
                                    <option value='Tarde'>Tarde</option>
                                    <option value='Noche'>Noche</option>
                            </select>
                        </label>

                        <label for='Contrasena'>Contraseña:
                            <input type='password' name='Contrasena' id='Contrasena' placeholder='Ingrese su contraseña'>
                        </label>

                        <button type='button' onclick='enviar("${peticionbutton}")'>${peticion}</button>
                        </form>
                    `;
                    break;

                case 'C':
                    formcontent.innerHTML = `
                    <form>
                    <label for='Suscripcion'>Suscripcion:
                        <input type='text' name='Suscripcion' id='Suscripcion' placeholder='Suscripcion'>
                    </label>

                    <label for='Fecha_ini'>Inicio de suscripcion:
                        <input type='date' name='Fecha_ini' id='Fecha_ini' placeholder='Fecha de inicio'>
                    </label>
                    <label for='Fecha_fin'>Fin de suscripcion:
                        <input type='date' name='Fecha_fin' id='Fecha_fin' placeholder='Fecha de finalizacion'>
                    </label>

                    <label for='Contrasena'>Contraseña:
                            <input type='password' name='Contrasena' id='Contrasena' placeholder='Ingrese su contraseña'>
                    </label>
                    <button type='button' onclick='enviar("${peticionbutton}")'>${peticion}</button>
                    </form>`;
                    break;

                case 'I': 
                    formcontent.innerHTML = `
                        <form>
                        <label for='Especialidad'> Especialidad:
                            <input type='text' name='Especialidad' id='Especialidad' placeholder='Especialidad'>
                        </label>

                        <label for='Contrasena'>Contraseña:
                            <input type='password' name='Contrasena' id='Contrasena' placeholder='Ingrese su contraseña'>
                        </label>
                        <button type='button' onclick='enviar("${peticionbutton}")'>${peticion}</button>
                        </form>`;
                    break;
                
                case 'N':
                    formcontent.innerHTML = `
                        <form>
                        <label for='Horario'> Horario atencion:
                            <input type='text' name='Horario' id='Horario' placeholder='Horario Atencion'>
                        </label>

                        <label for='Contrasena'>Contraseña:
                            <input type='password' name='Contrasena' id='Contrasena' placeholder='Ingrese su contraseña'>
                        </label>

                        <button type='button' onclick='enviar("${peticionbutton}")'>${peticion}</button>
                        </form>`;
                    break;

                default:
                    formcontent.innerHTML = '';
                    break;
            }
        }else{
            formcontent.innerHTML = `<form>
                                        <button type='button' onclick='enviar("${peticionbutton}")'>${peticion}</button>
                                     </form>`;
        }
    }

    function listar(perfiles){ 
        const container = document.getElementById('tbodycontent');
        cuerpo = '';
        if (Array.isArray(perfiles)){
            for (i=0; i<perfiles.length;i++){
                perfil = perfiles[i];
                cuerpo += ` 
                    <tr>
                        <td>${perfil['ID']}</td>
                        <td>${perfil['Tipo']}</td>
                        <td>${perfil['Estado']}</td>
                        <td>${perfil['UsuarioID']}</td>
                        <td>${perfil['AdminID']}</td>
                    </tr>
                `;
            }
        }
        container.innerHTML = cuerpo;
    }


</script>

</html>