<?php

use App\Models\Category;
use App\Models\Product;
use App\Support\Cart;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('components.shop-layout', ['title' => 'Armar mi PC'])] class extends Component
{
    private const BUILD_ORDER = [
        'procesadores',
        'placas-madre',
        'tarjetas-graficas',
        'memoria-ram',
        'almacenamiento',
        'fuentes-de-poder',
        'gabinetes',
        'refrigeracion',
    ];

    private const BUDGET_WEIGHTS = [
        'procesadores' => 0.20,
        'placas-madre' => 0.12,
        'tarjetas-graficas' => 0.28,
        'memoria-ram' => 0.08,
        'almacenamiento' => 0.10,
        'fuentes-de-poder' => 0.08,
        'gabinetes' => 0.08,
        'refrigeracion' => 0.06,
    ];

    /** @var array<int, int|null> category_id => product_id */
    public array $selected = [];

    public ?float $budget = null;

    public function categories()
    {
        return Category::whereIn('slug', self::BUILD_ORDER)
            ->with(['products' => fn ($query) => $query->active()->where('stock', '>', 0)->orderBy('price')])
            ->get()
            ->sortBy(fn (Category $category) => array_search($category->slug, self::BUILD_ORDER))
            ->values();
    }

    public function selectedProducts()
    {
        $ids = array_filter($this->selected);

        if (empty($ids)) {
            return collect();
        }

        return Product::whereIn('id', $ids)->get()->keyBy('id');
    }

    public function total(): float
    {
        return (float) $this->selectedProducts()->sum('price');
    }

    public function remaining(): ?float
    {
        if (! $this->budget) {
            return null;
        }

        return $this->budget - $this->total();
    }

    public function autoBuild(): void
    {
        if (! $this->budget || $this->budget <= 0) {
            return;
        }

        foreach (self::BUDGET_WEIGHTS as $slug => $weight) {
            $category = Category::where('slug', $slug)->first();

            if (! $category) {
                continue;
            }

            $allocated = $this->budget * $weight;

            $product = Product::where('category_id', $category->id)
                ->active()
                ->where('stock', '>', 0)
                ->where('price', '<=', $allocated)
                ->orderByDesc('price')
                ->first();

            $product ??= Product::where('category_id', $category->id)
                ->active()
                ->where('stock', '>', 0)
                ->orderBy('price')
                ->first();

            if ($product) {
                $this->selected[$category->id] = $product->id;
            }
        }
    }

    public function clearBuild(): void
    {
        $this->selected = [];
        $this->budget = null;
    }

    public function addAllToCart()
    {
        $ids = array_filter($this->selected);

        if (empty($ids)) {
            session()->flash('error', 'Elegí al menos un componente antes de agregar al carrito.');

            return;
        }

        $cart = app(Cart::class);

        foreach ($ids as $productId) {
            $cart->add((int) $productId, 1);
        }

        return redirect()->route('cart.index')->with('status', 'Agregamos tu build al carrito.');
    }
};
?>

<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Armar mi PC</h2>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-5 mb-8 flex flex-col sm:flex-row sm:items-end gap-4 shadow-[0_0_40px_-15px_rgba(217,70,239,0.3)]">
            <div class="flex-1">
                <label class="block text-sm text-fuchsia-200 font-semibold mb-1">Tu presupuesto (USD)</label>
                <input type="number" wire:model.live.debounce.400ms="budget" min="0" step="10" placeholder="Ej: 1200"
                       class="w-full sm:w-64 rounded-xl bg-white/5 border-white/15 text-white shadow-inner focus:border-fuchsia-400 focus:ring-fuchsia-400/50">
            </div>
            <button wire:click="autoBuild" type="button"
                    class="px-5 py-2.5 rounded-full bg-gradient-to-r from-fuchsia-600 to-cyan-500 text-white font-bold shadow-[0_0_20px_rgba(217,70,239,0.5)] hover:shadow-[0_0_35px_rgba(217,70,239,0.8)] hover:scale-105 transition disabled:opacity-40 disabled:pointer-events-none disabled:shadow-none disabled:hover:scale-100"
                    @disabled(! $budget)>
                Armar según mi presupuesto
            </button>
            <button wire:click="clearBuild" type="button" class="px-5 py-2.5 rounded-full border border-white/20 text-white/80 hover:border-cyan-400/60 hover:bg-white/5 transition">
                Limpiar
            </button>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-4">
                @foreach ($this->categories() as $category)
                    <div wire:key="category-{{ $category->id }}" class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-4">
                        <label class="block text-sm font-semibold text-fuchsia-200 mb-2">{{ $category->name }}</label>

                        @if ($category->products->isEmpty())
                            <p class="text-sm text-white/40">Sin stock disponible en esta categoría.</p>
                        @else
                            <select wire:model.live="selected.{{ $category->id }}"
                                    wire:key="select-{{ $category->id }}-{{ $this->selected[$category->id] ?? '' }}"
                                    class="w-full rounded-xl bg-white/5 border-white/15 text-white shadow-inner focus:border-fuchsia-400 focus:ring-fuchsia-400/50">
                                <option class="bg-[#170d29]" value="" @selected(empty($this->selected[$category->id]))>Sin seleccionar</option>
                                @foreach ($category->products as $product)
                                    <option class="bg-[#170d29]" value="{{ $product->id }}" @selected(($this->selected[$category->id] ?? null) == $product->id)>{{ $product->name }} &mdash; ${{ number_format($product->price, 2) }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white/5 backdrop-blur-xl border border-fuchsia-400/30 rounded-2xl p-5 sticky top-24 shadow-[0_0_40px_-10px_rgba(217,70,239,0.4)]">
                    <h3 class="font-bold text-white mb-4 text-lg">Tu build</h3>

                    @php $selectedProducts = $this->selectedProducts(); @endphp

                    @if ($selectedProducts->isEmpty())
                        <p class="text-sm text-white/40">Todavía no elegiste componentes.</p>
                    @else
                        <div class="space-y-2 mb-4">
                            @foreach ($selectedProducts as $product)
                                <div class="flex justify-between text-sm text-white/80">
                                    <span class="truncate pr-2">{{ $product->name }}</span>
                                    <span class="shrink-0">${{ number_format($product->price, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="border-t border-white/10 pt-4 flex justify-between font-bold text-white">
                        <span>Total</span>
                        <span class="bg-gradient-to-r from-fuchsia-400 to-cyan-300 bg-clip-text text-transparent">${{ number_format($this->total(), 2) }}</span>
                    </div>

                    @if (! is_null($this->remaining()))
                        <p @class([
                            'mt-2 text-sm',
                            'text-cyan-300' => $this->remaining() >= 0,
                            'text-pink-400' => $this->remaining() < 0,
                        ])>
                            @if ($this->remaining() >= 0)
                                Te quedan ${{ number_format($this->remaining(), 2) }} de tu presupuesto.
                            @else
                                Te pasaste por ${{ number_format(abs($this->remaining()), 2) }}.
                            @endif
                        </p>
                    @endif

                    <button wire:click="addAllToCart" type="button"
                            class="mt-5 w-full px-5 py-2.5 rounded-full bg-gradient-to-r from-fuchsia-600 to-cyan-500 text-white font-bold shadow-[0_0_20px_rgba(217,70,239,0.5)] hover:shadow-[0_0_35px_rgba(217,70,239,0.8)] hover:scale-105 transition disabled:opacity-40 disabled:pointer-events-none disabled:shadow-none disabled:hover:scale-100"
                            @disabled($selectedProducts->isEmpty())>
                        Agregar build al carrito
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
