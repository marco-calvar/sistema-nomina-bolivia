# 📚 CASOS DE USO DEL SISTEMA

## Ejemplo 1: Administrador Generando Reportes

### Escenario:
El administrador del sistema necesita generar reportes para ver el estado general del sistema.

### Pasos:

1. **Acceder al Sistema**
   - Email: `admin@magisterio.bo`
   - Contraseña: `password`
   - URL: http://localhost:8000/login

2. **Navegar a Reportes**
   - Click en "Dashboard Administrador"
   - Buscar el botón "Reportes" en la sección "Acciones Administrador"
   - O ir directo a: http://localhost:8000/admin/reportes

3. **Ver Reportes Disponibles**
   
   Los reportes muestran:
   
   ✅ **Estadísticas Principales**
   - Total de Usuarios en el sistema
   - Total de Empleados registrados
   - Total de Nóminas procesadas
   - Monto total procesado en salarios

   ✅ **Estado de Nóminas**
   - Nóminas Procesadas (pendientes de autorización)
   - Nóminas Aprobadas (autorizadas para pago)
   - Nóminas Rechazadas (con problemas)
   - Nóminas Canceladas

   ✅ **Usuarios por Rol**
   - Administrador: 1
   - RRHH: 1
   - Finanzas: 1
   - Auditor: 1
   - Empleados: 5

   ✅ **Top 10 Empleados por Monto Pagado**
   - Tabla con ranking de empleados
   - Monto total pagado a cada uno

   ✅ **Últimas 10 Nóminas**
   - Período, Usuario, Empleados procesados
   - Monto total, Estado, Fecha

   ✅ **Usuarios Creados en Últimos 7 Días**
   - Nombre, Email, Rol, Fecha de creación

### Beneficio:
El administrador tiene una vista integral del sistema sin necesidad de navegar por múltiples pantallas.

---

## Ejemplo 2: Empleado Accediendo al Sistema

### Escenario:
Un empleado necesita acceder al sistema para ver su información.

### Pasos:

1. **Acceder como Empleado**
   - Email: `juan.carlos.garcia.lopez@magisterio.bo`
   - Contraseña: `password`
   - URL: http://localhost:8000/login

2. **Redirección Automática**
   - Como empleado, es redirigido al dashboard del empleado
   - El sistema reconoce automáticamente su rol

3. **Permisos del Empleado**
   - Los empleados tienen acceso limitado
   - NO pueden ver: Gestión de empleados, nóminas de otros, auditoría
   - Pueden ver: Solo información básica del sistema

### Beneficio:
Cada rol tiene acceso solo a lo que necesita según sus permisos.

---

## Ejemplo 3: Creando un Nuevo Usuario desde Admin

### Escenario:
Se necesita crear un nuevo usuario en el sistema.

### Pasos:

1. **Acceder como Admin**
   - Email: `admin@magisterio.bo`
   - Contraseña: `password`

2. **Crear Nuevo Usuario**
   - Dashboard > Gestionar Usuarios
   - Click en "Crear Usuario"
   - Llenar formulario:
     - Nombre: "Juan Pérez"
     - Email: "juan.perez@magisterio.bo"
     - Contraseña: "nuevaContraseña123"
     - Confirmar contraseña: "nuevaContraseña123"
     - Rol: Seleccionar "RRHH"
   - Click en "Crear Usuario"

3. **Verificar**
   - El usuario aparece en la lista
   - El nuevo usuario puede entrar inmediatamente con:
     - Email: `juan.perez@magisterio.bo`
     - Contraseña: `nuevaContraseña123`

### Beneficio:
Los nuevos usuarios están listos para usar inmediatamente sin procesos de verificación complicados.

---

## Ejemplo 4: Gestionar Roles y Permisos

### Escenario:
Se necesita asignar permisos específicos a un rol.

### Pasos:

1. **Acceder como Admin**
   - Email: `admin@magisterio.bo`
   - Contraseña: `password`

2. **Ir a Roles y Permisos**
   - Dashboard > Roles y Permisos
   - Ver lista de roles disponibles

3. **Editar Permisos de un Rol**
   - Click en el rol a editar (ejemplo: "RRHH")
   - Ver los permisos asignados:
     - ✅ ver_empleados
     - ✅ crear_empleados
     - ✅ editar_empleados
     - ✅ procesar_nomina
     - etc.

### Beneficio:
Control granular sobre qué puede hacer cada rol en el sistema.

---

## Ejemplo 5: Ver Estadísticas del Sistema

### Escenario:
Se necesita ver estadísticas de uso del sistema.

### Pasos:

1. **Acceder como Admin**
   - Email: `admin@magisterio.bo`
   - Contraseña: `password`

2. **Ver Estadísticas**
   - Dashboard > Estadísticas
   - Se muestran gráficos y datos de:
     - Empleados por escalafón
     - Estados de nóminas
     - Actividad de usuarios
     - Nóminas por mes

### Beneficio:
Visibilidad total del estado del sistema.

---

## Ejemplo 6: Verificar Salud del Sistema

### Escenario:
El administrador necesita verificar que el sistema funciona correctamente.

### Pasos:

1. **Acceder como Admin**
   - Email: `admin@magisterio.bo`
   - Contraseña: `password`

2. **Ir a Salud del Sistema**
   - Dashboard > Salud del Sistema
   - Ver estado de:
     - ✅ Base de datos (Conexión activa)
     - ✅ Almacenamiento (Escribible)
     - ✅ Permisos de archivos (Correctos)

### Beneficio:
Verificación rápida de que todos los componentes del sistema funcionan.

---

## Resumen de Funcionalidades por Rol

### 👤 Administrador
- ✅ Crear/Editar/Eliminar usuarios
- ✅ Gestionar roles y permisos
- ✅ Ver estadísticas del sistema
- ✅ Ver reportes
- ✅ Ver logs del sistema
- ✅ Verificar salud del sistema
- ✅ Hacer respaldos de BD

### 📋 RRHH
- ✅ Gestionar empleados (crear, editar, cambiar estado)
- ✅ Procesar nóminas
- ✅ Ver histórico de nóminas
- ✅ Ver detalles de nóminas

### 💰 Finanzas
- ✅ Revisar nóminas procesadas
- ✅ Autorizar nóminas
- ✅ Rechazar nóminas
- ✅ Generar archivos SIGEP
- ✅ Ver reportes financieros
- ✅ Ver historial de autorizaciones

### 🔍 Auditor
- ✅ Ver todas las nóminas
- ✅ Auditar nóminas específicas
- ✅ Verificar empleados en nóminas
- ✅ Validar consistencia de datos
- ✅ Ver logs de operaciones
- ✅ Ver comparativas de nóminas
- ✅ Ver reportes de auditoría
- ✅ Exportar reportes

### 👥 Empleado
- ✅ Acceso limitado
- ✅ Ver información básica

---

## Pruebas Recomendadas

1. **Test de Acceso**
   - Intenta acceder con cada rol
   - Verifica que ves solo lo que corresponde

2. **Test de Permisos**
   - Intenta acceder a rutas de otro rol
   - Deberías recibir error 403 (Forbidden)

3. **Test de Creación de Usuarios**
   - Crea un usuario nuevo como Admin
   - Intenta acceder con el nuevo usuario

4. **Test de Reportes**
   - Genera reportes como Admin
   - Verifica que los datos sean correctos

5. **Test de Nóminas**
   - Como RRHH: Procesa una nómina
   - Como Finanzas: Autoriza la nómina
   - Como Auditor: Audita la nómina

---

## 🚀 Próximas Funcionalidades (Sugerencias)

- Exportar reportes a Excel/PDF
- Gráficos visuales en reportes
- Alertas de anomalías
- Workflow de aprobación de cambios
- Auditoría de cambios (quién cambió qué y cuándo)
- Notificaciones por email
- Dashboard personalizable por rol
