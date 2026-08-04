<x-shop-layout title="Política de privacidad" :description="'Política de privacidad de '.config('app.name').'.'">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h1 class="text-3xl font-extrabold bg-gradient-to-r from-fuchsia-400 to-cyan-300 bg-clip-text text-transparent">Política de privacidad</h1>
        <p class="mt-2 text-white/40 text-sm">Última actualización: {{ now()->translatedFormat('d \d\e F \d\e Y') }}</p>

        <div class="mt-8 space-y-6 text-white/70 leading-relaxed">
            <section>
                <h2 class="text-lg font-semibold text-white mb-2">1. Qué datos recopilamos</h2>
                <p>Al registrarte guardamos tu nombre y email. Al completar un checkout guardamos nombre de contacto, teléfono y dirección de envío que ingreses. Los datos de tarjeta nunca pasan por nuestros servidores: se ingresan directamente en el checkout hosteado de Stripe.</p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-white mb-2">2. Cómo usamos tus datos</h2>
                <p>Usamos tu email para enviarte confirmaciones de pedido y, si lo solicitás, un link de recuperación de contraseña vía Mailgun. No compartimos ni vendemos tus datos a terceros.</p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-white mb-2">3. Pagos con Stripe</h2>
                <p>Los pagos se procesan mediante Stripe, que puede guardar un método de pago asociado a tu cuenta (tarjeta tokenizada) para que no tengas que reingresarla en compras futuras. Podés eliminar tus métodos de pago guardados desde tu perfil en cualquier momento.</p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-white mb-2">4. Asistente de IA</h2>
                <p>Las preguntas que le hacés al asistente ("Techsito") se envían a la API de Google Gemini para generar una respuesta basada en el catálogo real de productos. No se envía información personal identificable en esas consultas.</p>
            </section>
            <section>
                <h2 class="text-lg font-semibold text-white mb-2">5. Tus derechos</h2>
                <p>Podés editar o eliminar tu cuenta y tus datos desde la sección de perfil. Al eliminar tu cuenta se elimina también tu información personal asociada.</p>
            </section>
        </div>

        <a href="{{ route('products.index') }}" class="mt-10 inline-block text-cyan-300 hover:text-fuchsia-300 transition">&larr; Volver al catálogo</a>
    </div>
</x-shop-layout>
