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
        container.innerHTML = `   <h>AÑADIR DISCIPLINA</h1> <br>
                    <form action="/perfiladmin/disciplinas" method="post" id="formulario">

                        <p id="info">{{$info}}</p> 
                        <label for="Nombre">Nombre:</label>
                        <input type="text" id="Nombre" name="Nombre" placeholder="Nombre" required>
                        <label for="Grupo">Grupo:</label>
                        <input type="text" id="Grupo" name="Grupo" placeholder="Grupo" required>
                        <label for="Sala">Sala:</label>
                        <input type="text" id="IDSala" name="Sala" placeholder="Sala" required>
                        <button type="button" onclick="enviar('Anadir')">AÑADIR</button> 

                    </form> `;
    }

    function editar() {
        const container = document.getElementById("vistascontainer");
        
        container.innerHTML = ` <h1>EDITAR DISCIPLINA</h1> <br>
                <form action="/perfiladmin/disciplinas" method="post" id="formulario">
                    
        			<p id="info">{{$info}}</p> 
                    <label for="ID">ID:</label>
                    <input type="text" id="ID" name="ID" placeholder="DisciplinaID" required>
                    <button type="button" onclick="enviar('EditarGet')" id="editarget">BUSCAR</button>
                
                </form>
                    `;
    }

    function eliminar(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = ` <h1>ELIMINAR DISCPLINA</h1>
                                <form action='/perfiladmin/disciplinas' method='post' id=formulario>
                                    <p id='info'> {{$info}} </p>
                                    <label for='ID'>ID:
                                        <input id='ID' name='ID' placeholder='DisciplinaID' required>
                                    </label>

                                    <button type='button' onclick="enviar('Eliminar')">BUSCAR</button>
                                </form>`;
    }

    function ver(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = ` 
                            <div class="table-container">
                                <h2>LISTA DISCIPLINAS</h2>
                                <p id='info'>{{$info}}</p>
                                
                                <table>
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Grupo</th>
                                            <th>Cupo</th>
                                            <th>SalaID</th>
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

        let data = {
            '_token' : token,
            'ID' : '{{$ID}}',
            'Peticion' : peticion,
        }
        switch (peticion){
            case 'Anadir':
                data['Nombre'] = document.getElementById('Nombre').value;
                data['Grupo'] = document.getElementById('Grupo').value;
                data['IDSala'] = document.getElementById('IDSala').value;
                break;
                
            case 'Listar':
                break;

            case 'EditarGet':
                data['ClienteID'] = document.getElementById('ID').value;
                break;

            case 'EditarPost':
                break;

            case 'Eliminar':
                data['ID'] = document.getElementById('ID').value;
                break;
        }
        console.log(data);
        $.ajax({
            url: '/perfiladmin/disciplinas',
            type: 'post',
            contentType: 'application/json',
            data: JSON.stringify(data),
            headers: {
                'X-CSRF-TOKEN': token // Incluir el token CSRF en los encabezados
            }, success: function (response){
                console.log(JSON.parse(response));
                let pinfo = document.getElementById('info');
                let datos = JSON.parse(response);
                
                switch (datos['Peticion']){
                    case 'Listar':
                        listar(datos['Disciplinas']); 
                        break;

                    case 'Anadir':
                        formulario.reset();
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
                console.error('Error:', error,xhr,status);
            }
        });
    }   

    function listar(disciplinas){ 
        const container = document.getElementById('tbodycontent');
        cuerpo = '';
        if (Array.isArray(disciplinas)){
            for (i=0; i<disciplinas.length;i++){
                disciplina = disciplinas[i];
                cuerpo += ` 
                    <tr>
                        <td>${disciplina['ID']}</td>
                        <td>${disciplina['Nombre']}</td>
                        <td>${disciplina['Grupo']}</td>
                        <td>${disciplina['Cupo']}</td>
                        <td>${disciplina['SalaID']}</td>
                    </tr>
                `;
            }
        }
        container.innerHTML = cuerpo;
    }
</script>

</html>