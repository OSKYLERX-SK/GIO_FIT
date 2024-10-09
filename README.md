# Proyecto Laravel Gimnasio
Sistema de información para gestionar las membresías, disciplinas y entrenamientos del gimnasio.

Este proyecto actualmente se encuentra aún en desarrollo.

## Inicializar proyecto
Primeramente debemos tener **php** instalado, version >8.2.
Ejecuta lo siguiente si estás en linux:

`$ apt-get install php`

`$ apt-get install php-mysql`

Tambien necesitaremos instalado y configurados:
- composer
- npm
- MySql
- Apache

### Clonando repositorio
Luego de clonar el respectivo proyecto necesitaremos una nueva key, en la terminal ejecuta lo siguiente:

`$ php artisan generate:key `

También necesitamos conectarnos a una base de datos, asegurarnos que ya levantamos la base de datos y tenemos apache corriendo, previamente ya hecho eso creamos un archivo **.env** en nuestro directorio del proyecto, en este caso sería en *SI-Gimnasio/.env*  una vez hecho eso copiamos esto:

**SI-Gimnasio**
```
APP_NAME=Laravel
APP_ENV=local
APP_KEY=base64:L17ZDhvFYew84zQk7dwU63+5q0DsSRu7759njzJ3QNQ=
APP_DEBUG=true
APP_TIMEZONE=UTC
APP_URL=http://localhost

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US

APP_MAINTENANCE_DRIVER=file
# APP_MAINTENANCE_STORE=database

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# #DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database

CACHE_STORE=database
CACHE_PREFIX=

MEMCACHED_HOST=127.0.0.1

REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=log
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

VITE_APP_NAME="${APP_NAME}"
```

Las variables que necesitaremos para configurar la bas de datos y a las que necesitamos quitarle el HASH (#) son estas:
```
 50 DB_CONNECTION=mysql                                                       51 # DB_HOST=127.0.0.1
 52 # DB_PORT=3306
 53 # DB_DATABASE=laravel
 54 # DB_USERNAME=root                                                        55 # #DB_PASSWORD=
```
 Por ultimo ejecutamos: 

 `$ composer update`

 `$ composer install`

 Si así no correo aún o no muestra algo el servidor ejecutar en tu terminal:

`$ php artisan config:clear && php artisan cache:clear`

 `$ php artisan migrate`

 Para iniciar o correr el proyecto ejecutamos:

 > php artisan serve
