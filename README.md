# P-09 · Pasantías — horas de práctica acumuladas

**Estudiante:** Victor Joaquin Oropeza Torrez  
**Asignatura:** SIS-0321 Sistemas de Información II  
**Pregunta base:** ¿Qué practicantes deben completar HOY sus horas para no quedar inhabilitados?  
**Stack:** Laravel 13 (MVC) + PostgreSQL 15 + Docker

## 1. Datos generales del proyecto

| Dato | Detalle |
| :--- | :--- |
| **Nombre** | PasantíasHoy |
| **Código de curso** | SIS-0321 |
| **Tipo de proyecto** | Proyecto de aula (P-09) |
| **Caso de negocio** | Control de horas de práctica con patrón Saldo–Umbral–Alerta |
| **Solución** | Aplicación web MVC en la carpeta `src/` |
| **Arquitectura** | MVC con derivación de datos en la base de datos (Vistas SQL) |
| **Backend** | Laravel 13 (PHP 8.4) |
| **Base de datos** | PostgreSQL 15 |
| **Acceso a datos** | Eloquent ORM + Vistas SQL (`v_horas`, `v_alertas`) |
| **Contenedores** | Docker y Docker Compose |
| **Documentación** | Diagramas UML en `docs/uml` y fuentes PlantUML en `docs/models-uml` |

## 2. Objetivo general

Implementar un sistema web para gestionar las horas de pasantías de los estudiantes, calculando saldos derivados automáticamente a partir de registros de carga y descuento, y generando alertas en tiempo real para los practicantes que no alcanzan su meta, respetando reglas de negocio estrictas (RN-01 a RN-05) sin duplicar lógica en el backend.

## 3. Objetivos específicos

1. **Modelar la base de datos con integridad.** Crear tablas con restricciones `CHECK` (fechas pasadas, horas > 0) y vistas SQL derivadas para evitar redundancia de datos (RN-01).
2. **Implementar validaciones de negocio en el backend.** Garantizar que no se superen las 8 horas de carga por día, que los descuentos no generen saldos negativos y que se respete el saldo acumulado (RN-02, RN-03).
3. **Desarrollar un panel de alertas dinámico.** Mostrar practicantes en riesgo ordenados por brecha descendente, excluyendo automáticamente a quienes tienen meta NULL o ya alcanzaron su objetivo (RN-04, RN-05).
4. **Contenerizar la solución.** Empaquetar la aplicación y la base de datos en Docker Compose para garantizar un despliegue reproducible, seguro y con un solo comando.

## 4. Desarrollo del proyecto

La solución se organiza siguiendo el patrón MVC de Laravel, con una fuerte dependencia en la lógica de base de datos para el cálculo de saldos:

```text
sis0321-oropeza-pasantias/
├── Dockerfile
├── compose.yaml
├── database/
│   ├── 01_schema.sql      # Tablas y restricciones CHECK
│   ├── 02_seed.sql        # Dataset dorado de prueba
│   └── 03_vistas.sql      # v_horas y v_alertas
├── docs/
│   ├── models-uml/        # Fuentes PlantUML (.puml)
│   └── uml/               # Diagramas exportados en PNG
└── src/
    ├── app/Http/Controllers/ # Lógica de validación y flujo
    ├── resources/views/      # Vistas Blade con Tailwind CSS
    └── routes/web.php        # Definición de rutas
```

### 4.1. Base de datos y Vistas (`database/`)
* **`01_schema.sql`**: Define las tablas `practicantes` y `registro_horas` con borrado lógico y restricciones de integridad.
* **`03_vistas.sql`**: El corazón del sistema. `v_horas` calcula el saldo restando descuentos a las cargas. `v_alertas` filtra solo a quienes tienen `meta_horas IS NOT NULL` y `saldo < meta_horas`, aplicando las RN-04 y RN-05 directamente en SQL.

### 4.2. Controladores (`src/app/Http/Controllers/`)
* **`PracticanteController`**: Gestiona el alta y la configuración de la meta de horas.
* **`RegistroHoraController`**: Contiene la validación crítica. Antes de guardar un descuento, consulta `v_horas` para validar el saldo global y verifica que las cargas del día específico sean suficientes para cubrir el descuento (RN-03).

### 4.3. Contenerización (`Dockerfile`, `compose.yaml`)
* La imagen de la aplicación se construye en dos etapas (Composer para dependencias, PHP 8.4-FPM para runtime).
* `compose.yaml` orquesta la app, un servidor Nginx y PostgreSQL 15. La base de datos **no expone puertos al host**, comunicándose solo por la red interna de Docker, y se inicializa automáticamente con los scripts SQL al crear el volumen.

## 5. Arrancar

Abre una terminal en la carpeta raíz del proyecto (donde está `compose.yaml`). Con Docker Desktop iniciado, ejecuta:

```bash
docker compose up -d --build
```

La primera ejecución descargará las imágenes y construirá el entorno. No es necesario instalar PHP, Composer ni PostgreSQL en tu equipo.

Una vez iniciado, genera la clave de la aplicación:

```bash
docker compose exec app php artisan key:generate
```

Accede a la aplicación en tu navegador:
* **Listado de practicantes:** http://localhost:8080/practicantes
* **Panel de alertas:** http://localhost:8080/alertas

*Para detener y limpiar todo (resetear al dataset dorado):*

```bash
docker compose down -v
```

## 6. Primer caso funcional (Dataset Dorado)

Tras ejecutar `docker compose down -v` y volver a levantar, la base de datos se inicializa con 3 practicantes:
* **Practicante A**: Meta 120h, Saldo 84h (ALERTA: brecha 36h)
* **Practicante B**: Meta 120h, Saldo 120h (Sin alerta, cumple RN-04: igualdad no alerta)
* **Practicante C**: Meta NULL, Saldo 40h (Sin alerta, cumple RN-05: sin umbral no alerta)

**Prueba:**
1. Abre http://localhost:8080/alertas
2. **Resultado esperado:** La tarjeta de resumen debe mostrar exactamente **"1 en alerta · 36 h"**.
3. Intenta descontar 8 horas al Practicante A en una fecha donde ya cargó 8 horas. El sistema lo permitirá (validando el saldo del día), pero si intentas descontar 9 horas, será rechazado por la RN-03.

## 7. Enlaces
* **Repositorio:** https://github.com/Michitosor/sis0321-oropeza-pasantias
* **Tablero Trello:** https://trello.com/b/rZvdv2bN/p-09-pasantias-oropeza-sis-0321
* **Video de defensa:** (Pendiente de subir a YouTube como "No listado")

## 8. Declaración de Uso de IA
Se utilizó asistencia de un modelo de lenguaje de IA (Qwen) exclusivamente para:
1. Revisión de coherencia, sintaxis y buenas prácticas en los diagramas UML (PlantUML).
2. Generación inicial de archivos de configuración de contenedores (`Dockerfile`, `compose.yaml`).
3. Depuración de errores específicos de virtualización y entorno en Windows.
