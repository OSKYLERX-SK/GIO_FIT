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
            <button onclick="showform(2)">REGISTRAR USUARIO</button>
            <button onclick="showform(3)">EDITAR USUARIO</button>
            <button onclick="showform(4)">ELIMINAR USUARIO</button>
            <button onclick="showform(5)">VER USUARIOS</button>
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
        const container = document.getElementById("vistascontainer");
        container.innerHTML = ` <h1>INFORMACION</h1><br>
                <h2>Nombre: {{$nombre}}</h2><br> 
                <h2>Correo: {{$correo}}</h2><br> 
                <h2>Telefono: {{$telefono}}</h2><br>
                <h2>Sexo: {{$sexo}}</h2><br>
                <h2>ID: {{$ID}}</h2> `;
    }

    function registrar() {
        const container = document.getElementById("vistascontainer");
        container.innerHTML = `  <h1>REGISTRAR USUARIO</h1> <br>
                    <p>{{$info}}</p> 
                    <form action="/perfiladmin/usuario" method="post">
                    
                    <label for="ID">ID:</label>
                    <input type="text" id="ID" name="ID" placeholder="ID" required>

                    <label for="Nombre">Nombre:</label>
                    <input type="text" id="Nombre" name="Nombre" placeholder="Nombre" required>
                    
                    <label for="Correo">Correo Electrónico:</label>
                    <input type="email" id="Correo" name="Correo" placeholder="ejemplo@dominio" required>
                    
                    <label for="Telefono">Telefono:</label>
                    <input type="tel" id="Telefono" name="Telefono" placeholder="Ejm. 71234567" required>
                    
                    <label for="Contrasena">Contraseña:</label>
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

                    <input type="hidden" id="AdminID" name="AdminID" value="{{$ID}}" > <!-- modificaaaaar -->
                    <input type="hidden" name="Peticion" id="Peticion" value="Registrar">
                    <button type="button" onclick="enviar(Registrar)">REGISTRAR</button> 
                    </form>`;
    }

    function editar() {
        const container = document.getElementById("vistascontainer");
        
        container.innerHTML = ` <h1>EDITAR USUARIO</h1> <br>
        				<p>{{$info}}</p> 
                <form action="/perfiladmin/usuario" method="post">
                    
                    <label for="ID">ID:</label>
                    <input type="text" id="ID" name="ID" placeholder="ID" required>
                    
                    <label for="Correo">Correo Electrónico:</label>
                    <input type="email" id="Correo" name="Correo" placeholder="ejemplo@dominio" required>
                    
                    <label for="Telefono">Telefono:</label>
                    <input type="tel" id="Telefono" name="Telefono" placeholder="Ejm. 71234567" required>
                    
                    <label for="Nombre">Nombre:</label>
                    <input type="text" id="Nombre" name="Nombre" placeholder="Nombre" required>
                    
                    <label for="Fecha_nacimiento">Fecha de Nacimiento:</label>
                    <input type="date" id="Fecha_nacimiento" name="Fecha_nacimiento" required>
                    
                    <label>Sexo:</label>
                    <div class="radio">
                        <label>
                            <input type="radio" name="Sexo" value="M">Masculino
                        </label>
                        <label>
                            <input type="radio" name="Sexo" value="F">Femenino
                        </label>
                    </div>

                    <input type="hidden" name="AdminID" id="AdminID" value="{{$ID}}">
                    <input type="hidden" name="Peticion" id="Peticion" value="Editar">
                    
                    <button type="button" onclick="enviar('Editar')" >EDITAR</button>
                </form> `; //U de Update
    }

    function eliminar(){
        const container = document.getElementById("vistascontainer");
        container.innerHTML = ` <h1>ELIMINAR USUARIO</h1>
                                <p> {{$info}} </p>
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="text" id="ID" name="ID" placeholder="ID">
                                <button type="button" onclick="enviar('Eliminar')" >ELIMINAR</button>
                                 `; //D de Delete
    }

    function ver(){
        const container = document.getElementById("vistascontainer");
        enviar('Listar');
    }
    
    function enviar(peticion){
			let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
			let data = {
				'_token': token,
				'ID': {{$ID}},
				'Peticion': peticion,
			};
			switch (peticion){
				case 'Registrar':
					data['ClienteID']= document.getElementById('ID').value;
          data['Nombre']= document.getElementById('Nombre').value;
					data['Telefono']= document.getElementById('Telefono').value;
					data['Correo']= document.getElementById('Correo').value;
					data['Fecha_nacimiento']= document.getElementById('Fecha_nacimiento').value;
					
					break;
					
				case 'Editar':
					break;
					
				case 'Eliminar':
					break;
					
				case 'Listar':
					break
			}
      $.ajax({
      	url: '/perfiladmin/usuario',
      	type: 'post',
      	contentType: 'application/json',
      	data: JSON.stringify(data),
				headers: {
           'X-CSRF-TOKEN': token // Incluir el token CSRF en los encabezados
        },
        success: function(response) {
                console.log('Éxito:', response);
        },
        error: function(xhr, status, error) {
                console.error('Error:', error);
        }
      });
    }

</script>


</html>
