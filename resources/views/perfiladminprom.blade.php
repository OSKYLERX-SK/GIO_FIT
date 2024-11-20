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
            <button onclick="showform(2)">REGISTRAR PROMOCION</button>
            <button onclick="showform(3)">EDITAR PROMOCION</button>
            <button onclick="showform(4)">ELIMINAR PROMOCION</button>
            <button onclick="showform(5)">VER PROMOCIONES</button>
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
        container.innerHTML = `
            <h1>INFORMACION</h1>
            <br>
                Nombre: {{$nombre}}<br>
                Correo: {{$correo}}<br>
                Telefono: {{$telefono}}<br>
                Sexo: {{$sexo}}<br>
                ID: {{$ID}}<br>
        `;
    }

    function registrar(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>REGISTRAR PROMOCION</h1>
            <br>
                <form id='formulario'>
                    <p id='info'>{{$info}}</p>
                    <label for='Nombre'>Nombre:
                        <input type='text' name='Nombre' id='Nombre' placeholder='Nombre Promocion' required>
                    </label>

                    <label for='Tipo'>Tipo descuento:
                        <select id='Tipo' name='Tipo'>
                            <option value='Unitario'>Unitario</option>
                            <option value='Porcentual'>Porcentual</option>
                        </select>
                    </label>

                    <label for='Valor'>Valor:
                        <input type='number' name='Valor' id='Valor' placeholder='Valor' required>
                    </label>

                    <label for='Estado'>Estado:
                        <select id='Estado' name='Estado'>
                            <option value='A'>Activo</option>
                            <option value='I'>Inactivo</option>
                        </select>
                    </label>

                    <label for='Fecha_ini'>Fecha inicio:
                        <input type='date' name='Fecha_ini' id='Fecha_ini' placeholder='Fecha de inicio' required>
                    </label>

                    <label for='Fecha_fin'>Fecha fin:
                        <input type='date' name='Fecha_fin' id='Fecha_fin' placeholder='Fecha de finalizacion' required>
                    </label>

                    <label for='Descripcion'>Descripcion:
                        <input type='text' name='Descripcion' id='Descripcion' placeholder='Descripcion'>
                    </label>

                    <button type='button' onclick='enviar("Registrar")'>REGISTRAR</button>
                </form>
            `;
    }

    function editar(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>EDITAR PROMOCION</h1>
            <br>
                <form id='formulario'>
                    <p id='info'>{{$info}}</p>
                    <label for='ID'>ID:
                        <input type='number' name='ID' id='ID' placeholder='ID' required>
                    </label>

                    <button type='button' onclick='enviar("EditarGet")'>EDITAR</button>
                </form>
            `;
    }

    function eliminar(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>ELIMINAR PROMOCION</h1>
            <br>
                <form id='formulario'>
                    <p id='info'>{{$info}}</p>
                    <label for='ID'>ID:
                        <input type='number' name='ID' id='ID' placeholder='ID' required>
                    </label>

                    <button type='button' onclick='enviar("Eliminar")'>ELIMINAR</button>
                </form>
            `;
    }

    function ver(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `<div class="table-container">
                            <h2>LISTA PROMOCIONES</h2>
                            <table>
                                <p id="info">{{$info}}</p>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Tipo</th>
                                        <th>Valor</th>
                                        <th>Estado</th>
                                        <th>Fecha Inicio</th>
                                        <th>Fecha Fin</th>
                                        <th>Descripcion</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodycontent">

                                </tbody>
                            </table>
                          </div>`;
        enviar('Listar');
    }

    function enviar(peticion){
        let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
		
        let data = {
			'_token': token,
			'ID': '{{$ID}}',
			'Peticion': peticion,
		};

        switch (peticion){
            case 'Registrar':
                data['Nombre'] = document.getElementById('Nombre').value;
                data['Tipo'] = document.getElementById('Tipo').value;
                data['Valor'] = document.getElementById('Valor').value;
                data['Estado'] = document.getElementById('Estado').value;
                data['Fecha_ini'] = document.getElementById('Fecha_ini').value;
                data['Fecha_fin'] = document.getElementById('Fecha_fin').value;
                data['Descripcion'] = document.getElementById('Descripcion').value;
                break;

            case 'EditarGet': 
                data['PromoID'] = document.getElementById('ID').value;
                break;

            case 'EditarPost':
                data['PromoID'] = document.getElementById('ID').value;
                data['Nombre'] = document.getElementById('Nombre').value;
                data['Tipo'] = document.getElementById('Tipo').value;
                data['Valor'] = document.getElementById('Valor').value;
                data['Estado'] = document.getElementById('Estado').value;
                data['Fecha_ini'] = document.getElementById('Fecha_ini').value;
                data['Fecha_fin'] = document.getElementById('Fecha_fin').value;
                data['Descripcion'] = document.getElementById('Descripcion').value;
                break; 

            case 'Eliminar': 
                data['PromoID'] = document.getElementById('ID').value;
                break; 

            case 'Listar': 
                break;
        }
        //antes de esto va la la preparacion de los datos (variable data)
        //que se enviara al servidor.

        //con ajax se envia la informacion al servidor y se espera por una 
        //respuesta (success(response) o error(xhr,status, error))
        $.ajax({
            url: '/perfiladmin/promociones',
            type: 'post',
            contentType: 'application/json',
            data: JSON.stringify(data),
            headers: {
            'X-CSRF-TOKEN': token // Incluir el token CSRF en los encabezados
            },
            success: function (response) {
                //Si todo ok, esta funcion se ejecuta y aqui se obtiene la respuesta del servidor
                datos = JSON.parse(response);
                console.log('Exito', datos);

                switch (datos['Peticion']){
                    case 'Registrar':
                        pinfo = document.getElementById('info');
                        pinfo.innerHTML = datos['info'];
                        break;

                    case 'EditarGet': 
                        if (datos['Promocion']){
                            get(datos['Promocion']);
                        }else{
                            pinfo = document.getElementById('info');
                            let pinfo = datos['info'];
                        }
                        break;

                    case 'EditarPost':
                        editar();
                        pinfo = document.getElementById('info');
                        pinfo.innerHTML = datos['info'];
                        break;

                    case 'Eliminar':
                        eliminar();
                        pinfo = document.getElementById('info');
                        pinfo.innerHTML = datos['info'];
                        break;

                    case 'Listar': 
                        if (Array.isArray(datos['Promociones'])){
                            listar(datos['Promociones']);
                        }else{
                            pinfo = document.getElementById('info');
                            pinfo.innerHTML = datos['info'];
                        }
                        break;
                }
            },
            error: function (jqXHR, textStatus, error){
                //Si algo falla, esta funcion se ejecuta y se obtiene el error 
                console.error('Error:', error);
            },
        });

    }

    function get(promocion){
        let container = document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>EDITAR PROMOCION</h1>
            <br>
            <form id='formulario'>
                    <p id='info'>{{$info}}</p>
                    <labe for='ID'>ID:
                        <input type='text' name='ID' id='ID' value="${promocion['ID']}" required readonly>
                    </label>

                    <label for='Nombre'>Nombre:
                        <input type='text' name='Nombre' id='Nombre' placeholder='Nombre Promocion' value="${promocion['Nombre']}" required>
                    </label>

                    <label for='Tipo'>Tipo descuento:
                        <select id='Tipo' name='Tipo' value="${promocion['Tipo']}">
                            <option value='Unitario'>Unitario</option>
                            <option value='Porcentual'>Porcentual</option>
                        </select>
                    </label>

                    <label for='Valor'>Valor:
                        <input type='number' name='Valor' id='Valor' placeholder='Valor' value="${promocion['Valor']}" required>
                    </label>

                    <label for='Estado'>Estado:
                        <select id='Estado' name='Estado' value="${promocion['Estado']}">
                            <option value='A'>Activo</option>
                            <option value='I'>Inactivo</option>
                        </select>
                    </label>

                    <label for='Fecha_ini'>Fecha inicio:
                        <input type='date' name='Fecha_ini' id='Fecha_ini' placeholder='Fecha de inicio' value="${promocion['Fecha_ini']}" required>
                    </label>

                    <label for='Fecha_fin'>Fecha fin:
                        <input type='date' name='Fecha_fin' id='Fecha_fin' placeholder='Fecha de finalizacion' value="${promocion['Fecha_fin']}" required>
                    </label>

                    <label for='Descripcion'>Descripcion:
                        <input type='text' name='Descripcion' id='Descripcion' placeholder='Descripcion' value="${promocion['Descripcion']}">
                    </label>

                    <button type='button' onclick='enviar("EditarPost")'>EDITAR</button>
            </form>
        `;
    }

    function listar(promociones){
        let container = document.getElementById('tbodycontent');
        let cuerpo = '';
        for (let i=0; i<promociones.length; i++){
            let promocion = promociones[i];
            cuerpo+=`
                <tr>
                    <td>${promocion['ID']}</td>
                    <td>${promocion['Nombre']}</td>
                    <td>${promocion['Tipo']}</td>
                    <td>${promocion['Valor']}</td>
                    <td>${promocion['Estado']}</td>
                    <td>${promocion['Fecha_ini']}</td>
                    <td>${promocion['Fecha_fin']}</td>
                    <td>${promocion['Descripcion']}</td>
                </tr>
            `;
        }
        container.innerHTML = cuerpo;
    }

</script>

</html>