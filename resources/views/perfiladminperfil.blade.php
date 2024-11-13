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
            <button onclick="showform(2)">REGISTRAR PERFIL</button>
            <button onclick="showform(3)">EDITAR PERFIL</button>
            <button onclick="showform(4)">ELIMINAR PERFIL</button>
            <button onclick="showform(5)">VER PERFIL</button>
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

    function informacion(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = ` <h1>INFORMACION</h1><br>
                                    Nombre: {{$nombre}}<br>
                                    Correo: {{$correo}}<br>
                                    Telefono: {{$telefono}}<br>
                                    Sexo: {{$sexo}}<br>
                                    ID: {{$ID}}<br>`;
    }

    function registrar(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `   <h1>REGISTRAR PERFIL</h1> <br>
                    <form action="/perfiladmin/perfil" method="post" id="formulario">

                        <p id="info">{{$info}}</p> 
                        <label for="ID">ID:</label>
                        <input type="text" id="ID" name="ID" placeholder="ID" required>

                        <button type="button" onclick="enviar('RegistrarGet')">BUSCAR</button> 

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
        container.innerHTMl = ` <h1>ELIMINAR PERFIL</h1>
                                <form method='post' action='perfiladmin/perfil' id=formulario>
                                    <p id='info'> {{$info}} </p>
                                    <label for='ID'>ID:
                                        <input id='ID' name='ID' placeholder='ID USUARIO' required>
                                    </label>

                                    <button type='button' onclick='enviar('EliminarGet')'>BUSCAR</button>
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
        const container = document.getElementById(vistascontainer);
        let pinfo = document.getElementById('info');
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
                let select = document.getElementById('Tipo').value;
                switch (select){
                    case 'A':
                        datos['Cargo'] = document.getElementById('Cargo').value; 
                        datos['Turno'] = document.getElementById('Turno').value; 
                        break;

                    case 'C': 
                        break;

                    case 'I': 
                        datos['Especialidad'] = document.getElementById('Especialidad');
                        break;

                    case 'N': 
                        datos['Horario'] = document.getElementById('Horario');
                        break;
                }
                break;

            case 'Listar':
                break;

            case 'EditarGet':
                break;

            case 'EditarPost':
                break;

            case 'EliminarGet':
                break;

            case 'EliminarPost':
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
                let datos = JSON.parse(response);
                switch (datos['Peticion']){
                    case 'Listar':
                        listar(datos['Perfiles']); 
                        break;

                    case 'RegistrarGet':
                        if (Array.isArray(datos['Perfiles'])){
                            registrarget(datos['Perfiles']);
                        }else{
                            pinfo.innerHTML = 'Error/No existen perfiles disponibles';
                        }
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

    function registrarget(usuarios){
        const container = document.getElementById('vistascontainer');
        //contendra el cuerpo del html
        let tipocontent = `<option value=' '>N/A</option>`; 
        let tipos = {
            'A': false,
            'C': false,
            'I': false,
            'N': false,
        };
        //verifico los tipos de perfiles que ya 
        //existen para evitar crear repetidos
        usuarios.forEach(usuario => tipos[usuario['Tipo']]= true);

        for (let key in tipos) {
            console.log('llave: ' ,key, 'value: ', tipos[key]);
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



        container.innerHTML = ` <h1>REGISTRAR PERFIL</h1>
                                <p id='info'> {{$info}} </p>
                                <form method='post' action='perfiladmin/perfil' id='formulario'>
                                    <label for='ID'> ID:
                                        <input type='text' id='ID' name='ID' placeholder='ID' value='${usuarios[0]['UsuarioID']}'>
                                    </label>
                                    <label for='Tipo'> Tipo:
                                        <select name='Tipo' id='Tipo' onchange='formmostrar()'>
                                            ${tipocontent}
                                        </select>
                                    </label>
                                    <div id='formcontent'>

                                    </div>
                                </form> `; 
    }

    function formmostrar(){
        const select = document.getElementById('Tipo');
        const formcontent = document.getElementById('formcontent');

        switch (select.value){
            case 'A':
                formcontent.innerHTML = `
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

                    <button type='button' onclick="enviar('RegistrarPost')">REGISTRAR</button>
                `;
                break;

            case 'C':
                formcontent.innerHTML = `
                <button type='button' onclick="enviar('RegistrarPost')">REGISTRAR</button>
                `;
                break;

            case 'I': 
                formcontent.innerHTML = `
                    <label for='Especialidad'> Especialidad:
                        <input type='text' name='Especialidad' id='Especialidad' placeholder='Especialidad'>
                    </label>
                    <button type='button' onclick="enviar('RegistrarPost')">REGISTRAR</button>
                `;
                break;
            
            case 'N':
                formcontent.innerHTML = `
                    <label for='Horario'> Horario atencion:
                        <input type='text' name='Horario' id='Horario_atencion' placeholder='Especialidad'>
                    </label>
                    <button type='button' onclick="enviar('RegistrarPost')">REGISTRAR</button>
                `;
                break;

        }

    }

    function listar(perfiles){
        const container = document.getElementById('tbodycontent');
        cuerpo = '';
        if (Array.isArray(perfiles)){
            for (i=0; i<perfiles.length;i++){
                perfil = perfiles[i];
                console.log(perfil['ID']);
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