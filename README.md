# MarkTech

E-commerce de componentes de PC construido como proyecto de portfolio: catálogo real, carrito, checkout con pagos reales en modo test (Stripe), panel de administración, y un asistente de IA que responde en base al catálogo real.

**Demo en vivo:** [marktech.marcosquintana.dev](https://marktech.marcosquintana.dev)

> Es un proyecto de portfolio. Los pagos se procesan con las claves de **test** de Stripe — no se cobra dinero real.

## Features

- **Catálogo** con búsqueda por nombre, filtro por categoría y paginación.
- **Armador de PC**: sugiere una configuración según el presupuesto que ingresa el usuario.
- **Carrito** basado en sesión (sin tabla en base de datos).
- **Checkout en 4 pasos** (productos → datos de contacto → método de envío → confirmación) con:
  - Costo de envío real (tarifa fija a domicilio, gratis en retiro).
  - Cupones de descuento (porcentaje o monto fijo, con vencimiento y límite de usos).
  - Pago con **Stripe Checkout**, con tarjeta guardada para compras futuras (`setup_future_usage`).
- **Panel de administración** (Filament): productos, categorías, pedidos, cupones y moderación de reseñas.
- **Reseñas y calificación promedio** por producto (un usuario, una reseña por producto).
- **Asistente de IA ("Techsito")** vía Google Gemini, con function-calling contra el catálogo real (no inventa productos).
- **Emails transaccionales reales** (reset de contraseña, etc.) vía Mailgun.
- **SEO básico**: meta tags Open Graph/Twitter, `sitemap.xml` dinámico, `robots.txt`.
- Páginas de Términos y Privacidad.

## Stack

| Capa | Tecnología |
|---|---|
| Backend | Laravel 13 (PHP 8.4) |
| Interactividad | Livewire 4 (single-file components) |
| Admin | Filament 5 |
| Pagos | Stripe Checkout + Stripe PHP SDK |
| Email | Mailgun (vía `symfony/mailgun-mailer`) |
| IA | Google Gemini (`gemini-flash-lite-latest`) |
| Base de datos | SQLite |
| Frontend | Blade + Tailwind CSS + Alpine (bundlado por Livewire) |
| Hosting | Railway (Docker) + Cloudflare DNS |

## Decisiones de arquitectura

- **SQLite en producción**: para la escala de un proyecto de portfolio evita levantar un servidor de base de datos aparte. No es la elección para un negocio real con escritura concurrente alta — en ese caso iría Postgres + una cola separada (Redis/database) y cache aparte.
- **Carrito en sesión, no en base de datos**: no hay necesidad de persistir carritos entre dispositivos para este alcance; simplifica el modelo y evita limpiar carritos abandonados.
- **Livewire single-file components** (`resources/views/components/⚡*.blade.php`) para el wizard de checkout y el asistente de IA: mantiene la clase PHP y el template juntos para flujos de UI con bastante estado (pasos, cupón, validaciones) sin necesitar una SPA.
- **Cupones vía Stripe Coupons ad-hoc**: en vez de manejar el descuento matemáticamente en los line items, se crea un `Coupon` de Stripe al vuelo (`amount_off`, `duration: once`) y se referencia en la Checkout Session — así el desglose que ve el usuario en Stripe coincide exactamente con el del wizard.
- **`Password::sendResetLink` y notificaciones nativas de Laravel** en vez de mailables custom, para aprovechar el manejo de expiración/token ya probado del framework.

## Setup local

Requisitos: PHP 8.4+, Composer, Node 18+, npm/pnpm.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build   # o `npm run dev` en una terminal aparte
php artisan serve
```

Usuarios de prueba creados por el seeder: `test@example.com` y `admin@example.com` (admin, con acceso a `/admin`), contraseña `password`.

### Variables de entorno necesarias

| Variable | Para qué |
|---|---|
| `STRIPE_KEY` / `STRIPE_SECRET` | Pagos (claves de **test** desde el dashboard de Stripe) |
| `STRIPE_WEBHOOK_SECRET` | Verificar el webhook `checkout.session.completed` |
| `GEMINI_API_KEY` | Asistente de IA (Google AI Studio, tiene tier gratuito) |
| `MAILGUN_DOMAIN` / `MAILGUN_SECRET` | Envío de emails reales (opcional; sin esto cae a `MAIL_MAILER=log`) |

Sin Stripe/Gemini/Mailgun configurados el sitio funciona igual (catálogo, carrito, admin), pero el pago, el asistente y el email de reset de contraseña no van a completar su flujo.

## Tests

```bash
php artisan test
```

57 tests (Feature + Unit) cubriendo: cálculo de envío y descuentos (`OrderService`), validación de cupones (`Coupon`), el wizard de checkout como componente Livewire (pasos, cupón inválido/válido), reseñas (posteo, duplicados, promedio), búsqueda/filtro del catálogo, sitemap y páginas legales.

No hay tests que golpeen la API real de Stripe (el `pay()` del checkout se verificó manualmente en navegador) — mockear el `StripeClient` es la mejora obvia si esto creciera.

## Deploy

- **App**: Railway, build con `Dockerfile` (PHP 8.4-cli + Node para compilar assets), `docker-entrypoint.sh` corre migraciones y seed en cada boot (idempotente) antes de levantar `php artisan serve`.
- **DNS**: Cloudflare, dominio propio apuntando al dominio custom de Railway.
- **Deploy manual**: `railway up --service marktech` desde la raíz del proyecto (requiere `railway login` o `RAILWAY_TOKEN`).

## Qué le falta para ser un e-commerce real (no solo demo)

- Tests que mockeen Stripe en vez de depender de verificación manual.
- Postgres + colas/cache separados del proceso web si hubiera tráfico real.
- Wishlist, múltiples imágenes por producto, historial de "vistos recientemente".
- CI (correr `php artisan test` y `pint --test` en cada push).
