# Agape Jeans

Panel de administración y seguimiento de ventas para un local de indumentaria (jeans y ropa) ubicado en **Roque Sáenz Peña, Chaco, Argentina**.

La aplicación permite registrar las ventas y compras del local, clasificar la mercadería por marca, descripción y género, conocer el medio de pago utilizado y consolidar automáticamente las ventas diarias y semanales. Los datos se pueden visualizar también en un dashboard externo de Grafana.

## Funcionalidades

- **Registro de ventas**: cada venta guarda descripción de la prenda, marca, género (mujer/hombre/unisex), precio y medio de pago (contado, transferencia/débito, o tarjeta Tuya/Naranja/Nave).
- **Registro de compras**: compras de mercadería por marca con su monto.
- **Catálogo de marcas y descripciones**: alta, edición y baja de marcas (ej: This Week, OAssian) y tipos de prenda (ej: remera, buzo).
- **Consolidación diaria**: un comando programado resume las ventas del día separadas por medio de pago.
- **Widgets de resumen**: el listado de ventas muestra indicadores de las ventas de hoy (total, por medio de pago y por género), y el listado de ventas diarias muestra los totales de la semana.
- **Usuarios del panel**: administración de los usuarios que acceden al panel.

## Cómo funciona

### Panel de administración

La interfaz principal es un panel de administración construido con **Backpack CRUD** (tema Tabler), accesible en la ruta `/admin`. Todos los controladores usan el middleware `CheckIfAdmin`, por lo que solo los usuarios autenticados pueden operar.

| Ruta            | Recurso                    | Modelo        |
|-----------------|----------------------------|---------------|
| `/admin/venta`  | Ventas                     | `Venta`       |
| `/admin/compra` | Compras                    | `Compra`      |
| `/admin/marca`  | Marcas                     | `Marca`       |
| `/admin/descripcion` | Descripciones          | `Descripcion` |
| `/admin/venta-diaria` | Ventas diarias         | `VentaDiaria` |
| `/admin/user`   | Usuarios                   | `User`        |

El panel ofrece operaciones completas de **listar, crear, editar, ver y eliminar** (CRUD) sobre cada recurso. Las ventas y las ventas diarias incluyen **widgets de resumen** que se calculan al cargar el listado.

### Consolidación de ventas diarias

El comando `app:calcular-venta-diaria` agrupa las ventas de una fecha por medio de pago y guarda el resultado en la tabla `ventas_diarias`:

- `contado` → ventas con medio de pago `1`
- `transferencia` → ventas con medio de pago `2`
- `tarjeta` → ventas con medio de pago `> 2` (Tuya, Naranja, Nave)
- `total` → suma de todas las ventas del día

Está **programado para ejecutarse todos los días a las 21:00** (ver `routes/console.php`). También se puede ejecutar manualmente:

```bash
# Para hoy
php artisan app:calcular-venta-diaria

# Para una fecha puntual
php artisan app:calcular-venta-diaria 2026-01-15
```

### Datos climáticos

El comando `app:importar-clima` importa datos históricos del clima (temperatura máxima, mínima, media y precipitaciones) para Roque Sáenz Peña desde la **API de archivo de Open-Meteo**, y los guarda en la tabla `weather_data`. Estos datos se usan para análisis (ej: relación clima/ventas) en el dashboard.

```bash
# Últimos 6 meses
php artisan app:importar-clima

# Rango de fechas específico
php artisan app:importar-clima --inicio=2025-01-01 --fin=2025-06-30
```

### Dashboard de Grafana

El archivo `agape_dashboard.json` es un dashboard de Grafana (título: *Agape Jeans - Dashboard Comercial*) que se puede importar desde la UI de Grafana. Se conecta directamente a la base de datos MySQL a través de un datasource de Grafana y consulta las tablas `ventas`, `marcas`, `descripciones` y `weather_data`. Incluye variables para filtrar por descripción, marca, género y año.

## Stack tecnológico

- **Backend**: Laravel 12 (PHP 8.2+)
- **Panel de administración**: Backpack CRUD 6.8 con tema Tabler
- **Frontend**: Tailwind CSS 4 + Vite
- **Base de datos**: MySQL (producción), SQLite (desarrollo/tesing)
- **Visualización**: Grafana (dashboard incluido)

## Instalación

Requisitos: PHP 8.2+, Composer, Node.js.

```bash
# Clonar el repositorio
git clone https://github.com/tu-usuario/agape.git
cd agape

# Instalar dependencias de PHP y JS
composer install
npm install

# Copiar y configurar el entorno
cp .env.example .env
php artisan key:generate
```

Configurá la base de datos en `.env`. La aplicación se desarrolló pensando en MySQL para producción:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agape_jeans
DB_USERNAME=root
DB_PASSWORD=
```

> **Nota**: las tablas de negocio (`marcas`, `descripciones`, `ventas`, `ventas_diarias`, `compras`) no cuentan con migraciones; se crearon directamente en la base de datos. Su estructura está reflejada en los modelos y controladores. Las migraciones existentes solo cubren usuarios, caché, colas y `weather_data`.

```bash
# Ejecutar migraciones (usuarios, caché, colas, clima)
php artisan migrate

# Compilar assets
npm run build          # producción
npm run dev            # desarrollo (Vite)

# Levantar el servidor
php artisan serve
```

El panel queda disponible en `http://localhost:8000/admin`. El primer usuario administrador debe crearse mediante el registro de Backpack (`/admin/register`).

### Desarrollo

El proyecto incluye un script que levanta todos los servicios necesarios en simultáneo (servidor PHP, cola de trabajos, logs y Vite):

```bash
composer run dev
```

## Testing

Los tests usan SQLite en memoria (ver `phpunit.xml`):

```bash
composer test
# o
php artisan test
```

## Formato de código

El proyecto usa **Laravel Pint** para el estilo de código:

```bash
./vendor/bin/pint
```

## Estructura del proyecto

```
app/
├── Console/Commands/
│   ├── CalcularVentaDiaria.php   # Consolida ventas del día
│   └── ImportarClima.php         # Importa clima de Open-Meteo
├── Http/Controllers/Admin/       # Controladores CRUD de Backpack
└── Models/                       # Modelos Eloquent
routes/
├── web.php                       # Ruta pública (página de bienvenida)
├── console.php                   # Tareas programadas (venta diaria a las 21:00)
└── backpack/custom.php           # Rutas CRUD del panel
agape_dashboard.json              # Dashboard de Grafana importable
```

## Licencia

Proyecto de código abierto bajo la [licencia MIT](https://opensource.org/licenses/MIT).
