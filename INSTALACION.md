# Sistema de Pagos de Salarios del Magisterio - Bolivia

Sistema web desarrollado en **Laravel** para gestionar el cálculo y procesamiento de nóminas del personal docente y administrativo del Magisterio de Educación en Bolivia.

## 🚀 Características Principales

- ✅ **Gestión de Empleados**: CRUD completo con búsqueda y filtrado
- ✅ **Procesamiento de Nómina**: Cálculo masivo mensual de salarios
- ✅ **Cálculo Automático**: Salario base + bonificaciones - deducciones = líquido
- ✅ **Comprobantes Digitales**: Generación automática de PDF por empleado
- ✅ **Reportes**: Nómina completa, historial por empleado, estadísticas
- ✅ **Auditoría**: Registro de quién procesó, cuándo y resultados
- ✅ **Seguridad**: Autenticación, roles y cifrado

## 📋 Requisitos Previos

- PHP >= 8.0
- Composer
- MySQL >= 5.7
- Node.js & NPM (opcional, para assets)

## ⚙️ Instalación

### 1. Clonar o descargar el proyecto
```bash
cd c:\Proyectos\Laravel\sistemanomina
```

### 2. Instalar dependencias PHP
```bash
composer install
```

### 3. Configurar archivo .env
```bash
cp .env.example .env
```

Editar `.env` y configurar:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nomina_magisterio
DB_USERNAME=root
DB_PASSWORD=

APP_KEY=  # Se genera con el siguiente comando
```

### 4. Generar clave de aplicación
```bash
php artisan key:generate
```

### 5. Crear base de datos
```bash
# En MySQL
CREATE DATABASE nomina_magisterio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Ejecutar migraciones y seeders
```bash
php artisan migrate --seed
```

Esto creará:
- Tablas necesarias
- 4 escalafones de referencia
- 5 conceptos salariales (bonificaciones y deducciones)

### 7. Crear usuario administrador
```bash
php artisan tinker
```

En la terminal interactiva:
```php
App\Models\User::create([
    'name' => 'Administrador',
    'email' => 'admin@magisterio.bo',
    'password' => bcrypt('password123'),
    'email_verified_at' => now(),
]);
```

### 8. Iniciar servidor
```bash
php artisan serve
```

La aplicación estará disponible en `http://localhost:8000`

**Credenciales de prueba:**
- Email: `admin@magisterio.bo`
- Contraseña: `password123`

## 📁 Estructura del Proyecto

```
sistemanomina/
├── app/
│   ├── Models/              # Modelos Eloquent
│   │   ├── Empleado.php
│   │   ├── Escalafon.php
│   │   ├── ConceptoSalarial.php
│   │   ├── Nomina.php
│   │   ├── DetalleNomina.php
│   │   └── Comprobante.php
│   ├── Http/Controllers/    # Controladores
│   │   ├── EmpleadoController.php
│   │   └── NominaController.php
│   └── Services/            # Lógica de negocio
│       └── CalculadorSalarioService.php
├── database/
│   ├── migrations/          # Migraciones de BD
│   └── seeders/             # Seeds de datos iniciales
├── routes/
│   └── web.php             # Rutas
└── ESPECIFICACION.md       # Documento de requisitos
```

## 🔄 Flujo de Proceso de Nómina

1. **Ingresar período** (YYYY-MM)
2. **Sistema valida** datos de empleados
3. **Calcula**:
   - Salario base (según escalafón)
   - Bonificaciones (antigüedad, titulación, zona rural)
   - Deducciones (ley, judicial)
   - Salario líquido
4. **Genera comprobantes** PDF para cada empleado
5. **Registra** en auditoría
6. **Estado**: completado ✅

## 💰 Lógica de Cálculo

```
Salario Líquido = Salario Base + Bonificaciones - Deducciones

Bonificaciones aplicables:
  - Antigüedad (≥5 años): +5%
  - Titulación (Magister): +10%
  - Zona Rural: +8%

Deducciones aplicables:
  - Deducción Ley (RC-IVA): ~10%
  - Deducción Judicial: si aplica
```

## 🎯 Rutas Principales

| Ruta | Descripción |
|------|-------------|
| `/dashboard` | Panel principal |
| `/empleados` | Gestión de empleados |
| `/nomina` | Listar nóminas procesadas |
| `/nomina/create` | Procesar nueva nómina |
| `/nomina/{id}` | Ver detalles de nómina |
| `/empleados/{id}/historial` | Historial de pagos |

## 🔐 Seguridad

- Autenticación obligatoria (Laravel Breeze/Fortify)
- Roles diferenciados (Admin, Supervisor, Consulta)
- Auditoría de procesamientos
- Cifrado de datos sensibles
- Validación de permisos en controladores

## 📊 Próximas Mejoras

- [ ] Exportar nómina a Excel
- [ ] Integración con SISEP
- [ ] Dashboard con gráficos
- [ ] API REST para integración
- [ ] Generación de archivos para tesorería
- [ ] Consulta de empleados con historial 3 años

## 📝 Licencia

Este proyecto es propiedad del Ministerio de Educación de Bolivia.

## 👨‍💼 Soporte

Para reportar problemas o sugerencias, contactar al equipo técnico del Magisterio.

---

**Versión**: 1.0.0  
**Última actualización**: Diciembre 2025
