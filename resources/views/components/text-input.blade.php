@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-white/5 border border-white/15 text-white placeholder-white/30 rounded-xl shadow-inner focus:border-fuchsia-400 focus:ring-fuchsia-400/50 focus:bg-white/10 transition']) }}>
