# 📐 DIAGRAMAS PlantUML - Sistema de Nóminas

Tienes 4 diagramas en código PlantUML listos para visualizar y editar:

## 1️⃣ **DIAGRAMA_BD.puml** - Diagrama Entidad-Relación (E-R)

Visualiza la estructura completa de la base de datos con todas las tablas y sus relaciones.

```
Muestra:
✓ 9 tablas principales (users, roles, empleados, nominas, etc.)
✓ Relaciones 1:N y N:N
✓ Claves primarias y foráneas
✓ Tipos de datos de cada columna
✓ Restricciones y constraints
✓ Notas explicativas en cada tabla
```

**Usar en:**
- Visual Studio Code: Instalar extensión "PlantUML" 
- Online: [PlantText.com](https://www.plantuml.com/plantuml/uml/)
- GitHub: Los archivos .puml se visualizan automáticamente

---

## 2️⃣ **DIAGRAMA_CLASES.puml** - Diagrama de Clases (UML)

Muestra la arquitectura de clases, controladores, servicios y modelos Eloquent.

```
Contiene:
✓ Modelos (User, Role, Empleado, Nomina, DetalleNomina, etc.)
✓ Controladores por rol (RRHH, Finanzas, Auditor, Admin)
✓ Servicios de negocio (NominaService, PermisionService, ReporteService)
✓ Middlewares (CheckPermiso, Authenticate)
✓ Relaciones entre clases
✓ Métodos de cada clase
```

**Usar para:**
- Entender la arquitectura de clases del sistema
- Ver métodos disponibles en cada controlador
- Comprender relaciones entre servicios

---

## 3️⃣ **DIAGRAMA_FLUJO_NOMINA.puml** - Diagrama de Flujo (Activity Diagram)

Muestra el flujo completo del procesamiento de una nómina desde inicio hasta confirmación.

```
Pasos documentados:
1. RRHH ingresa periodo
2. Creación de registro de nómina
3. Obtención de empleados activos
4. Cálculo de bonificaciones y deducciones
5. Generación de detalles de nómina
6. Creación de comprobantes
7. Revisión por Finanzas
8. Auditoría
9. Generación de SIGEP
10. Autorización de pagos
11. Notificación a empleados
```

**Usar para:**
- Seguimiento del proceso completo
- Entrenamiento de usuarios
- Documentación de procedimientos

---

## 4️⃣ **DIAGRAMA_ARQUITECTURA.puml** - Diagrama de Arquitectura del Sistema

Muestra las capas del sistema y cómo se comunican.

```
Capas:
├── 🌐 Capa Presentación (Vistas Blade, Bootstrap)
├── 🔐 Capa Autenticación (Middleware, Guard)
├── ⚙️ Capa Lógica (Controllers)
├── 🧠 Capa Servicios (Business Logic)
├── 📊 Capa Modelos (Eloquent ORM)
├── 🗄️ Capa Datos (SQLite)
├── 🔧 Capa Infraestructura (Rutas, Config)
└── 📦 Dependencias Externas (Laravel, Blade)
```

**Usar para:**
- Visualizar la arquitectura completa
- Entender flujo de datos
- Ver capas de la aplicación

---

## 🚀 Cómo Visualizar en VS Code

### Opción 1: Extensión oficial PlantUML

1. Abre VS Code
2. Ve a Extensions (Ctrl+Shift+X)
3. Busca "PlantUML"
4. Instala la extensión oficial de "PlantUML"
5. Abre cualquier archivo .puml
6. Presiona `Alt+D` para ver preview

### Opción 2: PlantUML Online

1. Copia el contenido del archivo .puml
2. Ve a: https://www.plantuml.com/plantuml/uml/
3. Pega el contenido
4. Verás el diagrama automáticamente

### Opción 3: GitHub

1. Sube los archivos .puml a GitHub
2. Los verá automáticamente renderizados en la vista de archivo

---

## 📊 Vista Rápida - Qué Hay en Cada Diagrama

| Diagrama | Tipo | Tablas | Entidades | Propósito |
|----------|------|--------|-----------|-----------|
| BD | E-R | 9 | Todas | Estructura DB |
| Clases | UML | - | 14+ clases | Arquitectura de código |
| Flujo | Activity | - | Pasos del proceso | Procedimiento nómina |
| Arquitectura | Componentes | - | 6 capas | Capas del sistema |

---

## 🔗 Relaciones Principales

```
DIAGRAMA_BD.puml
    ↓
Muestra tablas: users, roles, permisos, empleados, escalafones, 
                nominas, detalles_nomina, comprobantes, conceptos_salariales

DIAGRAMA_CLASES.puml
    ↓
Modela las clases: User, Role, Permiso, Empleado, Nomina, 
                   DetalleNomina, Comprobante, ConceptoSalarial
    + Controladores: RRHHController, FinanzasController, etc.
    + Servicios: NominaService, PermisionService, ReporteService

DIAGRAMA_FLUJO_NOMINA.puml
    ↓
Muestra el flujo que usa:
    - RRHHController (procesa)
    - NominaService (calcula)
    - FinanzasController (revisa)
    - AuditorController (audita)
    
DIAGRAMA_ARQUITECTURA.puml
    ↓
Muestra cómo todo interconecta:
    - Vistas → Controllers → Services → Models → Database
```

---

## 💡 Ejemplos de Uso

### Para Desarrollador
```
Lee: DIAGRAMA_CLASES.puml
↓
Entiende métodos disponibles en cada controlador
↓
Implementa nuevas funcionalidades
```

### Para Auditor
```
Lee: DIAGRAMA_FLUJO_NOMINA.puml
↓
Entiende el flujo completo
↓
Valida que se cumpla el procedimiento
```

### Para Administrador
```
Lee: DIAGRAMA_ARQUITECTURA.puml
↓
Entiende las capas y componentes
↓
Gestiona el sistema efectivamente
```

### Para Usuario Final
```
Lee: DIAGRAMA_FLUJO_NOMINA.puml
↓
Ve qué hace su rol en el proceso
↓
Usa el sistema de manera correcta
```

---

## 📥 Descargar Diagramas como Imágenes

### Desde VS Code
1. Abre archivo .puml
2. Click derecho en preview
3. "Save Diagram as PNG" o "Export as SVG"

### Desde PlantUML Online
1. Copia contenido del archivo
2. Pega en: https://www.plantuml.com/plantuml/uml/
3. Click en "Download"
4. Elige formato: PNG, SVG, PDF

---

## 🎨 Personalización

Todos los diagramas usan:
- **Tema**: `plain` (limpio y profesional)
- **Estilo**: Líneas ortho (ángulos rectos)
- **Colores**: Blanco y gris (impresión friendly)
- **Fuente**: Monospace (código)

Puedes editar los archivos .puml para:
- Cambiar colores (skinparam)
- Agregar más detalles
- Reorganizar elementos
- Exportar en diferentes formatos

---

## 📝 Notas

- Los diagramas se generan automáticamente desde el código
- Son independientes pero relacionados
- Puedes imprimir directamente para documentación
- Están en el repositorio para control de versiones
- Son editables si el sistema cambia

---

**Última actualización:** Diciembre 4, 2025  
**Formato:** PlantUML v1.2024.3+  
**Compatibilidad:** Todas las versiones de VS Code y navegadores modernos

