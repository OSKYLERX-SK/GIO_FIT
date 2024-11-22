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
            <button onclick="showform(2)">GENERAR PAGO</button>
            <button onclick="showform(3)">EDITAR PAGO</button>
            <button onclick="showform(4)">ELIMINAR PAGO</button>
            <button onclick="showform(5)">LISTAR PAGO/COMPROBANTE</button>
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
                generar();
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
        const container = document.getElementById("vistascontainer");
        container.innerHTML = ` <h1>INFORMACION</h1><br>
        Nombre: {{$nombre}}<br>
        Correo: {{$correo}}<br> 
        Telefono: {{$telefono}}<br>
        Sexo: {{$sexo}}<br>
        ID: {{$ID}}<br>`;
    }

    function generar() {
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>GENERAR PAGO</h1>
            <br>
            <form id='formulario'>
                <p id='info'>{{$info}}</p>

                <label for='ID'>CI Cliente:
                    <input type='number' name='ID' id='ID' placeholder='CI' required>
                </label>


                <input type='hidden' id='Estado' required> 

                <label for='Metodo'>Metodo de pago:
                    <select id='Metodo' name='Metodo' onchange='cambiar()'>
                        <option value='E'>NA</option>
                        <option value='T'>Tarjeta</option>
                        <option value='E'>Efectivo</option>
                    </select>
                </label>

                <div id='separador'>
                    <div id='vistasus'>AQUI VAN LAS SUSCRIPCIONES</div>
                    <div id='vistapromo'>AQUI VAN LAS PROMOCIONES</div>
                </div>

                <div id='vistabutton'>AQUI BOTON</div>
            </form> 
        `;
        enviar('GenerarGet');
    }

    function editar() {
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>EDITAR PAGO</h1>
            <br>
            <form id='formulario'>
                <p id='info'>{{$info}}</p>

                <label for='ID'>ID:
                    <input name='ID' id='ID' placeholder='ID Pago' required>
                </label>

                <button type='button' onclick='enviar("EditarGet")'>BUSCAR</button>
            </form> 
        `;
    }

    function eliminar() {
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>ELIMINAR PAGO</h1>
            <br>
            <form id='formulario'>
                <p id='info'>{{$info}}</p>

                <label for='ID'>ID:
                    <input name='ID' id='ID' placeholder='ID Pago' required>
                </label>

                <button type='button' onclick='enviar("Eliminar")'>ELIMINAR</button>
            </form> 
        `;
    }

    function ver(){
        const container=document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>LISTAR</h1>
            <br>
            <form>
                <p id='info'>{{$info}}</p>
                <label for='PagoComp'>Pago/Comprobante: 
                    <select name='PagoComp' id='PagoComp'>
                        <option value='Pago'>Pago</option>
                        <option value='Comprobante'>Comprobante</option>
                    </select>
                </label>

                <button type='button' onclick='enviar("Listar")'>LISTAR</button>
            </form>
        `;        
    }

    function enviar(peticion) {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        let data = {
            Peticion: peticion,
            ID: '{{$ID}}',
            _token: token,
        };

        switch (peticion){
            case 'GenerarGet': 
                //no se necesita enviar nada adicional
                break;

            case 'GenerarPost': 
                let sus = document.getElementById('Suscripcion');
                let promo = document.getElementById('Promocion');
                checkedpromo = promo.querySelector('input[type="radio"]:checked');
                checkedsus = sus.querySelector('input[type="radio"]:checked');
                data['SuscripcionID'] = checkedsus? checkedsus.value : null;
                data['PromocionID'] = checkedpromo? checkedpromo.value : null;
                if (data['SuscripcionID']==null){
                    pinfo = document.getElementById('info');
                    pinfo.innerHTML = 'Error-Seleccione una suscripcion';
                }
                data['ClienteID'] = document.getElementById('ID').value;
                data['Estado'] = document.getElementById('Estado').value;
                data['Metodo_de_pago'] = document.getElementById('Metodo').value;
                break;

            case 'Eliminar': 
                data['PagoID'] = document.getElementById('ID').value;
                console.log('algo');
                break;

            case 'EditarGet': 
                data['PagoID'] = document.getElementById('ID').value;
                break;

            case 'EditarPost': 
                data['PagoID'] = document.getElementById('ID').value;
                data['Metodo_de_pago'] = document.getElementById('Metodo').value;
                data['Fecha'] = document.getElementById('Fecha').value;
                data['Monto_total'] = document.getElementById('Monto').value;
                data['ClienteID'] = document.getElementById('ClienteID').value;
                data['AdministradorID'] = document.getElementById('AdministradorID').value;
                data['SuscripcionID'] = document.getElementById('SuscripcionID').value;
                data['PromocionID'] = document.getElementById('PromocionID').value;
                data['Estado_pago'] = document.getElementById('Estado').value;
                break;

            case 'Listar': 
                data['PagoComp'] = document.getElementById('PagoComp').value;
                break;
        }

        $.ajax({
            url: '/perfiladmin/pago', // Cambia esto por la URL a la que deseas enviar los datos
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data), // Convierte el objeto a JSON
            headers: {
                'X-CSRF-TOKEN': token // Incluir el token CSRF en los encabezados
            },
            success: function(response) {
                console.log(JSON.parse(response));
                datos = JSON.parse(response);

                switch (datos['Peticion']){
                    case 'GenerarGet': 
                        get(datos['Suscripciones'], datos['Promociones']);
                        break;

                    case 'GenerarPost': 
                        generar();
                        pinfo = document.getElementById('info');
                        pinfo.innerHTML = datos['info'];
                        break;

                    case 'EditarGet': 
                        if (datos['Pago']){
                            editarget(datos['Pago']);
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
                        if (Array.isArray(datos['Objetos'])){
                            listar(datos['Objetos'], datos['PagoComp']);
                        }else{
                            pinfo = document.getElementById('info');
                            pinfo.innerHTML = datos['info'];
                        }
                        break;
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }

    function listar(objetos, pagocomp){
        const container = document.getElementById('vistascontainer');
        cuerpo = '';
        switch (pagocomp){
            case 'Pago': 
                contenido = '';
                for (let i=0; i<objetos.length; i++){
                    let objeto = objetos[i];
                    contenido+=` <tr>
                                    <td>${objeto['ID']}</td>
                                    <td>${objeto['Metodo_de_pago']}</td>
                                    <td>${objeto['Fecha']}</td>
                                    <td>${objeto['Monto_total']}</td>
                                    <td>${objeto['ClienteID']}</td>
                                    <td>${objeto['AdministradorID']}</td>
                                    <td>${objeto['SuscripcionID']}</td>
                                    <td>${objeto['PromocionesID']}</td>
                                    <td>${objeto['Estado_pago']}</td>
                                </tr>                
                    `;
                }
                cuerpo = `
                    <h1>LISTAR PAGOS</h1>
                    <table> 
                        <thead>
                        <tr> 
                            <th>ID</th>
                            <th>Metodo Pago</th>
                            <th>Fecha</th>
                            <th>Monto total</th>
                            <th>AdminID</th>
                            <th>SuscripcionID</th>
                            <th>PromocionID</th>
                            <th>Estado Pago</th>
                        </tr>
                        </thead>
                        <tbody id='tbodycontent'>
                            ${contenido}
                        </tbody>

                    </table>
                `;
                break 

            case 'Comprobante': 
                contenido = '';
                for (let i=0; i<objetos.length; i++) {
                    let objeto = objetos[i];
                    contenido+=` <tr>
                                    <td>${objeto['ID']}</td>
                                    <td>${objeto['Monto']}</td>
                                    <td>${objeto['Fecha_ini_mem']}</td>
                                    <td>${objeto['Fecha_fin_mem']}</td>
                                    <td>${objeto['PagoID']}</td>
                                    <td>${objeto['ClienteID']}</td>
                                </tr>                
                    `;
                }
                cuerpo = `
                    <h1>LISTAR PAGOS</h1>
                    <table> 
                        <thead>
                        <tr> 
                            <th>ID</th>
                            <th>Monto</th>
                            <th>FechaInicio</th>
                            <th>FechaFin</th>
                            <th>PagoID</th>
                            <th>ClienteID</th>
                        </tr>
                        </thead>
                        <tbody id='tbodycontent'>
                            ${contenido}
                        </tbody>

                    </table>
                `;

                break;
        }
        container.innerHTML = cuerpo;
    }

    function get(suscripciones, promociones){
        const suscontainer = document.getElementById('vistasus');
        const promocontainer = document.getElementById('vistapromo');
        const buttoncontainer = document.getElementById('vistabutton');
        let required = '';
        cuerposus ='<h4>SUSCRIPCIONES</h4>';
        cuerpopromo = '<h4>PROMOCIONES</h4>';
        for (let i=0; i<suscripciones.length; i++){
            let suscripcion = suscripciones[i]; 
            if (i==suscripciones.length){
                required = 'required';
            }
            cuerposus += `
                    <div class='card'>
                        <p>ID: ${suscripcion['ID']}</p>
                        <p>Membresia: ${suscripcion['Membresia']}</p>
                        <p>Plan: ${suscripcion['Plan']}</p>
                        <p>Descripcion: ${suscripcion['Descripcion']}</p>
                        <p>Precio: ${suscripcion['Precio']}</p>

                        <label for='Suscripcion'>Seleccionar:
                            <input type='radio' name='Suscripcion' value='${suscripcion['ID']}' ${required}>
                        </label>
                    </div>
            `;
        }
        for (let i=0; i<promociones.length; i++) {
            let promocion = promociones[i];
            if (promocion['Estado']=='A'){
                cuerpopromo += `
                        <div class='card'>
                            <p>ID: ${promocion['ID']}</p>
                            <p>Nombre: ${promocion['Nombre']}</p>
                            <p>Tipo: ${promocion['Tipo']}</p>
                            <p>Valor: ${promocion['Valor']}</p>
                            <p>Descripcion: ${promocion['Descripcion']}</p>

                            <label for='Promocion'>Seleccionar:
                                <input type='radio' name='Promocion' value='${promocion['ID']}'>
                            </label>
                        </div>
                `;
            }
        }
        suscontainer.innerHTML = `<div id='Suscripcion'>${cuerposus}</div>`;
        promocontainer.innerHTML = `<div id='Promocion'>${cuerpopromo}</div>`;
        buttoncontainer.innerHTML = `                           
                    <button type="button" onclick='enviar("GenerarPost")'>GENERAR</button>
        `;
    }

    function cambiar(){
        //actualiza el estado
        let estado = '';
        if (document.getElementById('Metodo').value=='T'){
            estado = 'Pendiente';
        }else{
            estado = 'Realizado';
        }
        let Estado = document.getElementById('Estado');
        Estado.value = estado;
    }

    function editarget(pago){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>EDITAR PAGO</h1>
            <form id='formulario'>
                <label for='ID'>ID: 
                    <input type='number' name='ID' id='ID' placeholder='ID' value='${pago["ID"]}' required readonly>
                </label>

                <label for='Metodo'>Metodo de pago: 
                    <select id='Metodo' value="${pago['Metodo_de_pago']}">
                        <option value='T'>Tarjeta</option>
                        <option value='E'>Efectivo</option>
                    </select>
                </label>

                <label for='Fecha'>Fecha:  
                    <input type='date' name='Fecha' id='Fecha' placeholder='Fecha' value="${pago['Fecha']}" required>
                </label>

                <label for='Monto'>Monto total: 
                    <input type='number' step='0.01' name='Monto' id='Monto' placeholder='Monto' value='${pago["Monto_total"]}' required>
                </label>

                <label for='ClienteID'>ID Cliente: 
                    <input type='number' name='ClienteID' id='ClienteID' placeholder='Cliente ID' value='${pago["ClienteID"]}' required>
                </label>

                <label for='AdministradorID'>ID Administrador: 
                    <input type='number' name='AdministradorID' id='AdministradorID' placeholder='AdministradorID' value='${pago["AdministradorID"]}' required>      
                </label>

                <label for='PromocionID'>ID Promocion:  
                    <input type='number' name='PromocionID' id='PromocionID' placeholder='PromocionID' value='${pago["PromocionID"]}'>
                </label>

                <label for='SuscripcionID'>ID Suscripcion: 
                    <input type='number' name='SuscripcionID' id='SuscripcionID' placeholder='SuscripcionID' value='${pago["SuscripcionID"]}' required>
                                    
                </label>

                <label for='Estado'>Estado:
                    <select id='Estado' value="${pago['Estado_pago']}">
                        <option value='Realizado'>Realizado</option>
                        <option value='Pendiente'>Pendiente</option>
                        <option value='Fallido'>Fallido</option>
                    </select>
                </label>

                <button type='button' onclick='enviar("EditarPost")'>EDITAR</button>
            </form>
        `;
    }
</script>


</html>
