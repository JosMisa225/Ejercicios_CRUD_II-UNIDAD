# Catálogo de libros (Biblioteca)

Aplicación Laravel con vistas Blade y MySQL para que el bibliotecario inicie sesión y administre el catálogo de libros.

## Credenciales

- Usuario: `admin`
- Contraseña: `12345678`

## Instalación

Requisitos: PHP 8.3 o superior, Composer 2, MySQL y la extensión `pdo_mysql`.

```bash
cd Biblioteca
composer install
cp .env.example .env
php artisan key:generate
```

## Configuración de MySQL

Cree la base de datos:

```sql
CREATE DATABASE biblioteca_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

En `.env`, coloque su usuario y contraseña de MySQL:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biblioteca_db
DB_USERNAME=root
DB_PASSWORD=
```

Después ejecute `php artisan config:clear`.

## Migraciones y datos iniciales

```bash
php artisan migrate
php artisan db:seed
```

- **Migración `add_username_to_users_table`:** agrega a `users` la columna `username`, única, para iniciar sesión con nombre de usuario en lugar de correo.
- **`UsuarioDemoSeeder`:** crea o actualiza la cuenta `admin` con la contraseña `12345678` guardada con hash.
- **Migración `create_libros_table`:** crea la tabla `libros` con `id`, `codigo` (único, hasta 20 caracteres), `titulo` (hasta 150), `autor` (hasta 100), `anio_publicacion` (entero) y los campos `created_at` y `updated_at`.
- **`LibroFactory`:** genera libros ficticios con un código distinto para cada uno (`LIB-0427`), un título en español, un autor con nombre y dos apellidos y un año de publicación entre 1450 y el año actual.
- **`LibroSeeder`:** inserta diez libros con la factory, solo si la tabla está vacía; al volver a ejecutarlo no agrega más.
- **`DatabaseSeeder`:** ejecuta `UsuarioDemoSeeder` y `LibroSeeder`.

## Ejecución

```bash
php artisan serve
```

Abra http://127.0.0.1:8000/login e ingrese con las credenciales indicadas. Después de iniciar sesión se muestra el catálogo en `/libros`; todas las rutas del catálogo exigen sesión.

## Cómo fluye una petición

- `routes/web.php` recibe la petición y la envía al controlador; el grupo `auth` exige sesión.
- `LibroController` consulta o modifica los datos con el modelo `Libro` (Eloquent).
- Las vistas Blade de `resources/views/libros` generan el HTML que recibe el navegador.
