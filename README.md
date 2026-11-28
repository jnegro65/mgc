# MGC Seguros — Sistema de Gestión de Cartera

Sistema web desarrollado en **Laravel + MySQL + Tailwind CSS** para la gestión integral de la cartera de seguros de **Marcelo G. Chuchuy — Asesor Productor de Seguros (M.P. 102155)**.

## Módulos principales

- **Panel de Control (`/`)**: KPIs en tiempo real (pólizas consolidadas, vigentes al día, por vencer ≤30 días, vencidas/error de fecha, clientes sin cobertura y saldo informado), estado operativo, producción por vendedor, distribución por ramo y alertas prioritarias.
- **Pólizas (`/polizas`)**: Maestro consolidado con búsqueda, filtros por situación/vendedor/ramo, alta, edición, borrado y renovación rápida (+1 año).
- **Clientes (`/clientes`)**: Base maestra de clientes con estado automático, ficha individual con pólizas asociadas y acceso directo a WhatsApp/Email.
- **Vendedores (`/vendedores`)**: Gestión de productores/vendedores con métricas automáticas de cartera y esquema de comisiones.
- **Auditoría de Datos (`/auditoria`)**: Detección automática de campos faltantes o inconsistencias de fechas.
- **Recordatorios (`/recordatorios`)**: Mensajes rápidos por WhatsApp y agenda de recordatorios preparada para la Etapa 2 (envíos automáticos por Email y WhatsApp).

## Instalación local (Laragon / PHP 8.3+ / MySQL 8)

```bash
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
```

Configurar la base de datos en `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mgc
DB_USERNAME=root
DB_PASSWORD=
```

Ejecutar migraciones y carga inicial de cartera:

```bash
php artisan migrate --seed
```

Ejecutar pruebas:

```bash
php artisan test
```
