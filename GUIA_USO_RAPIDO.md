# GUÍA DE USO RÁPIDO

## 🚀 Instalación Rápida

```bash
# 1. Entrar al directorio del proyecto
cd c:\Proyectos\Laravel\sistemanomina

# 2. Instalar dependencias
composer install

# 3. Configurar archivo .env
copy .env.example .env

# Editar .env:
# DB_DATABASE=nomina_magisterio
# DB_USERNAME=root
# DB_PASSWORD=

# 4. Generar clave
php artisan key:generate

# 5. Crear base de datos en MySQL
# Desde MySQL:
# CREATE DATABASE nomina_magisterio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 6. Ejecutar migraciones y semillas
php artisan migrate --seed

# 7. Crear usuario administrador
php artisan tinker
# App\Models\User::create(['name' => 'Admin', 'email' => 'admin@magisterio.bo', 'password' => bcrypt('password123'), 'email_verified_at' => now()]);

# 8. Iniciar servidor
php artisan serve
```

## 📊 Usar el Sistema - Opción 1: Web

1. Abrir en navegador: `http://localhost:8000`
2. Ingresar con:
   - Email: `admin@magisterio.bo`
   - Contraseña: `password123`

### Flujo:
- Ir a **Empleados** → Crear empleados de prueba
- Ir a **Nómina** → Procesar Nómina → Ingresar período (ej: 2024-12)
- Ver resultados y descargar comprobantes

---

## ⚡ Usar el Sistema - Opción 2: Línea de Comandos

### Procesar nómina desde terminal

```bash
# Procesar nómina para diciembre 2024
php artisan nomina:procesar 2024-12

# Con usuario específico
php artisan nomina:procesar 2024-12 --usuario_id=1
```

**Salida esperada:**
```
Iniciando procesamiento de nómina para 2024-12...
Se encontraron 150 empleados activos
███████████████████████████ 100%

✅ Nómina procesada exitosamente

┌──────────────────────┬──────────┐
│ Concepto             │ Valor    │
├──────────────────────┼──────────┤
│ Período              │ 2024-12  │
│ Empleados Procesados │ 150      │
│ Monto Total          │ Bs. ...  │
│ Fecha de Procesamiento │ ...    │
└──────────────────────┴──────────┘
```

---

## 🔧 Comandos Útiles de Laravel

```bash
# Ver base de datos en tiempo real
php artisan tinker

# Crear empleado desde terminal
php artisan tinker
# App\Models\Empleado::create([
#     'cedula' => '7654321',
#     'nombre' => 'Juan Pérez',
#     'cargo' => 'Profesor',
#     'escalafon_id' => 1,
#     'salario_base' => 2500,
#     'fecha_ingreso' => '2020-01-15',
#     'departamento' => 'La Paz',
#     'zona' => 'Urbana',
#     'estado' => 'activo'
# ]);

# Resetear base de datos completamente
php artisan migrate:refresh --seed

# Ver todas las rutas
php artisan route:list

# Ejecutar migraciones específicas
php artisan migrate --path=database/migrations/2025_12_02_000001_create_escalafones_table.php

# Ver logs
tail -f storage/logs/laravel.log
```

---

## 📁 Estructura Importante

```
sistemanomina/
├── app/
│   ├── Models/
│   │   ├── Empleado.php          ← Modelo del empleado
│   │   ├── Nomina.php            ← Modelo de nómina
│   │   ├── DetalleNomina.php     ← Modelo de detalles
│   │   └── Comprobante.php       ← Modelo de comprobante
│   ├── Services/
│   │   └── CalculadorSalarioService.php  ← Lógica de cálculo
│   ├── Http/Controllers/
│   │   ├── EmpleadoController.php        ← Controlador de empleados
│   │   └── NominaController.php          ← Controlador de nómina
│   └── Console/Commands/
│       └── ProcesarNominaCommand.php     ← Comando de terminal
├── database/
│   ├── migrations/               ← Crear tablas
│   └── seeders/                  ← Datos iniciales
├── routes/
│   └── web.php                   ← Rutas
├── storage/
│   └── logs/                     ← Logs de errores
└── .env                          ← Configuración
```

---

## 🧪 Probar la Lógica de Cálculo

```bash
php artisan tinker

# Obtener un empleado
$emp = App\Models\Empleado::first();

# Usar el servicio de cálculo
$calc = app(App\Services\CalculadorSalarioService::class);
$resultado = $calc->calcular($emp);

# Ver resultado
print_r($resultado);
```

**Salida esperada:**
```php
Array
(
    [empleado_id] => 1
    [salario_base] => 2500.00
    [bonificaciones] => Array (...)
    [total_bonificaciones] => 125.00
    [deducciones] => Array (...)
    [total_deducciones] => 250.00
    [salario_liquido] => 2375.00
    [desglose] => Array (...)
)
```

---

## 🔍 Queries Útiles en BD

```bash
php artisan tinker

# Contar empleados activos
App\Models\Empleado::where('estado', 'activo')->count();

# Ver última nómina procesada
App\Models\Nomina::latest()->first();

# Ver detalles de una nómina
App\Models\Nomina::find(1)->detalles()->get();

# Ver historial de pagos de un empleado
App\Models\Empleado::find(1)->detallesNomina;

# Calcular total gastado en un mes
App\Models\Nomina::where('periodo', '2024-12')->first()->monto_total;
```

---

## ⚠️ Troubleshooting

### Error: "No application encryption key has been specified"
```bash
php artisan key:generate
```

### Error: "SQLSTATE[HY000]: General error: 1030"
```bash
php artisan migrate:refresh --seed
```

### Error: "Class not found"
```bash
composer autoload
```

### Error: "CORS or 403"
- Verificar que el usuario esté autenticado
- Revisar permisos en `.env`
- Limpiar cache: `php artisan cache:clear`

---

## 📞 Diagrama de Flujo

```
USUARIO WEB / TERMINAL
    ↓
[Procesar Nómina] (período YYYY-MM)
    ↓
[Validar] (¿existe?, ¿empleados activos?)
    ↓
[Obtener Empleados Activos]
    ↓
PARA CADA EMPLEADO:
    ├→ CalculadorSalarioService.calcular()
    │  ├→ Salario Base
    │  ├→ Bonificaciones
    │  ├→ Deducciones
    │  └→ Líquido
    ├→ Crear DetalleNomina
    └→ Generar Comprobante
    ↓
[Actualizar Estado → Completado]
    ↓
[RESULTADO] ✅ Nómina guardada en BD
```

---

## 📱 API Endpoints (Si se implementa REST)

```
GET    /api/nominas                    → Listar nóminas
POST   /api/nominas                    → Crear nómina
GET    /api/nominas/{id}               → Ver nómina
GET    /api/nominas/{id}/detalles      → Ver detalles
GET    /api/empleados                  → Listar empleados
GET    /api/empleados/{id}/historial   → Historial de pagos
```

---

¿Necesitas ayuda con algo específico? 🎯
