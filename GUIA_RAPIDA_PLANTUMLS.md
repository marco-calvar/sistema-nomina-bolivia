# 🎨 GUÍA RÁPIDA - Visualizar Diagramas PlantUML

## ✨ Tienes 4 Diagramas Profesionales Listos

| # | Archivo | Tamaño | Descripción |
|---|---------|--------|-------------|
| 1 | `DIAGRAMA_BD.puml` | 5 KB | Base de datos (9 tablas) |
| 2 | `DIAGRAMA_CLASES.puml` | 7.7 KB | Clases y controladores |
| 3 | `DIAGRAMA_FLUJO_NOMINA.puml` | 4.2 KB | Proceso de nóminas paso a paso |
| 4 | `DIAGRAMA_ARQUITECTURA.puml` | 6.3 KB | Capas del sistema |

---

## 🚀 OPCIÓN 1: VER EN VS CODE (MÁS FÁCIL)

### Paso 1: Instalar Extensión
```
1. Abre VS Code
2. Presiona: Ctrl + Shift + X
3. Busca: "PlantUML"
4. Instala: "PlantUML" oficial (publicador: jebbs)
```

### Paso 2: Ver Diagramas
```
1. Abre archivo .puml (cualquiera)
2. Presiona: Alt + D
3. Se abrirá preview en lado derecho
4. ¡Listo! Verás el diagrama
```

### Paso 3: Exportar como Imagen
```
1. En el preview del diagrama
2. Click derecho
3. "Save Diagram"
4. Elige: PNG, SVG o PDF
```

---

## 🌐 OPCIÓN 2: VER ONLINE (SIN INSTALACIÓN)

### Pasos:
```
1. Ve a: https://www.plantuml.com/plantuml/uml/
2. Abre archivo .puml con editor de texto
3. Copia TODO el contenido
4. Pega en la caja de PlantUML online
5. ¡Verás el diagrama automáticamente!
6. Click "Download" para descargar como imagen
```

**URL Corta:** https://bit.ly/plantuml-editor

---

## 🐙 OPCIÓN 3: VER EN GITHUB (AUTOMÁTICO)

```
1. Sube los archivos .puml a tu repositorio GitHub
2. Ve a la carpeta donde están
3. GitHub renderiza automáticamente
4. ¡No necesitas hacer nada más!
```

---

## 📖 QUÉ VER EN CADA DIAGRAMA

### 1️⃣ DIAGRAMA_BD.puml
**Propósito:** Ver estructura de la base de datos

Verás:
- 🔵 Tabla: users (9 usuarios)
- 🔵 Tabla: roles (5 roles)
- 🔵 Tabla: permisos (16 permisos)
- 🔵 Tabla: empleados (5+ empleados)
- 🔵 Tabla: nominas (nóminas mensuales)
- 🔵 Tabla: detalles_nomina (detalles por empleado)
- 🔵 Tabla: comprobantes (boletas de pago)
- 🔵 Y 2 tablas más...

**Usa para:**
- Entender la estructura DB
- Ver relaciones entre tablas
- Diseño de nuevas queries

---

### 2️⃣ DIAGRAMA_CLASES.puml
**Propósito:** Ver arquitectura de código

Verás:
- 📦 Modelos: User, Role, Empleado, Nomina...
- 🎮 Controladores: RRHHController, FinanzasController...
- ⚙️ Servicios: NominaService, PermisionService...
- 🔐 Middlewares: CheckPermiso, Authenticate

**Usa para:**
- Buscar método en un controlador
- Entender relaciones entre clases
- Implementar nuevas funciones

---

### 3️⃣ DIAGRAMA_FLUJO_NOMINA.puml
**Propósito:** Ver cómo se procesa una nómina

Verás el flujo:
1. RRHH ingresa periodo
2. Sistema obtiene empleados
3. Calcula bonificaciones y deducciones
4. Genera detalles de nómina
5. Crea comprobantes
6. Finanzas revisa y autoriza
7. Auditor valida
8. Genera SIGEP
9. Autoriza pagos
10. Notifica empleados

**Usa para:**
- Entrenar nuevos usuarios
- Documentar procedimientos
- Auditar el proceso

---

### 4️⃣ DIAGRAMA_ARQUITECTURA.puml
**Propósito:** Ver capas y componentes del sistema

Verás:
- 🌐 Frontend (Vistas Blade, Bootstrap)
- 🔐 Autenticación (Middleware, Guards)
- ⚙️ Controladores (RRHH, Finanzas, Admin...)
- 🧠 Servicios (NominaService, etc.)
- 📊 Modelos (Eloquent ORM)
- 🗄️ Base de datos (SQLite)

**Usa para:**
- Entender arquitectura completa
- Ver flujo de datos
- Diseñar nuevos componentes

---

## ⌨️ ATAJOS ÚTILES EN VS CODE

```
Ctrl + Shift + X     → Abrir extensiones
Alt + D              → Preview de diagrama PlantUML
Ctrl + Shift + P     → Buscar comando
```

---

## 🎯 RESUMEN RÁPIDO

### Ver en VS Code:
```
1. Extensión PlantUML instalada
2. Alt + D en archivo .puml
3. ¡Listo!
```

### Ver Online:
```
1. https://www.plantuml.com/plantuml/uml/
2. Copia contenido del .puml
3. Pega online
4. ¡Listo!
```

### Descargar como imagen:
```
Desde VS Code: Click derecho en preview → Save
Desde online: Botón "Download"
```

---

## 📍 UBICACIÓN DE ARCHIVOS

Todos están en raíz del proyecto:

```
c:\Proyectos\Laravel\sistemanomina\
├── DIAGRAMA_BD.puml
├── DIAGRAMA_CLASES.puml
├── DIAGRAMA_FLUJO_NOMINA.puml
├── DIAGRAMA_ARQUITECTURA.puml
├── PLANTUMLS.md (guía completa)
└── GUIA_RAPIDA_PLANTUMLS.md (este archivo)
```

---

## ✅ CHECKLIST

- [ ] Extensión PlantUML instalada en VS Code
- [ ] Abre DIAGRAMA_BD.puml y presiona Alt+D
- [ ] Ves el diagrama de base de datos
- [ ] Prueba con cada diagrama
- [ ] Descarga alguno como PNG (opcional)

---

## 🆘 PROBLEMAS COMUNES

### "No veo el preview al presionar Alt+D"
```
Solución:
1. Cierra VS Code completamente
2. Abre Extensions (Ctrl+Shift+X)
3. Busca "PlantUML"
4. Desinstala cualquier otra versión
5. Instala la oficial: "PlantUML" (jebbs)
6. Reinicia VS Code
7. Prueba de nuevo
```

### "El diagrama se ve muy pequeño"
```
Solución:
1. En el preview del diagrama
2. Presiona: Ctrl + + (para zoom in)
3. O: Ctrl + - (para zoom out)
```

### "No puedo copiar el .puml"
```
Solución:
1. Abre el archivo con editor de texto
2. Selecciona todo: Ctrl + A
3. Copia: Ctrl + C
4. Pega en PlantUML online
```

---

## 💡 TIPS PROFESIONALES

1. **Exporta como SVG** - Mejor que PNG para documentos
2. **Compartir online** - Usa PlantUML online para presentaciones
3. **Imprimir en blanco y negro** - Los diagramas quedan bien
4. **Mantener actualizado** - Si cambia el sistema, actualiza los diagramas

---

**¡Disfruta tus diagramas profesionales!** 🎨

