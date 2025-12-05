# Sistema de Pagos de Salarios del Magisterio de Educación - Bolivia

## 1. Descripción General
Sistema web para gestionar el cálculo y procesamiento de nóminas del personal docente y administrativo del Magisterio de Educación en Bolivia.

## 2. Requisitos Funcionales Esenciales

### RF-01: Gestión de Empleados
- Registrar, modificar y dar de baja empleados
- Campos: cédula, nombre, cargo, escalafón, salario base, fecha ingreso, estado (activo/inactivo)

### RF-02: Configuración de Parámetros Salariales
- Gestionar escalafones (niveles salariales)
- Definir conceptos: bonificaciones (antigüedad, titulación, zona rural) y deducciones (ley, judicial)

### RF-03: Procesamiento de Nómina Mensual
- Calcular salarios masivamente por período
- Generar liquidaciones individuales con desglose completo
- Estado del procesamiento: pendiente → validando → calculando → completado/error

### RF-04: Consultas y Reportes
- Consultar liquidaciones por cédula/período
- Generar reportes PDF/Excel de nómina
- Historial de pagos por empleado

## 3. Estructura de Datos

### Tablas Principales
```
empleados
  - id, cédula, nombre, cargo, escalafón_id, salario_base, 
    fecha_ingreso, estado, created_at, updated_at

escalafones
  - id, nombre, nivel, salario_base, descripción, created_at

conceptos_salariales
  - id, nombre, tipo (bonificación/deducción), valor/porcentaje, 
    condiciones (JSON), created_at

nominas
  - id, período (YYYY-MM), fecha_procesamiento, usuario_procesa, 
    estado, monto_total, empleados_procesados, created_at

detalles_nomina
  - id, nómina_id, empleado_id, salario_base, total_bonificaciones,
    total_deducciones, salario_líquido, created_at

comprobantes
  - id, detalle_nómina_id, contenido_pdf, descargado_at, created_at
```

## 4. Funcionalidades Clave por Módulo

### Dashboard
- Estado actual de procesamientos
- Últimas nóminas procesadas
- Estadísticas rápidas

### Módulo Empleados
- CRUD completo de empleados
- Búsqueda por cédula/nombre
- Historial de cambios

### Módulo Nómina
- Procesamiento mensual
- Validación previa de datos
- Cálculo de: salario base + bonificaciones - deducciones = líquido
- Generación de comprobantes

### Módulo Reportes
- Nómina por período
- Estadísticas por departamento
- Exportación a Excel

## 5. Lógica de Cálculo Salarial

```
Salario Líquido = Salario Base + Bonificaciones - Deducciones

Bonificaciones:
  - Antigüedad: Si antigüedad ≥ 5 años → +5%
  - Titulación: Si es Magister → +10%
  - Zona Rural: Si trabaja en zona rural → +8%

Deducciones:
  - RC-IVA (Ley 843): Según tabla vigente
  - Descuentos judiciales: Si aplica
```

## 6. Seguridad
- Autenticación con roles: Admin, Jefe Departamento, Consulta
- Cifrado de datos sensibles
- Auditoría de procesamientos: quién, cuándo, qué resultado

## 7. No Funcionales
- Procesar 1,000+ empleados en <10 minutos
- Disponibilidad en horario laboral (09:00 - 18:00)
- Interfaz intuitiva (máximo 3 clics para procesar nómina)
