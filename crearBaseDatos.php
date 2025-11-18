<?php
$servername = "localhost";
$username = "root";
$password = "root";

$conexion = mysqli_connect($servername, $username, $password);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

echo "<h2>Creando base de datos y tablas...</h2>";

// Crear base de datos
$sqlCrearDB = "CREATE DATABASE IF NOT EXISTS beewe CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (mysqli_query($conexion, $sqlCrearDB)) {
    echo "<p>✓ Base de datos 'beewe' creada o ya existe.</p>";
} else {
    die("Error al crear la base de datos: " . mysqli_error($conexion));
}

// Seleccionar la base de datos
mysqli_select_db($conexion, "beewe2");

// Tabla ROLES
$sqlRoles = "CREATE TABLE IF NOT EXISTS roles (
    id_rol INT PRIMARY KEY AUTO_INCREMENT,
    nombre_rol VARCHAR(50) UNIQUE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($conexion, $sqlRoles)) {
    echo "<p>✓ Tabla 'roles' creada correctamente.</p>";
} else {
    echo "<p>✗ Error al crear tabla 'roles': " . mysqli_error($conexion) . "</p>";
}

// Tabla USUARIOS
$sqlUsuarios = "CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    contrasena VARCHAR(255) NOT NULL,
    id_rol INT NOT NULL,
    foto_perfil VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (id_rol) REFERENCES roles(id_rol) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($conexion, $sqlUsuarios)) {
    echo "<p>✓ Tabla 'usuarios' creada correctamente.</p>";
} else {
    echo "<p>✗ Error al crear tabla 'usuarios': " . mysqli_error($conexion) . "</p>";
}

// Tabla OPTOMETRISTAS
$sqlOptometristas = "CREATE TABLE IF NOT EXISTS optometristas (
    id_optometrista INT PRIMARY KEY,
    cedula_profesional VARCHAR(50) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    telefono VARCHAR(15),
    FOREIGN KEY (id_optometrista) REFERENCES usuarios(id_usuario) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($conexion, $sqlOptometristas)) {
    echo "<p>✓ Tabla 'optometristas' creada correctamente.</p>";
} else {
    echo "<p>✗ Error al crear tabla 'optometristas': " . mysqli_error($conexion) . "</p>";
}

// Tabla CLIENTES
$sqlClientes = "CREATE TABLE IF NOT EXISTS clientes (
    id_cliente INT PRIMARY KEY AUTO_INCREMENT,
    apellido_paterno VARCHAR(100) NOT NULL,
    apellido_materno VARCHAR(100),
    nombre VARCHAR(100) NOT NULL,
    telefono VARCHAR(15),
    email VARCHAR(100) UNIQUE,
    direccion TEXT,
    genero VARCHAR(20)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($conexion, $sqlClientes)) {
    echo "<p>✓ Tabla 'clientes' creada correctamente.</p>";
} else {
    echo "<p>✗ Error al crear tabla 'clientes': " . mysqli_error($conexion) . "</p>";
}

// Tabla PROVEEDORES
$sqlProveedores = "CREATE TABLE IF NOT EXISTS proveedores (
    id_proveedor INT PRIMARY KEY AUTO_INCREMENT,
    rfc VARCHAR(20) UNIQUE,
    nombre_comercial VARCHAR(150) UNIQUE NOT NULL,
    nombre_contacto VARCHAR(150),
    correo VARCHAR(150),
    telefono VARCHAR(150)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($conexion, $sqlProveedores)) {
    echo "<p>✓ Tabla 'proveedores' creada correctamente.</p>";
} else {
    echo "<p>✗ Error al crear tabla 'proveedores': " . mysqli_error($conexion) . "</p>";
}

// Tabla PRODUCTOS
$sqlProductos = "CREATE TABLE IF NOT EXISTS productos (
    id_producto INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(150) NOT NULL,
    categoria VARCHAR(50),
    stock_actual INT DEFAULT 0,
    precio_costo DECIMAL(10,2),
    id_proveedor_principal INT,
    ruta_imagen VARCHAR(255),
    FOREIGN KEY (id_proveedor_principal) REFERENCES proveedores(id_proveedor) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($conexion, $sqlProductos)) {
    echo "<p>✓ Tabla 'productos' creada correctamente.</p>";
} else {
    echo "<p>✗ Error al crear tabla 'productos': " . mysqli_error($conexion) . "</p>";
}

// Tabla CITAS
$sqlCitas = "CREATE TABLE IF NOT EXISTS citas (
    id_cita INT PRIMARY KEY AUTO_INCREMENT,
    id_cliente INT NOT NULL,
    id_optometrista INT NOT NULL,
    fecha_cita DATE NOT NULL,
    hora_cita TIME NOT NULL,
    tipo_servicio VARCHAR(100),
    estado VARCHAR(20) DEFAULT 'Pendiente',
    motivo_cancelacion TEXT,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_optometrista) REFERENCES optometristas(id_optometrista) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($conexion, $sqlCitas)) {
    echo "<p>✓ Tabla 'citas' creada correctamente.</p>";
} else {
    echo "<p>✗ Error al crear tabla 'citas': " . mysqli_error($conexion) . "</p>";
}

// Tabla HISTORIAL_CLINICO
$sqlHistorial = "CREATE TABLE IF NOT EXISTS historial_clinico (
    id_historial INT PRIMARY KEY AUTO_INCREMENT,
    id_cliente INT NOT NULL,
    fecha_registro DATE NOT NULL,
    agudeza_visual VARCHAR(50),
    observaciones TEXT,
    id_optometrista INT NOT NULL,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_optometrista) REFERENCES optometristas(id_optometrista) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($conexion, $sqlHistorial)) {
    echo "<p>✓ Tabla 'historial_clinico' creada correctamente.</p>";
} else {
    echo "<p>✗ Error al crear tabla 'historial_clinico': " . mysqli_error($conexion) . "</p>";
}

// Tabla RECETAS_OFTALMOLOGICAS
$sqlRecetas = "CREATE TABLE IF NOT EXISTS recetas_oftalmologicas (
    id_receta INT PRIMARY KEY AUTO_INCREMENT,
    id_historial INT NOT NULL,
    ojo VARCHAR(2) CHECK (ojo IN ('OD', 'OI')),
    esfera DECIMAL(4,2),
    cilindro DECIMAL(4,2),
    adicion DECIMAL(4,2),
    eje INT,
    FOREIGN KEY (id_historial) REFERENCES historial_clinico(id_historial) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($conexion, $sqlRecetas)) {
    echo "<p>✓ Tabla 'recetas_oftalmologicas' creada correctamente.</p>";
} else {
    echo "<p>✗ Error al crear tabla 'recetas_oftalmologicas': " . mysqli_error($conexion) . "</p>";
}

// Tabla MOVIMIENTOS_INVENTARIO
$sqlMovimientos = "CREATE TABLE IF NOT EXISTS movimientos_inventario (
    id_movimiento INT PRIMARY KEY AUTO_INCREMENT,
    id_producto INT NOT NULL,
    tipo_movimiento VARCHAR(10) CHECK (tipo_movimiento IN ('ENTRADA', 'SALIDA')),
    cantidad INT NOT NULL,
    fecha_movimiento DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_usuario INT NOT NULL,
    referencia VARCHAR(100),
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($conexion, $sqlMovimientos)) {
    echo "<p>✓ Tabla 'movimientos_inventario' creada correctamente.</p>";
} else {
    echo "<p>✗ Error al crear tabla 'movimientos_inventario': " . mysqli_error($conexion) . "</p>";
}

echo "<h2>Insertando datos de prueba...</h2>";

// Insertar roles si no existen
$sqlInsertRoles = "INSERT IGNORE INTO roles (id_rol, nombre_rol) VALUES 
    (1, 'Administrador'),
    (2, 'Recepcion'),
    (3, 'Optometrista')";

if (mysqli_query($conexion, $sqlInsertRoles)) {
    echo "<p>✓ Roles insertados correctamente.</p>";
} else {
    echo "<p>✗ Error al insertar roles: " . mysqli_error($conexion) . "</p>";
}

// Insertar usuarios de prueba (3 de cada nivel)
// Administradores (id_rol = 1)
$sqlUsuariosAdmin = "INSERT IGNORE INTO usuarios (id_usuario, nombre, email, contrasena, id_rol) VALUES 
    (1, 'admin1', 'admin1@beewe.com', 'admin123', 1),
    (2, 'admin2', 'admin2@beewe.com', 'admin123', 1),
    (3, 'admin3', 'admin3@beewe.com', 'admin123', 1)";

if (mysqli_query($conexion, $sqlUsuariosAdmin)) {
    echo "<p>✓ 3 usuarios administradores insertados (IDs: 1, 2, 3).</p>";
} else {
    echo "<p>✗ Error al insertar administradores: " . mysqli_error($conexion) . "</p>";
}

// Recepción (id_rol = 2)
$sqlUsuariosRecepcion = "INSERT IGNORE INTO usuarios (id_usuario, nombre, email, contrasena, id_rol) VALUES 
    (4, 'recepcion1', 'recepcion1@beewe.com', 'recepcion123', 2),
    (5, 'recepcion2', 'recepcion2@beewe.com', 'recepcion123', 2),
    (6, 'recepcion3', 'recepcion3@beewe.com', 'recepcion123', 2)";

if (mysqli_query($conexion, $sqlUsuariosRecepcion)) {
    echo "<p>✓ 3 usuarios de recepción insertados (IDs: 4, 5, 6).</p>";
} else {
    echo "<p>✗ Error al insertar recepción: " . mysqli_error($conexion) . "</p>";
}

// Optometristas (id_rol = 3)
$sqlUsuariosOptometristas = "INSERT IGNORE INTO usuarios (id_usuario, nombre, email, contrasena, id_rol) VALUES 
    (7, 'optometrista1', 'opto1@beewe.com', 'opto123', 3),
    (8, 'optometrista2', 'opto2@beewe.com', 'opto123', 3),
    (9, 'optometrista3', 'opto3@beewe.com', 'opto123', 3)";

if (mysqli_query($conexion, $sqlUsuariosOptometristas)) {
    echo "<p>✓ 3 usuarios optometristas insertados (IDs: 7, 8, 9).</p>";
} else {
    echo "<p>✗ Error al insertar optometristas: " . mysqli_error($conexion) . "</p>";
}

// Insertar 2 optometristas (usando IDs 7 y 8)
$sqlInsertOptometristas = "INSERT IGNORE INTO optometristas (id_optometrista, cedula_profesional, nombre, apellido, telefono) VALUES 
    (7, 'CED-OPTO-001', 'Dr. Juan', 'Pérez', '555-1001'),
    (8, 'CED-OPTO-002', 'Dra. María', 'González', '555-1002')";

if (mysqli_query($conexion, $sqlInsertOptometristas)) {
    echo "<p>✓ 2 optometristas insertados correctamente (IDs: 7, 8).</p>";
} else {
    echo "<p>✗ Error al insertar optometristas: " . mysqli_error($conexion) . "</p>";
}

mysqli_close($conexion);

echo "<h3 style='color: green;'>¡Base de datos creada exitosamente!</h3>";
echo "<h4>Usuarios de prueba creados:</h4>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse; margin: 20px 0;'>";
echo "<tr style='background-color: #f0f0f0;'><th>ID Usuario</th><th>Nombre</th><th>Rol</th><th>Contraseña</th></tr>";
echo "<tr><td>1</td><td>admin1</td><td>Administrador</td><td>admin123</td></tr>";
echo "<tr><td>2</td><td>admin2</td><td>Administrador</td><td>admin123</td></tr>";
echo "<tr><td>3</td><td>admin3</td><td>Administrador</td><td>admin123</td></tr>";
echo "<tr><td>4</td><td>recepcion1</td><td>Recepción</td><td>recepcion123</td></tr>";
echo "<tr><td>5</td><td>recepcion2</td><td>Recepción</td><td>recepcion123</td></tr>";
echo "<tr><td>6</td><td>recepcion3</td><td>Recepción</td><td>recepcion123</td></tr>";
echo "<tr><td>7</td><td>optometrista1</td><td>Optometrista</td><td>opto123</td></tr>";
echo "<tr><td>8</td><td>optometrista2</td><td>Optometrista</td><td>opto123</td></tr>";
echo "<tr><td>9</td><td>optometrista3</td><td>Optometrista</td><td>opto123</td></tr>";
echo "</table>";
echo "<p><strong>Importante:</strong> Para iniciar sesión, usa el <strong>ID de usuario</strong> (número) como nombre de usuario.</p>";
echo "<p><strong>Nota:</strong> Puedes eliminar este archivo después de ejecutarlo por seguridad.</p>";
?>