<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Botiquín | Itinerario Inteligente</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style> 
        body { font-family: 'Plus Jakarta Sans', sans-serif; } 
        .form-animate { transition: all 0.3s ease-in-out; }
    </style>
</head>
<body class="bg-[#f8fafc] min-h-screen pb-20">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 md:pt-12">
        
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8 md:mb-12">
            <div class="text-center md:text-left">
                <span class="text-blue-600 font-black text-[10px] md:text-xs uppercase tracking-[0.3em] mb-2 block">Control de Inventario</span>
                <h1 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tight">Mi Itinerario Médico</h1>
            </div>

            <div class="flex flex-col sm:flex-row flex-1 max-w-2xl gap-3">
                <form action="{{ route('medications.index') }}" method="GET" class="flex-1 flex gap-2">
                    <div class="relative flex-1">
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Buscar medicina..." 
                            class="block w-full pl-5 pr-3 py-3 md:py-3.5 border-none rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-blue-500 transition-all font-medium text-sm">
                    </div>
                    <button type="submit" class="bg-slate-900 text-white px-5 md:px-8 py-3 rounded-2xl font-bold hover:bg-slate-800 transition shadow-lg shadow-slate-200 text-sm">
                        Filtrar
                    </button>
                </form>
                <a href="{{ route('medications.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-2xl font-bold shadow-xl shadow-blue-200 hover:bg-blue-700 transition flex items-center justify-center text-sm">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Nuevo
                </a>
            </div>
        </div>

        <div class="hidden md:block bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest">Medicamento</th>
                        <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest text-center">Disponibilidad</th>
                        <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest">Lotes Vigentes</th>
                        <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-widest text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($medications as $med)
                    @php 
                        $totalReal = $med->batches_sum_quantity ?? 0; 
                        $isAgotado = $totalReal <= 0;
                    @endphp
                    <tr class="transition-all {{ $isAgotado ? 'bg-slate-50 opacity-60 grayscale-[0.5]' : 'hover:bg-slate-50/50' }}">
                        <td class="px-8 py-8 align-top">
                            <div class="mb-4">
                                @if($isAgotado) <span class="bg-red-100 text-red-600 text-[9px] font-black px-2 py-0.5 rounded uppercase mb-2 inline-block">Agotado</span> @endif
                                <h3 class="text-2xl font-extrabold text-slate-800 leading-none">{{ $med->name }}</h3>
                                <p class="text-xs font-semibold text-slate-400 mt-2 uppercase tracking-tight italic">{{ $med->purpose }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-xl text-[10px] font-black border border-blue-100 uppercase italic">{{ $med->frequency }}</span>
                                <span class="text-[10px] font-bold text-slate-300 uppercase italic">/ {{ $med->duration }}</span>
                            </div>
                        </td>

                        <td class="px-8 py-8 align-top text-center">
                            <div class="inline-block p-6 rounded-3xl {{ $isAgotado ? 'bg-red-50 ring-1 ring-red-100' : 'bg-slate-50' }} min-w-[120px]">
                                <span class="block text-4xl font-black {{ $isAgotado ? 'text-red-500' : 'text-slate-800' }} tracking-tighter">{{ $totalReal }}</span>
                                <span class="text-[10px] font-black text-slate-400 uppercase mt-2 block italic">{{ $med->unit }}</span>
                            </div>
                        </td>

                        <td class="px-8 py-8 align-top w-1/3">
                            <div class="space-y-3">
                                @foreach($med->batches as $batch)
                                    @if($batch->quantity > 0)
                                    <div class="p-4 rounded-2xl border {{ $batch->is_expired ? 'bg-red-50 border-red-100' : 'bg-white border-slate-100 shadow-sm' }}">
                                        <div class="flex justify-between items-center">
                                            <div class="text-[10px]">
                                                <span class="font-black text-slate-300 uppercase block mb-1">Cód: {{ $batch->batch_number }}</span>
                                                <span class="font-bold {{ $batch->is_expired ? 'text-red-600' : 'text-slate-700' }}">Vence: {{ $batch->expiration_date->format('d/m/Y') }}</span>
                                            </div>
                                            <div class="flex items-center gap-4">
                                                <span class="text-lg font-black text-slate-800 italic">{{ $batch->quantity }}</span>
                                                @if(!$batch->is_expired)
                                                    <form action="{{ route('batches.consume', $batch->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="bg-green-500 text-white p-2 rounded-xl hover:scale-110 transition active:scale-95 shadow-md shadow-green-100">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24 font-bold"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M20 12H4"></path></svg>
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-[9px] bg-red-600 text-white px-3 py-1 rounded font-black uppercase">Botar</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                        </td>

                        <td class="px-8 py-8 align-top text-right">
                            <div class="flex flex-col items-end gap-3">
                                <a href="{{ route('medications.edit', $med->id) }}" class="flex items-center gap-2 bg-white ring-1 ring-slate-200 px-4 py-2 rounded-xl text-[10px] font-black text-slate-500 uppercase hover:bg-slate-800 hover:text-white transition-all shadow-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    Editar
                                </a>
                                <button onclick="toggleForm('form-{{ $med->id }}')" 
                                    class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all 
                                    {{ $isAgotado ? 'bg-green-600 text-white shadow-lg shadow-green-200 animate-pulse' : 'bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white shadow-sm' }}">
                                    {{ $isAgotado ? 'Reabastecer' : '+ Suministro' }}
                                </button>
                            </div>

                            <div id="form-{{ $med->id }}" class="hidden mt-6 p-6 bg-slate-100 rounded-[2rem] border border-slate-200 text-left shadow-inner">
                                <form action="{{ route('medications.addBatch', $med->id) }}" method="POST" class="space-y-4">
                                    @csrf
                                    <input type="number" name="quantity" placeholder="Cantidad" class="w-full text-sm p-3 rounded-2xl border-none shadow-sm focus:ring-2 focus:ring-blue-500" required>
                                    <input type="date" name="expiration_date" class="w-full text-sm p-3 rounded-2xl border-none shadow-sm focus:ring-2 focus:ring-blue-500 font-bold uppercase" required>
                                    <button class="w-full bg-slate-900 text-white text-[10px] font-black py-3 rounded-2xl uppercase tracking-widest">Confirmar Entrada</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="py-20 text-center text-slate-400 uppercase font-black text-xs italic tracking-widest">Sin resultados</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="block md:hidden space-y-4">
            @forelse($medications as $med)
            @php 
                $totalReal = $med->batches_sum_quantity ?? 0; 
                $isAgotado = $totalReal <= 0;
            @endphp
            <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 p-6 {{ $isAgotado ? 'opacity-60 grayscale-[0.5]' : '' }}">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex-1">
                        @if($isAgotado) <span class="bg-red-100 text-red-600 text-[8px] font-black px-2 py-0.5 rounded uppercase mb-1 inline-block">Agotado</span> @endif
                        <h3 class="text-xl font-extrabold text-slate-800 tracking-tight">{{ $med->name }}</h3>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tight mt-1">{{ $med->purpose }}</p>
                    </div>
                    <div class="bg-slate-50 px-4 py-2 rounded-2xl text-center min-w-[75px] border border-slate-100">
                        <span class="block text-2xl font-black {{ $isAgotado ? 'text-red-500' : 'text-slate-800' }} leading-none">{{ $totalReal }}</span>
                        <span class="text-[8px] font-black text-slate-400 uppercase">{{ $med->unit }}</span>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2 mb-6">
                    <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-lg text-[9px] font-black uppercase italic">{{ $med->frequency }}</span>
                    <span class="text-[9px] font-bold text-slate-300 uppercase italic self-center">/ {{ $med->duration }}</span>
                </div>

                <div class="space-y-2 mb-6">
                    @foreach($med->batches as $batch)
                        @if($batch->quantity > 0)
                        <div class="flex items-center justify-between bg-slate-50/50 p-3 rounded-xl border border-slate-100 shadow-sm">
                            <div class="text-[10px]">
                                <span class="font-bold text-slate-600 block leading-tight">Vence: {{ $batch->expiration_date->format('d/m/y') }}</span>
                                <span class="text-[8px] text-slate-300 font-mono">Lote: {{ $batch->batch_number }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="font-black text-slate-800 text-base">{{ $batch->quantity }}</span>
                                @if(!$batch->is_expired)
                                    <form action="{{ route('batches.consume', $batch->id) }}" method="POST">
                                        @csrf
                                        <button class="bg-green-500 text-white p-2 rounded-xl active:scale-90 transition shadow-md shadow-green-100">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24 font-bold"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M20 12H4"></path></svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('medications.edit', $med->id) }}" class="flex justify-center items-center py-3 bg-white border border-slate-200 rounded-xl text-[10px] font-black text-slate-500 uppercase">Editar</a>
                    <button onclick="toggleForm('form-mobile-{{ $med->id }}')" 
                        class="py-3 rounded-xl text-[10px] font-black uppercase transition-all
                        {{ $isAgotado ? 'bg-green-600 text-white shadow-lg shadow-green-200' : 'bg-blue-600 text-white shadow-lg shadow-blue-100' }}">
                        {{ $isAgotado ? 'Reabastecer' : '+ Suministro' }}
                    </button>
                </div>

                <div id="form-mobile-{{ $med->id }}" class="hidden mt-4 p-4 bg-slate-100 rounded-2xl space-y-3">
                    <form action="{{ route('medications.addBatch', $med->id) }}" method="POST" class="space-y-3">
                        @csrf
                        <input type="number" name="quantity" placeholder="Cantidad" class="w-full text-xs p-3 rounded-xl border-none shadow-sm font-bold" required>
                        <input type="date" name="expiration_date" class="w-full text-xs p-3 rounded-xl border-none shadow-sm font-bold uppercase" required>
                        <button class="w-full bg-slate-900 text-white text-[10px] font-black py-3 rounded-xl uppercase">Confirmar Entrada</button>
                    </form>
                </div>
            </div>
            @empty
            <div class="py-20 text-center text-slate-300 font-black uppercase text-xs tracking-widest italic">Vacío</div>
            @endforelse
        </div>

        <div class="mt-12 flex justify-center">
            {{ $medications->appends(['search' => $search])->links() }}
        </div>
    </div>

    <script>
        function toggleForm(id) {
            const el = document.getElementById(id);
            el.classList.toggle('hidden');
        }
    </script>
</body>
</html>