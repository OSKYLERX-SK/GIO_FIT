<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil Usuario</title>
    <link rel="stylesheet" href="{{asset('css/styleperfiladmin.css')}}">
</head>
<body>
    <div class="container">

        <div class="sidebar">
            <div class="profile-section">
                <img src="{{asset('images/profile.png')}}" alt="Foto de perfil" class="profile-pic">
                <h2>{{$nombre}}</h2>
                <h4>{{$telefono}}</h4>
                <h4>{{$correo}}</h4>
                <h4>{{$sexo}}</h4>
            </div>
            <div class="search-bar">
                <input type="text" placeholder="Search...">
            </div>
            <nav class="menu">
                <a href="#" class="menu-item"><img src="{{asset('images/datos.png')}}" alt=""> Mis datos</a>
                <div class="menu-item gestionar-usuario">
                    <a href=""><img src="{{asset('images/gestionarusuario.png')}}" alt=""> Gestionar Usuario</a>
                    <div class="dropdown-content">
                        <form action="/perfiladmin" method="post">  
                            <button type="submit" name="direccion[]" value="register" >Registrar Usuario</button>
                            <button type="submit" name="direccion[]" value="editar" >Editar Usuario</button>
                            <button type="submit" name="direccion[]" value="eliminar" >Delete Usuario</button>
                        <!--    <input  type="hidden" name="ID" value="{{$ID}}"> -->
                        </form>
                    </div>
                </div>
                <a href="" class="menu-item"><img src="{{asset('images/informes.png')}}" alt=""> Mis informes</a>
            </nav>

            <button class="logout-btn" onclick="window.location.href='logout'">Cerrar sesión</button>
        </div>


        <!-- Contenido principal -->
        <div class="main-content">
            <div class="profile-form">
                <img src="{{asset('images/avatar.png')}}" alt="Avatar" class="avatar">
                <form action="perfiladmin" method="post">
                    <h2>Actualizar Datos Usuarios</h2>
                    <input type="text" value="Nombre_usuario" name="Nombre" placeholder="Nombre de usuario">
                    <input type="text" value="CI" name="ID" placeholder="CI">
                    <input type="email" value="Email" name="Correo" placeholder="Email">
                    <input type="tel" value="Teléfono" name="Telefono" placeholder="Teléfono">
                    <input type="date" value="Fecha de nacimiento" name="Fecha_nacimiento" placeholder="Fecha de nacimiento">
                    <button type="submit" class="logout-btn"> Actualizar </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>