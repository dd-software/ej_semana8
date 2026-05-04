# 🧪 Ejercicio 1 (Guiado) — Listar Estudiantes desde MySQL

## 📋 Descripción
Ejercicio guiado paso a paso para conectar PHP con MySQL y mostrar datos en una tabla HTML.

## 🎯 Objetivos
- Crear una base de datos y tabla en phpMyAdmin
- Conectar PHP con MySQL usando `mysqli` (orientado a objetos)
- Ejecutar consultas `SELECT` desde PHP
- Mostrar resultados en una tabla HTML con Bootstrap

## 📁 Archivos
| Archivo | Descripción |
|---------|-------------|
| `sql_setup.sql` | Script SQL para crear BD `universidad`, tabla `estudiantes` y datos de ejemplo |
| `index.php` | Página PHP que conecta a la BD, consulta y muestra estudiantes |

## 🚀 Pasos

### 1. Configurar la Base de Datos
1. Abre phpMyAdmin: http://localhost/phpmyadmin
2. Ve a la pestaña **SQL**
3. Copia y pega el contenido de `sql_setup.sql`
4. Ejecuta (Click "Continuar")
5. Verifica que aparezca la BD `universidad` con la tabla `estudiantes` y 5 registros

### 2. Configurar el Archivo PHP
1. Copia la carpeta `ejercicio_1_guiado` a: `C:\xampp\htdocs\blog-cms\`
   - O usa directamente desde `htdocs/ejercicio_1_guiado/`
2. Abre en el navegador: http://localhost/ejercicio_1_guiado/index.php

### 3. Verificar Resultado
- Deberías ver una página con una tabla mostrando los 5 estudiantes
- Cada estudiante muestra: ID, Nombre, Email, Carrera, Edad y Fecha

## 💡 Explicación del Código

```php
// Conectar (orientado a objetos)
$conn = new mysqli($host, $user, $pass, $dbname);

// Verificar
if ($conn->connect_error) { die("Error: " . $conn->connect_error); }

// Consultar
$result = $conn->query("SELECT * FROM estudiantes");

// Recorrer resultados
while($row = $result->fetch_assoc()) {
    echo $row["nombre"];
}

// Cerrar
$conn->close();
```

## 🔍 ¿Qué aprendemos aquí?
- ✅ Crear BD y tablas desde SQL
- ✅ Conexión PHP ↔ MySQL con mysqli
- ✅ Manejo de errores de conexión
- ✅ Consultas SELECT
- ✅ Recorrer resultados con fetch_assoc()
- ✅ Mostrar datos en HTML escapando con htmlspecialchars()
- ✅ Cerrar la conexión al final

## ⚠️ Errores Comunes
| Error | Causa | Solución |
|-------|-------|----------|
| `Connection refused` | MySQL no está corriendo | Iniciar MySQL en XAMPP |
| `Unknown database 'universidad'` | No ejecutaste el SQL | Ejecutar sql_setup.sql |
| `Access denied` | Credenciales incorrectas | Usar root / vacío |
| Tabla vacía | No hay datos INSERT | Verificar INSERT en el SQL |

## 📌 Siguiente paso
Cuando funcione, pasa al **Ejercicio 2 (Autónomo)** donde construirás un sistema de registro de tareas.
