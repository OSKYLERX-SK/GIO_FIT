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
            </div>
            <div class="search-bar">
                <input type="text" placeholder="Search...">
            </div>
            <nav class="menu">
                <a href="#" class="menu-item"><img src="{{asset('images/datos.png')}}" alt=""> Mis datos</a>
                <div class="menu-item gestionar-usuario">
                    <a href="#"><img src="{{asset('images/gestionarusuario.png')}}" alt=""> Gestionar Usuario</a>
                    <div class="dropdown-content">
                        <form action="/perfiladmin" method="POST">
                            <a href="#"><button type="submit" name="AdminID">Registrar Usuario</button></a>
                            <a href="#">Editar Usuario</a>
                            <a href="#">Eliminar Usuario</a>
                        </form>
                    </div>
                </div>
                <a href="#" class="menu-item"><img src="{{asset('images/informes.png')}}" alt=""> Mis informes</a>
            </nav>

            <button class="logout-btn" onclick="window.location.href='logout'">Cerrar sesión</button>
        </div>


        <!-- Contenido principal -->
        <div class="main-content">
            <h2>Editar Perfil</h2>
            <div class="profile-form">
                <img src="{{asset('images/avatar.png')}}" alt="Avatar" class="avatar">
                <form>
                    <input type="text" value="Nombre_usuario" placeholder="Nombre de usuario">
                    <input type="text" value="CI" placeholder="CI">
                    <input type="email" value="Email" placeholder="Email">
                    <input type="tel" value="Teléfono" placeholder="Teléfono">
                    <input type="date" value="Fecha de nacimiento" placeholder="Fecha de nacimiento">
                </form>
            </div>
        </div>
    </div>
</body>
</html>