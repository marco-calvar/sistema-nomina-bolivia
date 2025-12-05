# 📝 NOTAS DE DESARROLLO Y REFERENCIAS

## 🔗 Referencias del Informe Original

**Archivo**: `informe.txt`  
**Páginas Relevantes**:
- Cap. I: Marco referencial → Contexto actual del UGPSEP-SI
- Cap. IV: Ingeniería de Requerimientos → Requisitos funcionales
- Cap. V: Modelado de requerimientos → Estructura de datos
- Cap. VI: Diseño de arquitectura → Arquitectura del sistema
- Cap. VII: Diseño a nivel de componentes → Lógica de cálculo

**Resumen Aplicado**:
✅ Sistema modular con separación de capas  
✅ Cálculo automático de salarios  
✅ Auditoría de procesamientos  
✅ Interfaz clara y usable  

---

## 💾 Base de Datos - Normativa Boliviana

### Escalafones del Magisterio
Según la normativa educativa boliviana, los escalafones vigentes son:
- Profesor Inicial
- Profesor Primaria
- Profesor Secundaria
- Director / Administrativo

**Nota**: Los salarios base del seeder son aproximados. Actualizar según normativa vigente.

### Bonificaciones Legales
1. **Antigüedad**: Después de 5 años de servicio, +5% sobre salario base
2. **Titulación**: Maestría/Doctorado, +10% sobre salario base
3. **Zona Rural**: Ubicación en zona rural, +8% sobre salario base

**Fuente**: Legislación del Magisterio de Bolivia

### Deducciones Legales
1. **RC-IVA (Ley 843)**: ~10% sobre salario bruto
2. **AFP (Fondo de Pensiones)**: Incluido en deducción ley
3. **Descuentos Judiciales**: Si existe mandamiento

---

## 🧮 Fórmulas de Cálculo Implementadas

### Salario Líquido
```
Salario Líquido = Salario Base + Bonificaciones - Deducciones
```

### Bonificación por Antigüedad
```
Si (fecha_ingreso.años >= 5):
    Bonificación = Salario Base × 0.05
Sino:
    Bonificación = 0
```

### Bonificación por Titulación
```
Si (titulacion == "Magister" o "Doctor"):
    Bonificación = Salario Base × 0.10
Sino:
    Bonificación = 0
```

### Bonificación por Zona Rural
```
Si (zona == "Rural"):
    Bonificación = Salario Base × 0.08
Sino:
    Bonificación = 0
```

### Deducción por Ley
```
Deducción = (Salario Base + Bonificaciones) × 0.10
```

---

## 🔄 Flujo de Procesamiento de Nómina

```
1. ENTRADA
   ├─ Período (YYYY-MM)
   ├─ Confirmación de usuario
   └─ Validaciones previas

2. VALIDACIÓN
   ├─ ¿Existe nómina previa?
   ├─ ¿Hay empleados activos?
   ├─ ¿Parámetros configurados?
   └─ Estado: VALIDANDO

3. CÁLCULO MASIVO (PARA CADA EMPLEADO)
   ├─ Obtener escalafón → Salario Base
   ├─ Calcular Bonificaciones
   │  ├─ Antigüedad
   │  ├─ Titulación
   │  └─ Zona Rural
   ├─ Calcular Deducciones
   │  ├─ Ley
   │  └─ Judicial
   ├─ Calcular Líquido
   ├─ Guardar DetalleNomina
   └─ Generar Comprobante

4. CONSOLIDACIÓN
   ├─ Sumar montos totales
   ├─ Actualizar estado → COMPLETADO
   ├─ Registrar quién procesó
   └─ Registrar cuándo procesó

5. SALIDA
   ├─ Nómina en BD
   ├─ Comprobantes individuales
   ├─ Reportes generados
   └─ Auditoría registrada
```

---

## 🛠️ Comandos Útiles Para Desarrollo

### Tinker (Consola Interactiva)
```bash
php artisan tinker

# Crear empleado rápido
App\Models\Empleado::create([
    'cedula' => '7654321',
    'nombre' => 'Test',
    'cargo' => 'Profesor',
    'escalafon_id' => 1,
    'salario_base' => 2500,
    'fecha_ingreso' => '2020-01-01',
    'departamento' => 'La Paz',
    'zona' => 'Urbana'
]);

# Contar empleados
App\Models\Empleado::count();

# Ver última nómina
App\Models\Nomina::latest()->first();

# Probar cálculo
$emp = App\Models\Empleado::find(1);
$calc = app(App\Services\CalculadorSalarioService::class);
$resultado = $calc->calcular($emp);
```

### Migraciones
```bash
# Crear nueva tabla
php artisan make:migration create_tabla_nueva

# Revertir última
php artisan migrate:rollback

# Revertir todas
php artisan migrate:refresh

# Revertir + Seed
php artisan migrate:refresh --seed

# Ver estado
php artisan migrate:status
```

### Modelos
```bash
# Crear modelo + migración
php artisan make:model NombreModelo -m

# Con controlador
php artisan make:model NombreModelo -mcr
```

### Controladores
```bash
# Crear controlador
php artisan make:controller NombreController

# Con métodos CRUD
php artisan make:controller NombreController --resource
```

---

## 🐛 Debugging

### Ver logs en tiempo real
```bash
tail -f storage/logs/laravel.log
```

### Usar dd() para debug
```php
dd($variable); // Detiene ejecución y muestra

dd($empleado->toArray()); // Ver estructura
```

### Profiler SQL
```php
\DB::listen(function($query) {
    \Log::info($query->sql, $query->bindings);
});
```

---

## 🚨 Posibles Errores y Soluciones

### Error 1: "Integrity constraint violation"
**Causa**: Relación FK incorrecta  
**Solución**: Verificar que IDs existan en tabla padre
```bash
php artisan migrate:refresh --seed
```

### Error 2: "Column not found"
**Causa**: Campo no existe en migración  
**Solución**: Crear nueva migración para agregar columna
```bash
php artisan make:migration add_campo_a_tabla
```

### Error 3: "Class not found"
**Causa**: Autoload no actualizado  
**Solución**: 
```bash
composer autoload
```

### Error 4: "SQLSTATE[HY000]: General error"
**Causa**: Servidor MySQL no responde  
**Solución**: Reiniciar MySQL o XAMPP
```bash
# Windows
net stop MySQL57
net start MySQL57
```

---

## 📊 Monitoreo de Producción

### Verificar BD
```sql
-- Conteo de registros por tabla
SELECT TABLE_NAME, TABLE_ROWS 
FROM INFORMATION_SCHEMA.TABLES 
WHERE TABLE_SCHEMA = 'nomina_magisterio';

-- Ocupación en disco
SELECT SUM(DATA_LENGTH + INDEX_LENGTH) / 1024 / 1024 AS "Size (MB)" 
FROM INFORMATION_SCHEMA.TABLES 
WHERE TABLE_SCHEMA = 'nomina_magisterio';
```

### Backup automático
```bash
# Crear script backup.sh
#!/bin/bash
mysqldump -u root -p nomina_magisterio > backup_$(date +%Y%m%d).sql
```

---

## 📈 Mejoras Futuras Sugeridas

### Fase 2: Funcionalidades Avanzadas
- [ ] Dashboard con KPIs
- [ ] Reportes Excel/PDF
- [ ] Integración SISEP
- [ ] API REST completa
- [ ] Roles y permisos granulares
- [ ] Sistema de notificaciones

### Fase 3: Optimización
- [ ] Caché Redis
- [ ] Procesamiento en background (Jobs)
- [ ] Búsqueda ElasticSearch
- [ ] CDN para archivos

### Fase 4: Escalabilidad
- [ ] Microservicios
- [ ] Docker/Kubernetes
- [ ] Base de datos distribuida
- [ ] Load balancer

---

## 📚 Recursos de Aprendizaje

### Laravel
- [Laravel Documentation](https://laravel.com/docs)
- [Eloquent ORM](https://laravel.com/docs/eloquent)
- [Migrations](https://laravel.com/docs/migrations)

### MySQL
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Normalization](https://en.wikipedia.org/wiki/Database_normalization)

### Bolivia Normativa
- [Ministerio de Educación Bolivia](https://www.minedu.gob.bo/)
- [Legislación Laboral](https://www.mintrabajo.gob.bo/)

---

## 🔐 Seguridad - Checklist

- [ ] Validar TODOS los inputs
- [ ] Usar prepared statements (Eloquent lo hace)
- [ ] HTTPS en producción
- [ ] Hashing de contraseñas (bcrypt)
- [ ] CSRF token en formularios
- [ ] Rate limiting
- [ ] Logs de acceso
- [ ] Backup regular
- [ ] Permisos de archivos 644/755
- [ ] .env no en control de versión

---

## 📞 Contacto y Soporte

**Ministerio de Educación - Bolivia**
- Sistema desarrollado: Diciembre 2025
- Versión: 1.0.0
- Lenguaje: PHP 8.0+ | Laravel 10+
- BD: MySQL 5.7+

---

## 📋 Histórico de Cambios

### v1.0.0 (02/12/2025) - Inicial
- ✅ Backend completo
- ✅ Migraciones y modelos
- ✅ Controladores
- ✅ Servicio de cálculo
- ✅ Comando CLI
- ✅ Documentación
- ⏳ Frontend (vistas) - Pendiente

---

¿Preguntas o aclaraciones sobre el desarrollo?

**Última actualización**: 02/12/2025
