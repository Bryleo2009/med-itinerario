<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($medication) ? 'Editar' : 'Nuevo' }} Medicamento</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-[#f8fafc] min-h-screen flex flex-col items-center p-4 md:p-10">

    <div class="max-w-2xl w-full">
        <a href="{{ route('medications.index') }}" class="inline-flex items-center text-[10px] font-black text-slate-400 hover:text-blue-600 mb-6 tracking-[0.2em] transition-all group">
            <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24 font-bold"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
            VOLVER AL ITINERARIO
        </a>

        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/60 overflow-hidden border border-white">
            
            <div class="{{ isset($medication) ? 'bg-slate-900' : 'bg-blue-600' }} p-8 md:p-12 text-white relative">
                <div class="relative z-10 text-center md:text-left">
                    <h2 class="text-3xl md:text-4xl font-black tracking-tighter leading-none">
                        {{ isset($medication) ? 'Editar Ficha' : 'Nueva Medicina' }}
                    </h2>
                    <p class="text-blue-100/70 text-[10px] md:text-xs font-bold mt-3 uppercase tracking-[0.2em]">
                        {{ isset($medication) ? 'Modificando: ' . $medication->name : 'Registro de tratamiento e inventario' }}
                    </p>
                </div>
            </div>

            <form action="{{ isset($medication) ? route('medications.update', $medication->id) : route('medications.store') }}" 
                  method="POST" class="p-6 md:p-12 space-y-10">
                @csrf
                @if(isset($medication)) @method('PUT') @endif

                <div class="space-y-6">
                    <div class="flex items-center gap-3 border-b border-slate-50 pb-4">
                        <span class="w-1.5 h-5 bg-blue-500 rounded-full"></span>
                        <h3 class="font-black text-slate-800 uppercase tracking-widest text-[11px]">Parámetros Médicos</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-1 tracking-widest italic">Nombre Comercial</label>
                            <input type="text" name="name" value="{{ $medication->name ?? old('name') }}" placeholder="Ej. Panadol Forte" required
                                class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-700">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-1 tracking-widest italic">¿Para qué sirve?</label>
                            <input type="text" name="purpose" value="{{ $medication->purpose ?? old('purpose') }}" placeholder="Ej. Migrañas o Fiebre" required
                                class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-700">
                        </div>

                        <div class="grid grid-cols-2 md:col-span-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-1 tracking-widest italic">Frecuencia</label>
                                <input list="frecuencias" name="frequency" value="{{ $medication->frequency ?? old('frequency') }}" placeholder="8h" required
                                    class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-700">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-1 tracking-widest italic">Duración</label>
                                <input type="text" name="duration" value="{{ $medication->duration ?? old('duration') }}" placeholder="3 días" required
                                    class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-700">
                            </div>
                        </div>
                    </div>
                </div>

                @if(!isset($medication))
                <div class="bg-slate-50 p-6 md:p-8 rounded-[2rem] border-2 border-dashed border-slate-200">
                    <h3 class="font-black text-slate-800 uppercase tracking-widest text-[11px] mb-6 flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24 font-bold"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        Primer Suministro
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-[9px] font-black text-slate-400 uppercase mb-2 ml-1 italic">Unidad</label>
                            <input list="unidades" name="unit" placeholder="Tabletas" required
                                class="w-full bg-white border-none rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 shadow-sm font-bold text-xs uppercase">
                        </div>
                        <div>
                            <label class="block text-[9px] font-black text-slate-400 uppercase mb-2 ml-1 italic">Cantidad</label>
                            <input type="number" name="quantity" placeholder="0" min="1" required
                                class="w-full bg-white border-none rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 shadow-sm font-bold text-sm text-center">
                        </div>
                        <div>
                            <label class="block text-[9px] font-black text-slate-400 uppercase mb-2 ml-1 italic">Vencimiento</label>
                            <input type="date" name="expiration_date" required
                                class="w-full bg-white border-none rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 shadow-sm font-bold text-[10px] uppercase">
                        </div>
                    </div>
                </div>
                @else
                    <input type="hidden" name="unit" value="{{ $medication->unit }}">
                @endif

                <div class="pt-4">
                    <button type="submit" 
                        class="w-full {{ isset($medication) ? 'bg-slate-900' : 'bg-blue-600' }} text-white font-black py-5 rounded-2xl shadow-xl transition-all active:scale-[0.98] uppercase tracking-[0.2em] text-xs">
                        {{ isset($medication) ? 'Confirmar Cambios' : 'Registrar en Botiquín' }}
                    </button>
                    <p class="text-center text-[9px] text-slate-400 mt-6 uppercase tracking-widest font-bold italic">
                        Laravel Framework v11 • Medication Tracker System
                    </p>
                </div>
            </form>
        </div>
    </div>

    <datalist id="frecuencias">
        <option value="4h"> <option value="8h"> <option value="12h"> <option value="Mañana y Noche"> <option value="Mañana, Tarde y Noche">
    </datalist>
    <datalist id="unidades">
        <option value="Tabletas"> <option value="Ampollas"> <option value="Gotas"> <option value="Jarabe (ml)"> <option value="Sobres"> <option value="Inyectable">
    </datalist>

</body>
</html>