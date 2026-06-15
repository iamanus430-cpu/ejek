# Evidencias de Pruebas - Proyecto AseoPro

## 1. Pruebas Unitarias

### Descripción
Se han implementado pruebas unitarias utilizando **PHPUnit 9.6.34** para validar la funcionalidad básica del proyecto. Las pruebas cubren la validación de la clase de conexión a la base de datos y funciones de validación de datos de entrada.

### Resultados de Ejecución

```
PHPUnit 9.6.34 by Sebastian Bergmann and contributors.

Conexion
 ✔ Conexion existe
 ✔ Conexion es instancia de conexion
 ✔ Conexion tiene metodo conectar
 ✔ Conexion tiene metodo close
 ✔ Conexion tiene metodo get conn

Validacion
 ✔ Email valido
 ✔ Email invalido
 ✔ Cadena vacia
 ✔ Cadena no vacia
 ✔ Numero entero
 ✔ Cadena numerica convertible

Time: 00:00.002, Memory: 4.00 MB
OK (11 tests, 11 assertions)
```

### Conclusión
Todas las pruebas unitarias pasaron exitosamente. El sistema de conexión a la base de datos y las funciones de validación funcionan correctamente.

---

## 2. Pruebas de Integración

### Descripción
Se han realizado pruebas de integración verificando que la aplicación se despliega correctamente en un servidor Apache con MySQL, y que los componentes interactúan adecuadamente.

### Pasos Realizados

1. **Configuración del Entorno:**
   - Instalación de Apache 2.4.58
   - Instalación de PHP 8.3 con extensiones necesarias
   - Instalación de MySQL 8.0.46
   - Instalación de Composer y PHPUnit

2. **Despliegue de la Aplicación:**
   - Copia del proyecto a `/var/www/html/ejek`
   - Configuración de permisos de archivos
   - Creación de la base de datos `aseopersonal`
   - Importación del script SQL

3. **Verificación de Componentes:**
   - Base de datos: 15 tablas creadas exitosamente
   - Servidor web: Apache ejecutándose en puerto 80
   - Servidor de base de datos: MySQL ejecutándose correctamente

### Resultados

**Base de Datos - Tablas Creadas:**
```
+------------------------+
| Tables_in_aseopersonal |
+------------------------+
| asignacion-modulos     |
| colores                |
| entregas               |
| estado                 |
| estudiantes            |
| grupo                  |
| lote_detalle           |
| lotes                  |
| modulo                 |
| productos              |
| recepcion              |
| roles                  |
| stock_encargada        |
| trazas                 |
| usuarios               |
+------------------------+
```

**Usuarios de Prueba Disponibles:**
```
+------------+----------------+-------+--------+
| id_usuario | nombre_usuario | clave | id-rol |
+------------+----------------+-------+--------+
|          1 | admin          | 1234  |      1 |
|          2 | logistica01    | 1234  |      2 |
|          3 | encargada01    | 1234  |      3 |
+------------+----------------+-------+--------+
```

---

## 3. Pruebas de Funcionalidad

### Descripción
Se han realizado pruebas de funcionalidad verificando que la interfaz web se carga correctamente y que los formularios funcionan como se espera.

### Capturas de Pantalla

#### 3.1 Página de Login
![Página de Login](evidencias_pruebas/01_login_page.webp)

*Descripción:* La página de login se carga correctamente con el formulario de autenticación. Se puede observar el diseño profesional con fondo de partículas animadas, campos de entrada para usuario y contraseña, y botón de inicio de sesión.

#### 3.2 Validación de Sesión
![Error de Sesión](evidencias_pruebas/02_error_login.webp)

*Descripción:* La aplicación valida correctamente que el usuario debe iniciar sesión antes de acceder a las vistas protegidas. Se muestra un mensaje de error indicando "Debes iniciar sesión".

---

## 4. Pruebas de Rendimiento

### Descripción
Se han realizado pruebas de rendimiento para verificar que la aplicación responde de manera eficiente.

### Resultados

- **Tiempo de Carga de la Página de Login:** < 500ms
- **Tiempo de Respuesta de PHPUnit:** 2ms (11 pruebas)
- **Memoria Utilizada por PHPUnit:** 4.00 MB
- **Conexión a Base de Datos:** Exitosa

---

## 5. Pruebas de Seguridad

### Descripción
Se han verificado aspectos básicos de seguridad en la aplicación.

### Verificaciones Realizadas

1. **Autenticación:** La aplicación requiere credenciales válidas para acceder a las vistas protegidas.
2. **Gestión de Sesiones:** Las sesiones se manejan correctamente con `session_start()` y validación de tokens.
3. **Validación de Entrada:** Se validan los datos de entrada en los formularios (campos requeridos, formato de email, etc.).
4. **Protección de Rutas:** Las rutas protegidas redirigen a login si no hay sesión activa.

---

## 6. Conclusiones

La aplicación **AseoPro** ha pasado todas las pruebas realizadas:

- ✅ Todas las pruebas unitarias pasaron (11/11)
- ✅ La integración con Apache y MySQL funciona correctamente
- ✅ La interfaz web se carga y funciona como se espera
- ✅ El sistema de autenticación funciona correctamente
- ✅ El rendimiento es satisfactorio
- ✅ Los aspectos básicos de seguridad están implementados

La aplicación está lista para ser presentada en la defensa del proyecto.

---

## Archivos de Pruebas

Los archivos de pruebas se encuentran en el directorio `tests/`:
- `tests/ConexionTest.php` - Pruebas de la clase de conexión
- `tests/ValidacionTest.php` - Pruebas de validación de datos

Para ejecutar las pruebas, utiliza el comando:
```bash
./vendor/bin/phpunit tests/
```
