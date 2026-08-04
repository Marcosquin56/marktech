<?php

use App\Services\AssistantService;
use Livewire\Component;

new class extends Component
{
    /** @var array<int, array{role: string, text: string}> */
    public array $messages = [];

    public string $input = '';

    public bool $open = false;

    public bool $thinking = false;

    public function toggle(): void
    {
        $this->open = ! $this->open;
    }

    public function send(): void
    {
        $text = trim($this->input);

        if ($text === '') {
            return;
        }

        $this->messages[] = ['role' => 'user', 'text' => $text];
        $this->input = '';
        $this->thinking = true;

        $history = collect($this->messages)
            ->map(fn (array $message) => [
                'role' => $message['role'] === 'user' ? 'user' : 'model',
                'parts' => [['text' => $message['text']]],
            ])
            ->all();

        $reply = app(AssistantService::class)->reply($history);

        $this->messages[] = ['role' => 'model', 'text' => $reply];
        $this->thinking = false;
    }
};
?>

<div class="fixed bottom-5 right-5 z-50">
    @if ($open)
        <div class="mb-3 w-80 sm:w-96 h-[28rem] bg-[#120a1f]/95 backdrop-blur-xl border border-fuchsia-500/30 rounded-2xl shadow-[0_0_50px_-5px_rgba(217,70,239,0.5)] flex flex-col overflow-hidden">
            <div class="bg-gradient-to-r from-fuchsia-600/20 to-cyan-500/20 border-b border-white/10 px-4 py-3 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-gradient-to-br from-fuchsia-600 to-cyan-500 flex items-center justify-center text-sm">🤖</span>
                    <div>
                        <p class="text-sm font-bold text-white">Techsito</p>
                        <p class="text-xs text-white/40">Preguntame sobre productos o presupuestos</p>
                    </div>
                </div>
                <button wire:click="toggle" type="button" class="text-white/50 hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-4 py-3 space-y-3" id="ai-assistant-messages">
                @if (empty($messages))
                    <div class="bg-white/5 border border-white/10 text-white/80 text-sm rounded-2xl px-3 py-2 max-w-[85%]">
                        ¡Hola! Soy Techsito. Preguntame sobre componentes ("¿tenés placas para AM5?", "recomendame una GPU de hasta $300") o pedime ayuda para armar tu PC.
                    </div>
                @endif

                @foreach ($messages as $message)
                    <div @class([
                        'text-sm rounded-2xl px-3 py-2 max-w-[85%] whitespace-pre-line',
                        'bg-gradient-to-r from-fuchsia-600 to-cyan-500 text-white font-medium ml-auto shadow-[0_0_15px_rgba(217,70,239,0.4)]' => $message['role'] === 'user',
                        'bg-white/5 border border-white/10 text-white/80' => $message['role'] !== 'user',
                    ])>
                        {{ $message['text'] }}
                    </div>
                @endforeach

                @if ($thinking)
                    <div class="bg-white/5 border border-white/10 text-white/40 text-sm rounded-2xl px-3 py-2 max-w-[85%]">
                        Escribiendo...
                    </div>
                @endif
            </div>

            <form wire:submit="send" class="border-t border-white/10 p-3 flex gap-2">
                <input type="text" wire:model="input" placeholder="Escribí tu consulta..."
                       class="flex-1 rounded-full bg-white/5 border-white/15 text-white text-sm shadow-inner focus:border-fuchsia-400 focus:ring-fuchsia-400/50"
                       @if($thinking) disabled @endif>
                <button type="submit"
                        class="w-10 h-10 shrink-0 rounded-full bg-gradient-to-r from-fuchsia-600 to-cyan-500 text-white shadow-[0_0_15px_rgba(217,70,239,0.5)] hover:shadow-[0_0_25px_rgba(217,70,239,0.8)] transition disabled:opacity-50 flex items-center justify-center"
                        @if($thinking) disabled @endif>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5M5 12l7-7 7 7" />
                    </svg>
                </button>
            </form>
        </div>
    @endif

    <button wire:click="toggle" type="button"
            class="w-16 h-16 rounded-full bg-gradient-to-br from-fuchsia-600 to-cyan-500 text-white shadow-[0_0_30px_rgba(217,70,239,0.6)] hover:shadow-[0_0_45px_rgba(217,70,239,0.9)] hover:scale-105 transition flex items-center justify-center">
        @if ($open)
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        @else
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8-1.5 0-2.91-.32-4.14-.9L3 20l1.05-3.16C3.38 15.5 3 13.8 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
        @endif
    </button>
</div>
