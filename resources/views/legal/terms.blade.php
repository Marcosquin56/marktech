<x-shop-layout title="Términos y condiciones" :description="'Términos y condiciones de uso de '.config('app.name').'.'">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h1 class="text-3xl font-extrabold bg-gradient-to-r from-fuchsia-400 to-cyan-300 bg-clip-text text-transparent">Términos y condiciones</h1>
        <p class="mt-2 text-white/40 text-sm">Última actualización: {{ now()->translatedFormat('d \d\e F \d\e Y') }}</p>

        <div class="mt-8 space-y-6 text-white/70 leading-relaxed">
            <section>
                <h2 class="text-lg font-semibold text-white mb-2">1. Sobre este sitio</h2>
                <p>{{ config('app.name') }} es un proyecto de portfolio desarrollado con fines demostrativos. El catálogo, los precios y el stock son datos de ejemplo. Los pagos se procesan a través de Stripe en modo de prueba: no se realiza ningún cobro real.</p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-white mb-2">2. Cuentas de usuario</h2>
                <p>Para comprar o dejar reseñas es necesario registrarse con un email válido. Sos responsable de mantener la confidencialidad de tu contraseña y de toda actividad realizada desde tu cuenta.</p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-white mb-2">3. Pedidos y pagos</h2>
                <p>Todos los pagos se procesan mediante Stripe en modo de prueba (test mode). No se debe ingresar información de tarjetas reales. Los pedidos generados no constituyen una compra real ni generan obligación de entrega física.</p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-white mb-2">4. Reseñas de productos</h2>
                <p>Los usuarios autenticados pueden dejar una calificación y comentario por producto. Nos reservamos el derecho de eliminar contenido ofensivo, spam o que no corresponda a una experiencia genuina.</p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-white mb-2">5. Cupones de descuento</h2>
                <p>Los cupones publicados son de uso demostrativo, pueden tener fecha de vencimiento o límite de usos, y su disponibilidad no está garantizada.</p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-white mb-2">6. Contacto</h2>
                <p>Ante cualquier consulta sobre este proyecto podés escribir por WhatsApp desde el botón flotante o a través del formulario de contacto del portfolio.</p>
            </section>
        </div>

        <a href="{{ route('products.index') }}" class="mt-10 inline-block text-cyan-300 hover:text-fuchsia-300 transition">&larr; Volver al catálogo</a>
    </div>
</x-shop-layout>
