# 📊 Diagrama de Base de Datos - Sistema de Nóminas

## Relaciones entre Tablas

```
┌─────────────────┐
│   escalafones   │
│─────────────────│
│ id (PK)         │◄─┐
│ nombre          │  │
│ nivel           │  │ 1:N
│ salario_base    │  │
└─────────────────┘  │
                     │
                     │
┌──────────────────────────┐
│      empleados           │
│──────────────────────────│
│ id (PK)                  │
│ cedula (UNIQUE)          │
│ nombre                   │
│ cargo                    │
│ escalafon_id (FK) ────────┘
│ salario_base             │
│ fecha_ingreso            │
│ departamento             │
│ zona (Urbana/Rural)      │
│ estado                   │
└──────────┬───────────────┘
           │
           │ 1:N
           │
           └──────────────────┐
                              │
                              ▼
                   ┌──────────────────────┐
                   │   detalles_nomina    │
                   │──────────────────────│
                   │ id (PK)              │
                   │ nomina_id (FK) ──┐   │
                   │ empleado_id (FK) │   │◄─┐
                   │ salario_base     │   │  │
                   │ total_bonif.     │   │  │
                   │ total_deduc.     │   │  │
                   │ salario_liquido  │   │  │
                   │ desglose (JSON)  │   │  │
                   └──────────────────┘   │  │
                            ▲              │  │
                            │              │  │ 1:1
                            │ 1:1          │  │
                            │              │  │
                   ┌────────────────────┐  │  │
                   │   comprobantes     │  │  │
                   │────────────────────│  │  │
                   │ id (PK)            │  │  │
                   │ detalle_nomina_id (FK)──┘
                   │ numero_comprobante │
                   │ contenido_html     │
                   │ ruta_pdf           │
                   │ descargado_at      │
                   └────────────────────┘
                            ▲
                            │
                            │ 1:N
                            │
┌──────────────────┐        │
│      nominas     │────────┘
│──────────────────│
│ id (PK)          │
│ periodo (UK)     │
│ fecha_proc.      │
│ usuario_procesa  │
│ estado           │
│ monto_total      │
│ empleados_proc.  │
│ errores (JSON)   │
└──────────────────┘

┌──────────────────────────────┐
│ conceptos_salariales         │
│──────────────────────────────│
│ id (PK)                      │
│ nombre                       │
│ tipo (bonificacion/deduc.)   │
│ valor                        │
│ porcentaje                   │
│ condiciones (JSON)           │
│ activo                       │
└──────────────────────────────┘
(No tiene FK, se usa en cálculos)
```

---

## 📋 Definición de Tablas Detallada

### 1. **escalafones**
Almacena los niveles salariales del magisterio

```sql
CREATE TABLE escalafones (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    nivel INT UNIQUE NOT NULL,
    salario_base DECIMAL(10,2) NOT NULL,
    descripcion TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

-- Datos de ejemplo:
-- Profesor Inicial         | Nivel 1 | 2500.00
-- Profesor Primaria        | Nivel 2 | 2800.00
-- Profesor Secundaria      | Nivel 3 | 3200.00
-- Director                 | Nivel 4 | 3800.00
```

### 2. **empleados**
Registro de docentes y personal administrativo

```sql
CREATE TABLE empleados (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    cedula VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    cargo VARCHAR(100) NOT NULL,
    escalafon_id BIGINT NOT NULL,
    salario_base DECIMAL(10,2) NOT NULL,
    fecha_ingreso DATE NOT NULL,
    departamento VARCHAR(100) DEFAULT 'General',
    zona VARCHAR(50) DEFAULT 'Urbana', -- Urbana/Rural
    estado ENUM('activo', 'inactivo', 'licencia') DEFAULT 'activo',
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (escalafon_id) REFERENCES escalafones(id),
    UNIQUE(cedula)
);

-- Índices para búsquedas rápidas:
-- CREATE INDEX idx_cedula ON empleados(cedula);
-- CREATE INDEX idx_estado ON empleados(estado);
```

### 3. **conceptos_salariales**
Bonificaciones y deducciones aplicables

```sql
CREATE TABLE conceptos_salariales (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    tipo ENUM('bonificacion', 'deduccion') NOT NULL,
    valor DECIMAL(10,2), -- Valor fijo
    porcentaje DECIMAL(5,2), -- Porcentaje
    condiciones JSON, -- {"antiguedad_minima": 5, "zona": "Rural"}
    activo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

-- Datos de ejemplo:
-- Bonificación Antigüedad      | bonificacion | NULL | 5.00 | {"antiguedad_minima": 5}
-- Bonificación Titulación      | bonificacion | NULL | 10.00 | {"titulacion": "Magister"}
-- Bonificación Zona Rural      | bonificacion | NULL | 8.00 | {"zona": "Rural"}
-- Deducción Ley (RC-IVA)       | deduccion    | NULL | 10.00 | {"descripcion": "..."}
-- Deducción Judicial           | deduccion    | 0.00 | NULL | {"aplica_judicial": false}
```

### 4. **nominas**
Cabecera del procesamiento mensual

```sql
CREATE TABLE nominas (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    periodo VARCHAR(7) UNIQUE NOT NULL, -- YYYY-MM
    fecha_procesamiento DATETIME,
    usuario_procesa BIGINT,
    estado ENUM('pendiente', 'validando', 'calculando', 'completado', 'error') DEFAULT 'pendiente',
    monto_total DECIMAL(12,2) DEFAULT 0,
    empleados_procesados INT DEFAULT 0,
    errores JSON, -- ["Error 1", "Error 2"]
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (usuario_procesa) REFERENCES users(id),
    UNIQUE(periodo)
);

-- Índices:
-- CREATE INDEX idx_periodo ON nominas(periodo);
-- CREATE INDEX idx_estado ON nominas(estado);
```

### 5. **detalles_nomina**
Liquidación individual por empleado

```sql
CREATE TABLE detalles_nomina (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nomina_id BIGINT NOT NULL,
    empleado_id BIGINT NOT NULL,
    salario_base DECIMAL(10,2) NOT NULL,
    total_bonificaciones DECIMAL(10,2) DEFAULT 0,
    total_deducciones DECIMAL(10,2) DEFAULT 0,
    salario_liquido DECIMAL(10,2) NOT NULL,
    desglose JSON, -- {"bonificaciones": [...], "deducciones": [...]}
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (nomina_id) REFERENCES nominas(id) ON DELETE CASCADE,
    FOREIGN KEY (empleado_id) REFERENCES empleados(id),
    UNIQUE KEY unique_nomina_empleado (nomina_id, empleado_id)
);

-- Índices:
-- CREATE INDEX idx_nomina_id ON detalles_nomina(nomina_id);
-- CREATE INDEX idx_empleado_id ON detalles_nomina(empleado_id);
```

### 6. **comprobantes**
Boletas de pago individuales

```sql
CREATE TABLE comprobantes (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    detalle_nomina_id BIGINT NOT NULL,
    numero_comprobante VARCHAR(50) UNIQUE NOT NULL,
    contenido_html LONGTEXT NOT NULL,
    ruta_pdf VARCHAR(255),
    descargado_at DATETIME,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (detalle_nomina_id) REFERENCES detalles_nomina(id) ON DELETE CASCADE
);

-- Índices:
-- CREATE INDEX idx_numero_comprobante ON comprobantes(numero_comprobante);
```

---

## 📊 Ejemplos de Datos

### Tabla: `escalafones`
| id | nombre | nivel | salario_base | descripción |
|----|--------|-------|--------------|-------------|
| 1 | Profesor Inicial | 1 | 2500.00 | Educación inicial |
| 2 | Profesor Primaria | 2 | 2800.00 | Educación primaria |
| 3 | Profesor Secundaria | 3 | 3200.00 | Educación secundaria |
| 4 | Director | 4 | 3800.00 | Director educativo |

### Tabla: `empleados`
| id | cedula | nombre | cargo | escalafon_id | salario_base | fecha_ingreso | zona | estado |
|----|--------|--------|-------|--------------|--------------|---------------|------|--------|
| 1 | 5234567 | Juan Pérez | Profesor | 2 | 2800.00 | 2015-03-10 | Urbana | activo |
| 2 | 6345678 | María García | Profesora | 3 | 3200.00 | 2018-08-15 | Rural | activo |

### Tabla: `conceptos_salariales`
| id | nombre | tipo | valor | porcentaje | condiciones | activo |
|----|--------|------|-------|-----------|-------------|--------|
| 1 | Bonificación Antigüedad | bonificacion | NULL | 5.00 | {"antiguedad_minima": 5} | 1 |
| 2 | Bonificación Titulación | bonificacion | NULL | 10.00 | {"titulacion": "Magister"} | 1 |
| 4 | Deducción Ley | deduccion | NULL | 10.00 | {"descripcion": "RC-IVA, AFP"} | 1 |

### Tabla: `nominas`
| id | periodo | fecha_procesamiento | usuario_procesa | estado | monto_total | empleados_procesados |
|----|---------|-------------------|-----------------|--------|------------|----------------------|
| 1 | 2024-12 | 2024-12-02 09:30:00 | 1 | completado | 425000.00 | 150 |

### Tabla: `detalles_nomina`
| id | nomina_id | empleado_id | salario_base | total_bonif | total_deduc | salario_liquido |
|----|-----------|------------|--------------|------------|------------|-----------------|
| 1 | 1 | 1 | 2800.00 | 140.00 | 294.00 | 2646.00 |
| 2 | 1 | 2 | 3200.00 | 256.00 | 345.60 | 3110.40 |

---

## 🔄 Flujo de Datos

```
1. INGRESA PERÍODO (2024-12)
        ↓
2. CREA NÓMINA (estado: pendiente)
        ↓
3. OBTIENE EMPLEADOS ACTIVOS
        ↓
4. PARA CADA EMPLEADO:
    - Obtiene escalafón → salario_base
    - Calcula bonificaciones (según conceptos_salariales)
    - Calcula deducciones (según conceptos_salariales)
    - Calcula: salario_liquido = base + bonif - deduc
    - CREA DETALLE_NOMINA
    - CREA COMPROBANTE (HTML/PDF)
        ↓
5. ACTUALIZA NÓMINA (estado: completado, monto_total, empleados_procesados)
        ↓
6. RESULTADO: Todos en BD, listos para descargar
```

---

## 🔑 Índices Recomendados

```sql
-- Para búsquedas rápidas
CREATE INDEX idx_empleados_cedula ON empleados(cedula);
CREATE INDEX idx_empleados_estado ON empleados(estado);
CREATE INDEX idx_nominas_periodo ON nominas(periodo);
CREATE INDEX idx_nominas_estado ON nominas(estado);
CREATE INDEX idx_detalles_nomina_id ON detalles_nomina(nomina_id);
CREATE INDEX idx_detalles_empleado_id ON detalles_nomina(empleado_id);
```

---

¡Base de datos lista para producción! 🚀
