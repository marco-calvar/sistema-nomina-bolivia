## INSTRUCCIONES PARA PROBAR EL ADMIN

### 1. ACCEDER AL SISTEMA

**URL:** http://localhost:8000/

**Credenciales Admin:**
- Email: `admin@magisterio.bo`
- Password: `password123`

### 2. FUNCIONALIDADES DISPONIBLES EN EL ADMIN

#### Dashboard Principal (/admin/dashboard)
- Muestra estadísticas generales del sistema
- Usuarios por rol
- Actividad reciente
- Botones rápidos de acceso

#### Gestión de Usuarios (/admin/usuarios)
**Crear Usuario:**
1. Ir a Gestionar Usuarios
2. Hacer clic en "Crear Usuario"
3. Llenar: Nombre, Email, Rol, Contraseña
4. Guardar

**Editar Usuario:**
1. Ir a Gestionar Usuarios
2. Hacer clic en el botón editar (lápiz)
3. Modificar datos
4. Guardar

**Bloquear/Desbloquear:**
1. En la tabla de usuarios, usar el botón de candado
2. Candado cerrado = usuario bloqueado
3. Candado abierto = usuario activo

**Eliminar:**
1. Usar el botón de papelera
2. Confirmar eliminación

#### Roles y Permisos (/admin/roles-permisos)
1. Ver lista de roles
2. Hacer clic en "Editar" de un rol
3. Marcar/desmarcar permisos
4. Guardar cambios

**Roles configurados:**
- Administrador (16 permisos - TODOS)
- RRHH (10 permisos - Gestión de empleados y nóminas)
- Finanzas (10 permisos - Autorización y SIGEP)
- Auditor (6 permisos - Auditoría y reportes)
- Empleado (0 permisos - Solo datos propios)

#### Estadísticas (/admin/estadisticas)
- Ver gráficos de:
  * Empleados por escalafón
  * Estados de nóminas
  * Actividad de usuarios
  * Tendencias mensuales

#### Salud del Sistema (/admin/salud)
- Verificar conexión a BD
- Verificar almacenamiento
- Verificar permisos de archivos

#### Logs (/admin/logs)
- Ver archivo de registro del sistema
- Últimas operaciones

#### Respaldar BD (/admin/respaldar)
- Descargar copia de seguridad de la base de datos
- Archivo: backup_nominas_YYYYMMDD_HHMMSS.sqlite

### 3. USUARIOS DE PRUEBA

```
Admin:
  Email: admin@magisterio.bo
  Password: password123
  Rol: Administrador

RRHH:
  Email: rrhh@magisterio.bo
  Password: password123
  Rol: RRHH

Finanzas:
  Email: finanzas@magisterio.bo
  Password: password123
  Rol: Finanzas

Auditor:
  Email: auditor@magisterio.bo
  Password: password123
  Rol: Auditor

Empleados (varios):
  Email: juan.carlos.garcia.lopez@magisterio.bo
  Email: maria.elena.rodriguez.perez@magisterio.bo
  Password: password123 (para todos)
  Rol: Empleado
```

### 4. CHECKLIST DE FUNCIONALIDADES ✓

**Dashboard:**
- ✓ Muestra métricas correctas
- ✓ Botones de navegación funcionan
- ✓ Estilo Bootstrap 5 aplicado

**Usuarios:**
- ✓ Crear usuario (con validación)
- ✓ Editar usuario (cambiar datos)
- ✓ Eliminar usuario
- ✓ Bloquear/Desbloquear
- ✓ Ver rol asignado

**Roles:**
- ✓ Listar roles
- ✓ Ver permisos de cada rol
- ✓ Editar permisos (checkbox)
- ✓ Guardar cambios

**Estadísticas:**
- ✓ Cargar datos correctamente
- ✓ Mostrar gráficos/tablas

**Sistema:**
- ✓ Ver salud del sistema
- ✓ Descargar backup
- ✓ Ver logs

### 5. NOTAS IMPORTANTES

1. **Middleware de autenticación:** Solo usuarios autenticados pueden acceder
2. **Middleware de permisos:** Solo Admin tiene acceso a /admin/*
3. **Base de datos:** SQLite (database/database.sqlite)
4. **Vistas:** Blade templates en resources/views/admin/
5. **Controlador:** app/Http/Controllers/AdminController.php

### 6. ERRORES COMUNES

**"No tienes permiso"**
- Verifica que tengas rol Administrador
- Verifica que tu rol tenga el permiso `gestionar_usuarios`

**"Correo ya registrado"**
- El email ya existe en la BD
- Usa otro email o edita el usuario existente

**"Descarga de backup falla"**
- Verifica que exista database/database.sqlite
- Verifica permisos de escritura en storage/backups/

---

**ESTADO: ✅ COMPLETAMENTE FUNCIONAL**
