Evaluacion 1 - Fase III

Resumen
-------
- Universidad: Universidad Politecnica Territorial del Estado Aragua "Federico Brito Figueroa"
- Carrera: PNF Informática, Trayecto 2, Sección 1
- Integrantes: Yuraimi Torres
- Enunciado: 4 - Recursos Humanos (Entidad Empleado)

Instalacion rapida
------------------
1) Clonar el repo y entrar a la carpeta.
2) Copiar `.env.example` a `.env` y dejar `DB_CONNECTION=sqlite`.
3) Generar APP Key: `php artisan key:generate`.
4) Crear el archivo de base de datos SQLite (si no existe): `php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"`
5) Levantar y poblar la base: `php artisan migrate:fresh --seed`.
6) Servir la app: `php artisan serve` y abrir http://localhost:8000.

Que incluye
-----------
- Migracion `empleados`: `cedula` (string), `sueldo` (decimal 10,2), `activo` (bool), `fecha_ingreso` (date).
- Modelo `Empleado` con `$fillable` y `casts`.
- Seeder con 3 registros iniciales (registrado en `DatabaseSeeder`).
- Controlador `EmpleadoController@index` y ruta resource `empleados` (solo index) con redireccion desde `/`.
- Vista `empleados.index` con `@forelse` y mensaje de vacio.
