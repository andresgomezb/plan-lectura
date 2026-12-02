# Plan Bíblico Robert Murray M'Cheyne `v1.0.0`

## Estructura del Proyecto

```text
mcheyne/
├── index.php                # Interfaz principal (Tailwind CSS + Vanilla JS)
├── manifest.json            # Metadatos PWA e ícono de aplicación
├── sw.js                    # Service Worker mínimo para soporte PWA
├── README.md                # Documentación del proyecto
├── .gitignore               # Exclusión de credenciales locales y archivos temporales
├── config/
│   ├── db_example.php       # Plantilla de conexión PDO a MySQL
│   └── db.php               # Conexión real a MySQL (ignorado por Git)
├── api/
│   ├── get_estado.php       # Consulta ciclo activo, libros, porcentajes y plan del día
│   ├── toggle_cap.php       # Marca o desmarca capítulos individuales o por lote
│   └── reset_plan.php       # Cierra el ciclo actual y crea uno nuevo
└── sql/
    ├── schema.sql           # Tablas, ciclo inicial y los 66 libros de la Biblia
    └── seed_mcheyne_365.sql # Seed completo de los 365 días del plan M'Cheyne
```

## Instalación y Base de Datos

1. **Clonar el repositorio:**

   ```bash
   git clone [https://github.com/andresgomezb/plan-lectura.git](https://github.com/andresgomezb/plan-lectura.git)
   cd plan-lectura
   ```

2. **Crear la base de datos en MySQL:**
   - Crea una base de datos (por ejemplo, `bd_mcheyne`) con cotejamiento `utf8mb4_unicode_ci` y un usuario con privilegios sobre ella.

3. **Preparar las tablas y cargar el plan de 365 días:**
   - Ejecuta o importa `sql/schema.sql` para crear las tablas `libros_biblia`, `ciclos_lectura`, `progreso_capitulos` y `plan_mcheyne`, insertar los 66 libros de la Biblia y registrar el ciclo inicial.
   - Ejecuta o importa `sql/seed_mcheyne_365.sql` para cargar los 365 días del plan de lectura.

4. **Configurar la conexión a MySQL:**
   - Copia `config/db_example.php` como `config/db.php`.
   - Edita `config/db.php` con el `host`, `dbname`, `username` y `password` de tu entorno.
   - Asegúrate de que `config/db.php` no envíe `header('Content-Type: application/json')` si se incluye desde `index.php`.

5. **Ejecutar en el servidor:**
   - Publica o sirve la carpeta en un entorno con **PHP 7.4+** o **PHP 8.x** y extensión `pdo_mysql` habilitada, y abre la URL en el navegador.