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
            <button onclick="showform(2)">REGISTRAR SUSCRIPCION</button>
            <button onclick="showform(3)">EDITAR SUSCRIPCION</button>
            <button onclick="showform(4)">ELIMINAR SUSCRIPCION</button>
            <button onclick="showform(5)">VER SUSCRIPCIONES</button>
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
            <h1>REGISTRAR SUSCRIPCION</h1>
            <br>
            <form id='formulario'>
            <p id='info'>{{$info}}</p>
                <label for='Membresia'>Membresia:
                    <select id='Membresia'>
                        <option value='Premium'>Premium</option>
                        <option value='Estandar'>Estandar</option>
                        <option value='Basica'>Basica</option>
                    </select>
                </label>

                <label for='Plan'>Plan:
                    <select id='Plan'>
                        <option value='Anual'>Anual</option>
                        <option value='Semestral'>Semestral</option>
                        <option value='Trimestral'>Trimestral</option>
                        <option value='Mensual'>Mensual</option>
                        <option value='Semanal'>Semanal</option>
                        <option value='Diario'>Diario</option>
                    </select>
                </label>

                <label for='Descripcion'>Descripcion:
                    <input type='text' name='Descripcion' id='Descripcion' placeholder='Descripcion' required>
                </label>
                  
                <label for='Precio'>Precio:
                    <input type='number' step='0.01' name='Precio' id='Precio' placeholder='Ejemplo: 321.50' required>
                </label>

                <button type='button' onclick='enviar("Registrar")'>REGISTRAR</button>
            </form>
        `;
    }

    function editar(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>EDITAR SUSCRIPCION</h1>
            <br>
            <form id='formulario'>
            <p id='info'>{{$info}}</p>
                <label for='ID'>ID:
                    <input id='ID' name='ID' placeholder='ID' required>
                </label>
                <button type='button' onclick='enviar("EditarGet")'>BUSCAR</button>
            </form>
        `;
    }

    function eliminar(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>ELIMINAR SUSCRIPCION</h1>
            <br>
            <form id='formulario'>
            <p id='info'>{{$info}}</p>
                <label for='ID'>ID:
                    <input id='ID' name='ID' placeholder='ID' required>
                </label>
                <button type='button' onclick='enviar("Eliminar")'>BUSCAR</button>
            </form>
        `;
    }

    function ver(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>LISTA SUSCRIPCIONES</h1>
            <br>
            <table>
            <p id='info'>{{$info}}</p>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>MEMBRESIA</th>
                        <th>PLAN</th>
                        <th>DESCRIPCION</th>
                        <th>PRECIO</th>
                    </tr>
                </thead>
                <tbody id='tbodycontent'>

                </tbody>
            </table>
        `;
        enviar('Listar');
    }

    function enviar(peticion){
        let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let data = {
            'ID' : '{{$ID}}',
            'Peticion' : peticion,
            '_token' : token,
        };

        switch (peticion){
            case 'Registrar': 
                data['Membresia']= document.getElementById('Membresia').value;
                data['Plan']= document.getElementById('Plan').value;
                data['Descripcion']= document.getElementById('Descripcion').value;
                data['Precio']= document.getElementById('Precio').value;
                break;
            
            case 'EditarGet': 
                data['SusID'] = document.getElementById('ID').value;
                break;

            case 'EditarPost': 
                data['SusID'] = document.getElementById('ID').value;
                data['Membresia']= document.getElementById('Membresia').value;
                data['Plan']= document.getElementById('Plan').value;
                data['Descripcion']= document.getElementById('Descripcion').value;
                data['Precio']= document.getElementById('Precio').value;
                break;

            case 'Eliminar': 
                data['SusID'] = document.getElementById('ID').value;
                break;

            case 'Listar': 
                break;
        }

        $.ajax({
            url: '/perfiladmin/suscripciones',
            type: 'post',
            contentType: 'application/json',
            data: JSON.stringify(data),
            headers: {
                'X-CSRF-TOKEN': token
            },
            success : function(response){
                console.log(JSON.parse(response));
                let datos = JSON.parse(response);

                switch (datos['Peticion']){
                    case 'Registrar':
                        registrar();
                        pinfo = document.getElementById('info');
                        pinfo.innerHTML = datos['info'];
                        break;

                    case 'EditarGet':
                        if (datos['Suscripcion']){
                            get(datos['Suscripcion']);
                        }else{
                            pinfo = document.getElementById('info');
                            pinfo.innerHTML = datos['info'];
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
                        if (Array.isArray(datos['Suscripciones'])){
                            listar(datos['Suscripciones']);
                        }else{
                            pinfo = document.getElementById('info');
                            pinfo.innerHTML= datos['info'];
                        }
                        break;
                }
            },
            error: function(xhr,status,error){
                console.error(error);
            },
        });
    }

    function get(suscripcion){
        let container = document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>EDITAR SUSCRIPCION</h1>
            <br>
            <form id='formulario'>
            <p id='info'>{{$info}}</p>
                <label for='ID'>ID:
                    <input name='ID' id='ID' placeholder='ID' value='${suscripcion["ID"]}' required readonly>
                </label>

                <label for='Membresia'>Memebresia:
                    <select id='Membresia' name='Membresia' value='${suscripcion["Membresia"]}'>
                        <option value='Premium'>Premium</option>
                        <option value='Estandar'>Estandar</option>
                        <option value='Basica'>Basica</option>
                    </select>
                </label>

                <label for='Plan'>Plan:
                    <select name='Plan' id='Plan' value='${suscripcion["Plan"]}'>
                        <option value='Anual'>Anual</option>
                        <option value='Semestral'>Semestral</option>
                        <option value='Trimestral'>Trimestral</option>
                        <option value='Mensual'>Mensual</option>
                        <option value='Semanal'>Semanal</option>
                        <option value='Diario'>Diario</option>
                    </select>
                </label>

                <label for='Descripcion'>Descripcion:
                    <input name='Descripcion' id='Descripcion' placeholder='Descripcion' value='${suscripcion["Descripcion"]}'>
                </label>

                <label for='Precio'>Precio:
                    <input type='number' step='0.01' name='Precio' id='Precio' placeholder='Ejemplo 321.50' value='${suscripcion["Precio"]}'>
                </label>

                <button type='button' onclick="enviar('EditarPost')">EDITAR</button>
            </form>
        `;
    }

    function listar(suscripciones){
        let container =  document.getElementById('tbodycontent');
        let cuerpo = '';
        console.log(suscripciones.length);
        console.log(suscripciones);
        for (let i=0; i<suscripciones.length; i++) {
            let suscripcion = suscripciones[i];
            cuerpo += ` 
                <tr>
                    <td>${suscripcion['ID']}</td>
                    <td>${suscripcion['Membresia']}</td>
                    <td>${suscripcion['Plan']}</td>
                    <td>${suscripcion['Descripcion']}</td>
                    <td>${suscripcion['Precio']}</td>
                    </tr>            
            `;
        }
        container.innerHTML = cuerpo;
    }


</script>

</html>