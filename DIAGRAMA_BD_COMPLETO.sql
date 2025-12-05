-- ========================================================================
-- SISTEMA DE PAGOS DE SALARIOS DEL PERSONAL DEL MAGISTERIO
-- DIAGRAMA COMPLETO DE BASE DE DATOS SQL
-- Base de Datos: SQLite (database/database.sqlite)
-- ========================================================================

-- ========================================================================
-- TABLA: users
-- Descripción: Almacena los usuarios del sistema
-- ========================================================================
CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    role_id INTEGER NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE SET NULL
);

-- ========================================================================
-- TABLA: roles
-- Descripción: Define los roles del sistema (Administrador, RRHH, etc)
-- ========================================================================
CREATE TABLE roles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre VARCHAR(255) UNIQUE NOT NULL,
    descripcion TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Roles predefinidos:
-- 1. Administrador    - Control total del sistema
-- 2. RRHH            - Gestión de empleados y nóminas
-- 3. Finanzas        - Autorización de pagos
-- 4. Auditor         - Validación y auditoría
-- 5. Empleado        - Acceso básico a datos propios

-- ========================================================================
-- TABLA: permisos
-- Descripción: Define los permisos específicos del sistema
-- ========================================================================
CREATE TABLE permisos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre VARCHAR(255) UNIQUE NOT NULL,
    descripcion TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Permisos disponibles:
-- - ver_empleados          : Ver listado de empleados
-- - crear_empleados        : Crear nuevo empleado
-- - editar_empleados       : Editar datos de empleado
-- - eliminar_empleados     : Eliminar empleado
-- - procesar_nomina        : Iniciar procesamiento de nómina
-- - ver_nomina             : Ver nóminas
-- - configurar_parametros  : Configurar parámetros salariales
-- - ver_parametros         : Ver configuración
-- - ver_reportes           : Ver reportes
-- - generar_reportes       : Generar reportes
-- - autorizar_nomina       : Autorizar nóminas para pago
-- - rechazar_nomina        : Rechazar nóminas
-- - generar_sigep          : Generar archivo SIGEP
-- - descargar_sigep        : Descargar archivo SIGEP
-- - ver_auditoria          : Ver datos de auditoría
-- - gestionar_usuarios     : Crear/editar/eliminar usuarios

-- ========================================================================
-- TABLA: role_permiso
-- Descripción: Relación muchos a muchos entre roles y permisos
-- ========================================================================
CREATE TABLE role_permiso (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    role_id INTEGER NOT NULL,
    permiso_id INTEGER NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE(role_id, permiso_id),
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permiso_id) REFERENCES permisos(id) ON DELETE CASCADE
);

-- ========================================================================
-- TABLA: escalafones
-- Descripción: Define los niveles salariales de los empleados
-- ========================================================================
CREATE TABLE escalafones (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre VARCHAR(255) NOT NULL,
    nivel INTEGER UNIQUE NOT NULL,
    salario_base DECIMAL(10, 2) NOT NULL,
    descripcion TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Escalafones ejemplo:
-- Nivel 1: Maestro Rural       - Bs. 2000.00
-- Nivel 2: Maestro Urbano      - Bs. 2500.00
-- Nivel 3: Profesor            - Bs. 3000.00
-- Nivel 4: Director            - Bs. 3500.00

-- ========================================================================
-- TABLA: empleados
-- Descripción: Almacena datos de los empleados del magisterio
-- ========================================================================
CREATE TABLE empleados (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    cedula VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(255) NOT NULL,
    cargo VARCHAR(255) NOT NULL,
    escalafon_id INTEGER NOT NULL,
    salario_base DECIMAL(10, 2) NOT NULL,
    fecha_ingreso DATE NOT NULL,
    departamento VARCHAR(255) DEFAULT 'General',
    zona VARCHAR(50) DEFAULT 'Urbana',
    estado ENUM ('activo', 'inactivo', 'licencia') DEFAULT 'activo',
    user_id INTEGER NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (escalafon_id) REFERENCES escalafones(id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ========================================================================
-- TABLA: conceptos_salariales
-- Descripción: Define bonificaciones y deducciones aplicables
-- ========================================================================
CREATE TABLE conceptos_salariales (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre VARCHAR(255) NOT NULL,
    tipo ENUM ('bonificacion', 'deduccion') NOT NULL,
    valor DECIMAL(10, 2) NULL,
    porcentaje DECIMAL(5, 2) NULL,
    condiciones JSON NULL,
    activo BOOLEAN DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Conceptos salariales ejemplo:
-- 1. Bonificación por Antigüedad    - 5% porcentaje
-- 2. Bonificación Zona Rural        - Bs. 250.00 valor fijo
-- 3. Descuento AFP                  - 10% porcentaje
-- 4. Descuento Seguro               - Bs. 50.00 valor fijo
-- 5. Descuento Impuesto a la Renta  - 12.5% porcentaje

-- ========================================================================
-- TABLA: nominas
-- Descripción: Registra el procesamiento de nóminas mensuales
-- ========================================================================
CREATE TABLE nominas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    periodo VARCHAR(7) NOT NULL,
    fecha_procesamiento DATETIME NULL,
    usuario_procesa INTEGER NULL,
    estado ENUM ('pendiente', 'validando', 'calculando', 'completado', 'error') DEFAULT 'pendiente',
    monto_total DECIMAL(12, 2) DEFAULT 0,
    empleados_procesados INTEGER DEFAULT 0,
    errores TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE(periodo),
    FOREIGN KEY (usuario_procesa) REFERENCES users(id)
);

-- Estados de nómina:
-- pendiente   : Esperando procesamiento
-- validando   : Validando datos
-- calculando  : Calculando montos
-- completado  : Procesada exitosamente
-- error       : Error durante procesamiento

-- ========================================================================
-- TABLA: detalles_nomina
-- Descripción: Detalle de cada empleado en la nómina
-- ========================================================================
CREATE TABLE detalles_nomina (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nomina_id INTEGER NOT NULL,
    empleado_id INTEGER NOT NULL,
    salario_base DECIMAL(10, 2) NOT NULL,
    total_bonificaciones DECIMAL(10, 2) DEFAULT 0,
    total_deducciones DECIMAL(10, 2) DEFAULT 0,
    salario_liquido DECIMAL(10, 2) NOT NULL,
    desglose JSON NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE(nomina_id, empleado_id),
    FOREIGN KEY (nomina_id) REFERENCES nominas(id) ON DELETE CASCADE,
    FOREIGN KEY (empleado_id) REFERENCES empleados(id)
);

-- ========================================================================
-- TABLA: comprobantes
-- Descripción: Comprobantes de pago emitidos
-- ========================================================================
CREATE TABLE comprobantes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nomina_id INTEGER NOT NULL,
    empleado_id INTEGER NOT NULL,
    numero_comprobante VARCHAR(255) UNIQUE NOT NULL,
    monto DECIMAL(12, 2) NOT NULL,
    fecha_emision DATE NOT NULL,
    estado VARCHAR(50) DEFAULT 'emitido',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (nomina_id) REFERENCES nominas(id),
    FOREIGN KEY (empleado_id) REFERENCES empleados(id)
);

-- ========================================================================
-- RELACIONES Y CLAVES FORÁNEAS
-- ========================================================================

-- users -> roles (relación 1:N)
--   Un usuario tiene un único rol
--   Un rol pueden tenerlo múltiples usuarios

-- roles -> permisos (relación N:N)
--   Un rol tiene múltiples permisos
--   Un permiso puede asignarse a múltiples roles
--   Tabla intermedia: role_permiso

-- empleados -> escalafones (relación N:1)
--   Un empleado tiene un escalafón
--   Un escalafón pueden tenerlo múltiples empleados

-- empleados -> users (relación 1:1 opcional)
--   Un empleado puede tener usuario de acceso
--   Un usuario puede estar vinculado a un empleado

-- nominas -> users (relación N:1)
--   Una nómina la procesa un usuario
--   Un usuario puede procesar múltiples nóminas

-- nominas -> detalles_nomina (relación 1:N)
--   Una nómina tiene múltiples detalles
--   Un detalle pertenece a una nómina

-- detalles_nomina -> empleados (relación N:1)
--   Un detalle corresponde a un empleado
--   Un empleado puede tener múltiples detalles en diferentes nóminas

-- ========================================================================
-- ÍNDICES PARA OPTIMIZACIÓN
-- ========================================================================

-- Índices de búsqueda frecuente
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_role_id ON users(role_id);
CREATE INDEX idx_empleados_cedula ON empleados(cedula);
CREATE INDEX idx_empleados_estado ON empleados(estado);
CREATE INDEX idx_empleados_escalafon_id ON empleados(escalafon_id);
CREATE INDEX idx_nominas_periodo ON nominas(periodo);
CREATE INDEX idx_nominas_estado ON nominas(estado);
CREATE INDEX idx_detalles_nomina_nomina_id ON detalles_nomina(nomina_id);
CREATE INDEX idx_detalles_nomina_empleado_id ON detalles_nomina(empleado_id);

-- ========================================================================
-- VISTAS ÚTILES PARA REPORTES
-- ========================================================================

-- Vista: Empleados con su rol y escalafón
CREATE VIEW v_empleados_completo AS
SELECT 
    e.id,
    e.cedula,
    e.nombre,
    e.cargo,
    es.nombre as escalafon,
    e.salario_base,
    e.estado,
    u.name as usuario,
    u.email
FROM empleados e
LEFT JOIN escalafones es ON e.escalafon_id = es.id
LEFT JOIN users u ON e.user_id = u.id;

-- Vista: Nóminas con detalles de procesamiento
CREATE VIEW v_nominas_resumen AS
SELECT 
    n.id,
    n.periodo,
    n.estado,
    COUNT(dn.id) as empleados_procesados,
    SUM(dn.salario_liquido) as monto_total_liquido,
    u.name as procesada_por,
    n.fecha_procesamiento
FROM nominas n
LEFT JOIN detalles_nomina dn ON n.id = dn.nomina_id
LEFT JOIN users u ON n.usuario_procesa = u.id
GROUP BY n.id;

-- Vista: Detalles de nómina con información del empleado
CREATE VIEW v_detalles_nomina_completo AS
SELECT 
    dn.id,
    n.periodo,
    e.cedula,
    e.nombre,
    e.cargo,
    es.nombre as escalafon,
    dn.salario_base,
    dn.total_bonificaciones,
    dn.total_deducciones,
    dn.salario_liquido
FROM detalles_nomina dn
JOIN nominas n ON dn.nomina_id = n.id
JOIN empleados e ON dn.empleado_id = e.id
LEFT JOIN escalafones es ON e.escalafon_id = es.id;

-- ========================================================================
-- RESUMEN DE TABLAS
-- ========================================================================

/*
TABLA                   REGISTROS    DESCRIPCIÓN
─────────────────────────────────────────────────────────────────────────
users                   9           Usuarios del sistema (admin, roles, empleados)
roles                   5           Roles disponibles
permisos                16          Permisos del sistema
role_permiso            ~25         Asignaciones de permisos a roles
escalafones             4           Niveles salariales
empleados               5+          Empleados del magisterio
conceptos_salariales    5+          Bonificaciones y deducciones
nominas                 Var         Nóminas procesadas
detalles_nomina         Var         Detalles por empleado en cada nómina
comprobantes            Var         Comprobantes de pago emitidos
─────────────────────────────────────────────────────────────────────────

ESTADÍSTICAS:
- Tamaño total: ~50-100 KB (SQLite)
- Conexiones: 1 (SQLite es archivo local)
- Tipo: Relacional normalizado (3FN)
- Motor: SQLite3
- Ubicación: database/database.sqlite
*/

-- ========================================================================
-- FIN DEL DIAGRAMA
-- ========================================================================
