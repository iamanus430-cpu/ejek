# Proyecto de Gestión de Aseo Personal

## Descripción del Proyecto

Este proyecto es una aplicación web desarrollada en PHP con una base de datos MySQL, diseñada para la gestión de tareas relacionadas con el aseo personal. Permite administrar asignaciones, entregas, estudiantes, grupos, módulos y productos, ofreciendo funcionalidades CRUD (Crear, Leer, Actualizar, Eliminar) para cada entidad. La aplicación incluye un sistema de autenticación de usuarios y la capacidad de exportar datos a formatos Excel y Word.

## Tecnologías Utilizadas

*   **Backend:** PHP
*   **Base de Datos:** MySQL (se incluye el script `aseopersonal.sql` para la creación de la base de datos y tablas)
*   **Frontend:** HTML, CSS, JavaScript (con librerías como jQuery, Bootstrap, Chart.js, DataTables, SweetAlert, etc.)
*   **Servidor Web:** Apache (se asume un entorno LAMP/XAMPP/WAMP)

## Estructura del Proyecto

El proyecto sigue una estructura MVC (Modelo-Vista-Controlador) básica:

*   `controlador/`: Contiene los scripts PHP que manejan la lógica de negocio y la interacción con el modelo.
*   `modelo/`: Incluye `conexion.php` para la conexión a la base de datos y `modelo.php` para las operaciones de la base de datos.
*   `vistas/`: Archivos PHP que representan la interfaz de usuario.
*   `templates/`: Archivos de cabecera y pie de página (`header.php`, `footer.php`) para la estructura general de las vistas.
*   `assets/`: Contiene recursos estáticos como CSS, JavaScript, imágenes y fuentes.
*   `exportar/`: Scripts para exportar datos a Excel y Word.
*   `form/`: Archivos PHP para los formularios de creación y edición.
*   `aseopersonal.sql`: Script SQL para la creación de la base de datos y la inserción de datos iniciales.

## Instalación y Ejecución

Sigue estos pasos para configurar y ejecutar el proyecto en tu entorno local:

### Requisitos Previos

*   Servidor web (Apache recomendado)
*   PHP 7.x o superior
*   MySQL 5.x o superior
*   Composer (opcional, si se gestionan dependencias PHP)

### Pasos de Instalación

1.  **Clonar el Repositorio:**
    ```bash
    git clone <URL_DEL_REPOSITORIO>
    cd ejek
    ```

2.  **Configurar la Base de Datos:**
    *   Crea una base de datos MySQL llamada `aseopersonal`.
    *   Importa el archivo `aseopersonal.sql` en tu base de datos recién creada. Puedes hacerlo usando phpMyAdmin o la línea de comandos:
        ```bash
        mysql -u root -p aseopersonal < aseopersonal.sql
        ```
        (Asegúrate de reemplazar `root` con tu usuario de MySQL y proporcionar la contraseña cuando se solicite).

3.  **Configurar la Conexión a la Base de Datos:**
    *   Abre el archivo `modelo/conexion.php`.
    *   Verifica que los parámetros de conexión (`localhost`, `root`, ``, `aseopersonal`) coincidan con la configuración de tu base de datos. Si tu usuario de MySQL tiene contraseña, deberás actualizar el tercer parámetro.

4.  **Desplegar en el Servidor Web:**
    *   Copia todo el contenido de la carpeta `ejek` al directorio raíz de tu servidor web (por ejemplo, `htdocs` para XAMPP o `www` para WAMP).

### Ejecución

1.  Abre tu navegador web y navega a la URL donde desplegaste el proyecto (por ejemplo, `http://localhost/ejek/vistas/index.php` o `http://localhost/ejek/login.php`).
2.  Deberías ver la página de inicio de sesión. Utiliza las credenciales de prueba o crea nuevas si el script SQL incluye usuarios por defecto.

## Enlaces a la Documentación

*   [Documentación de PHP](https://www.php.net/docs.php)
*   [Documentación de MySQL](https://dev.mysql.com/doc/)
*   [Documentación de Bootstrap](https://getbootstrap.com/docs/)
*   [Documentación de jQuery](https://api.jquery.com/)

## Contribución

Para contribuir a este proyecto, por favor, sigue la [Estrategia de Branching](docs/branching_strategy.md) definida.

## Licencia

Este proyecto está bajo la licencia [MIT](LICENSE).
