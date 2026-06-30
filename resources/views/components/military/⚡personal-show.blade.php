<?php

use App\Models\Personal;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;

new #[Layout('layouts.app')]
#[Title('Detalle de Personal')]
class extends Component
{
    public Personal $personal;

    public function mount(int $id): void
    {
        $this->personal = Personal::with([
            'ascensos', 'funciones', 'cursos', 'licencias', 
            'meritos', 'castigos', 'reintegros', 'familiares', 'direcciones'
        ])->findOrFail($id);
    }

    public function exportPdf()
    {
        $pdf = Pdf::loadView('components.military.pdf-personal-show', ['personal' => $this->personal]);
        return response()->streamDownload(fn() => print($pdf->output()), "expediente_".$this->personal->codigo.".pdf");
    }
};
?>

<div class="mx-auto max-w-6xl space-y-6">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('military.personal') }}" wire:navigate class="flex h-10 w-10 items-center justify-center rounded-full bg-zinc-800 text-zinc-400 hover:bg-zinc-700 hover:text-white transition-colors">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <h1 class="text-2xl font-bold text-white">Expediente Militar</h1>
        </div>
        <div class="flex gap-3">
            <button wire:click="exportPdf" type="button" class="flex items-center gap-2 rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-2 text-sm font-semibold text-red-400 hover:bg-red-500/20 transition-colors">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Descargar en PDF
            </button>
            <button type="button" class="flex items-center gap-2 rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-600 transition-colors">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                Generar Carnet ID
            </button>
        </div>
    </div>

    <!-- Header Card -->
    <div class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/60 p-6 shadow-sm">
        <div class="absolute right-0 top-0 -mr-8 -mt-8 h-32 w-32 rounded-full bg-emerald-900/20 blur-2xl"></div>
        <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-5">
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-emerald-500/10 text-emerald-400 ring-1 ring-inset ring-emerald-500/20">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-white">{{ $personal->grado }} {{ $personal->nombre }} {{ $personal->apellido }}</h2>
                    <div class="mt-1 flex flex-wrap items-center gap-4 text-sm text-zinc-400">
                        <span class="flex items-center gap-1">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                            Legajo: <strong class="text-zinc-300">{{ $personal->codigo }}</strong>
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            Unidad: <strong class="text-zinc-300">{{ $personal->unidad ?? 'No asignada' }}</strong>
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Ingreso: <strong class="text-zinc-300">{{ $personal->fecha_ingreso ? $personal->fecha_ingreso->format('d/m/Y') : 'Desconocido' }}</strong>
                        </span>
                    </div>
                </div>
            </div>
            <div>
                <span class="inline-flex items-center rounded-full bg-emerald-400/10 px-3 py-1 text-xs font-medium text-emerald-400 ring-1 ring-inset ring-emerald-400/20 uppercase tracking-wider">
                    {{ $personal->estado }}
                </span>
            </div>
        </div>
    </div>

    <!-- Modules Grid -->
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        
        <!-- Ascensos -->
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/40 overflow-hidden flex flex-col" x-data="{ expanded: false }">
            <div class="border-b border-zinc-800 px-5 py-4 bg-zinc-900/60">
                <h3 class="text-sm font-bold text-emerald-400 flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                    Historial de Ascensos
                </h3>
            </div>
            <div class="p-5 flex-1 overflow-y-auto scrollbar-thin scrollbar-thumb-zinc-700" :class="expanded ? 'max-h-96' : 'max-h-64'">
                @forelse($personal->ascensos as $index => $ascenso)
                    <div class="mb-4 last:mb-0 border-l-2 border-emerald-500/30 pl-3 transition-all" x-show="expanded || {{ $index }} < 2">
                        <p class="text-sm font-semibold text-zinc-200">{{ $ascenso->grado_nuevo }}</p>
                        <p class="text-xs text-zinc-400">Orden: {{ $ascenso->numero_orden ?? 'N/A' }} | Fecha: {{ \Carbon\Carbon::parse($ascenso->fecha)->format('d/m/Y') }}</p>
                        @if($ascenso->notas)
                            <p class="text-xs text-zinc-500 mt-1">{{ $ascenso->notas }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-zinc-500 italic">No hay ascensos registrados.</p>
                @endforelse
                @if($personal->ascensos->count() > 2)
                    <button @click="expanded = !expanded" class="mt-4 w-full flex items-center justify-center gap-1 text-xs font-semibold text-emerald-500 hover:text-emerald-400 transition-colors pt-3 border-t border-zinc-800/50">
                        <span x-text="expanded ? 'Ver menos' : 'Ver más (' . ($personal->ascensos->count() - 2) . ')'"></span>
                        <svg class="h-3 w-3 transition-transform" :class="expanded ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                @endif
            </div>
        </div>

        <!-- Funciones -->
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/40 overflow-hidden flex flex-col" x-data="{ expanded: false }">
            <div class="border-b border-zinc-800 px-5 py-4 bg-zinc-900/60">
                <h3 class="text-sm font-bold text-emerald-400 flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Funciones y Cargos
                </h3>
            </div>
            <div class="p-5 flex-1 overflow-y-auto scrollbar-thin scrollbar-thumb-zinc-700" :class="expanded ? 'max-h-96' : 'max-h-64'">
                @forelse($personal->funciones as $index => $funcion)
                    <div class="mb-4 last:mb-0 border-l-2 border-emerald-500/30 pl-3 transition-all" x-show="expanded || {{ $index }} < 2">
                        <p class="text-sm font-semibold text-zinc-200">{{ $funcion->denominacion }}</p>
                        <p class="text-xs text-zinc-400">{{ $funcion->unidad }}</p>
                        <p class="text-xs text-zinc-500 mt-1">Desde: {{ \Carbon\Carbon::parse($funcion->fecha_desde)->format('d/m/Y') }} {{ $funcion->fecha_hasta ? ' Hasta: ' . \Carbon\Carbon::parse($funcion->fecha_hasta)->format('d/m/Y') : '(Actual)' }}</p>
                    </div>
                @empty
                    <p class="text-sm text-zinc-500 italic">No hay funciones registradas.</p>
                @endforelse
                @if($personal->funciones->count() > 2)
                    <button @click="expanded = !expanded" class="mt-4 w-full flex items-center justify-center gap-1 text-xs font-semibold text-emerald-500 hover:text-emerald-400 transition-colors pt-3 border-t border-zinc-800/50">
                        <span x-text="expanded ? 'Ver menos' : 'Ver más (' . ($personal->funciones->count() - 2) . ')'"></span>
                        <svg class="h-3 w-3 transition-transform" :class="expanded ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                @endif
            </div>
        </div>

        <!-- Cursos -->
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/40 overflow-hidden flex flex-col" x-data="{ expanded: false }">
            <div class="border-b border-zinc-800 px-5 py-4 bg-zinc-900/60">
                <h3 class="text-sm font-bold text-emerald-400 flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    Cursos Realizados
                </h3>
            </div>
            <div class="p-5 flex-1 overflow-y-auto scrollbar-thin scrollbar-thumb-zinc-700" :class="expanded ? 'max-h-96' : 'max-h-64'">
                @forelse($personal->cursos as $index => $curso)
                    <div class="mb-4 last:mb-0 border-l-2 border-emerald-500/30 pl-3 transition-all" x-show="expanded || {{ $index }} < 2">
                        <p class="text-sm font-semibold text-zinc-200">{{ $curso->nombre_curso }}</p>
                        <p class="text-xs text-zinc-400">{{ $curso->institucion }} | {{ $curso->carga_horaria }} hrs</p>
                        <p class="text-xs text-zinc-500 mt-1">Finalizado: {{ $curso->fecha_finalizacion ? \Carbon\Carbon::parse($curso->fecha_finalizacion)->format('d/m/Y') : 'N/A' }}</p>
                    </div>
                @empty
                    <p class="text-sm text-zinc-500 italic">No hay cursos registrados.</p>
                @endforelse
                @if($personal->cursos->count() > 2)
                    <button @click="expanded = !expanded" class="mt-4 w-full flex items-center justify-center gap-1 text-xs font-semibold text-emerald-500 hover:text-emerald-400 transition-colors pt-3 border-t border-zinc-800/50">
                        <span x-text="expanded ? 'Ver menos' : 'Ver más (' . ($personal->cursos->count() - 2) . ')'"></span>
                        <svg class="h-3 w-3 transition-transform" :class="expanded ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                @endif
                
            </div>
        </div>

        <!-- Licencias -->
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/40 overflow-hidden flex flex-col" x-data="{ expanded: false }">
            <div class="border-b border-zinc-800 px-5 py-4 bg-zinc-900/60">
                <h3 class="text-sm font-bold text-emerald-400 flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Licencias
                </h3>
            </div>
            <div class="p-5 flex-1 overflow-y-auto scrollbar-thin scrollbar-thumb-zinc-700" :class="expanded ? 'max-h-96' : 'max-h-64'">
                @forelse($personal->licencias as $index => $licencia)
                    <div class="mb-4 last:mb-0 border-l-2 border-emerald-500/30 pl-3 transition-all" x-show="expanded || {{ $index }} < 2">
                        <p class="text-sm font-semibold text-zinc-200">{{ $licencia->tipo }}</p>
                        <p class="text-xs text-zinc-400">Desde: {{ \Carbon\Carbon::parse($licencia->fecha_inicio)->format('d/m/Y') }} {{ $licencia->fecha_fin ? ' Hasta: ' . \Carbon\Carbon::parse($licencia->fecha_fin)->format('d/m/Y') : '' }}</p>
                        @if($licencia->motivo_resumido)
                            <p class="text-xs text-zinc-500 mt-1">{{ $licencia->motivo_resumido }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-zinc-500 italic">No hay licencias registradas.</p>
                @endforelse
                @if($personal->licencias->count() > 2)
                    <button @click="expanded = !expanded" class="mt-4 w-full flex items-center justify-center gap-1 text-xs font-semibold text-emerald-500 hover:text-emerald-400 transition-colors pt-3 border-t border-zinc-800/50">
                        <span x-text="expanded ? 'Ver menos' : 'Ver más (' . ($personal->licencias->count() - 2) . ')'"></span>
                        <svg class="h-3 w-3 transition-transform" :class="expanded ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                @endif
                
            </div>
        </div>

        <!-- Meritos -->
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/40 overflow-hidden flex flex-col" x-data="{ expanded: false }">
            <div class="border-b border-zinc-800 px-5 py-4 bg-zinc-900/60">
                <h3 class="text-sm font-bold text-emerald-400 flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                    Méritos
                </h3>
            </div>
            <div class="p-5 flex-1 overflow-y-auto scrollbar-thin scrollbar-thumb-zinc-700" :class="expanded ? 'max-h-96' : 'max-h-64'">
                @forelse($personal->meritos as $index => $merito)
                    <div class="mb-4 last:mb-0 border-l-2 border-emerald-500/30 pl-3 transition-all" x-show="expanded || {{ $index }} < 2">
                        <p class="text-sm font-semibold text-zinc-200">{{ $merito->categoria ?? 'General' }}</p>
                        <p class="text-xs text-zinc-400">{{ \Carbon\Carbon::parse($merito->fecha)->format('d/m/Y') }}</p>
                        <p class="text-xs text-zinc-500 mt-1">{{ $merito->descripcion }}</p>
                    </div>
                @empty
                    <p class="text-sm text-zinc-500 italic">No hay méritos registrados.</p>
                @endforelse
                @if($personal->meritos->count() > 2)
                    <button @click="expanded = !expanded" class="mt-4 w-full flex items-center justify-center gap-1 text-xs font-semibold text-emerald-500 hover:text-emerald-400 transition-colors pt-3 border-t border-zinc-800/50">
                        <span x-text="expanded ? 'Ver menos' : 'Ver más (' . ($personal->meritos->count() - 2) . ')'"></span>
                        <svg class="h-3 w-3 transition-transform" :class="expanded ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                @endif
            </div>
        </div>

        <!-- Castigos -->
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/40 overflow-hidden flex flex-col" x-data="{ expanded: false }">
            <div class="border-b border-zinc-800 px-5 py-4 bg-zinc-900/60">
                <h3 class="text-sm font-bold text-red-400 flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    Castigos
                </h3>
            </div>
            <div class="p-5 flex-1 overflow-y-auto scrollbar-thin scrollbar-thumb-zinc-700" :class="expanded ? 'max-h-96' : 'max-h-64'">
                @forelse($personal->castigos as $index => $castigo)
                    <div class="mb-4 last:mb-0 border-l-2 border-red-500/30 pl-3 transition-all" x-show="expanded || {{ $index }} < 2">
                        <p class="text-sm font-semibold text-zinc-200">{{ $castigo->tipo }}</p>
                        <p class="text-xs text-zinc-400">{{ \Carbon\Carbon::parse($castigo->fecha)->format('d/m/Y') }} @if($castigo->dias_arresto) | {{ $castigo->dias_arresto }} días de arresto @endif</p>
                        <p class="text-xs text-zinc-500 mt-1">{{ $castigo->descripcion }}</p>
                    </div>
                @empty
                    <p class="text-sm text-zinc-500 italic">No hay castigos registrados.</p>
                @endforelse
                @if($personal->castigos->count() > 2)
                    <button @click="expanded = !expanded" class="mt-4 w-full flex items-center justify-center gap-1 text-xs font-semibold text-red-500 hover:text-red-400 transition-colors pt-3 border-t border-zinc-800/50">
                        <span x-text="expanded ? 'Ver menos' : 'Ver más (' . ($personal->castigos->count() - 2) . ')'"></span>
                        <svg class="h-3 w-3 transition-transform" :class="expanded ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                @endif
            </div>
        </div>

        <!-- Reintegros -->
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/40 overflow-hidden flex flex-col" x-data="{ expanded: false }">
            <div class="border-b border-zinc-800 px-5 py-4 bg-zinc-900/60">
                <h3 class="text-sm font-bold text-emerald-400 flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Reintegros
                </h3>
            </div>
            <div class="p-5 flex-1 overflow-y-auto scrollbar-thin scrollbar-thumb-zinc-700" :class="expanded ? 'max-h-96' : 'max-h-64'">
                @forelse($personal->reintegros as $index => $reintegro)
                    <div class="mb-4 last:mb-0 border-l-2 border-emerald-500/30 pl-3 transition-all" x-show="expanded || {{ $index }} < 2">
                        <p class="text-sm font-semibold text-zinc-200">{{ \Carbon\Carbon::parse($reintegro->fecha_reintegro)->format('d/m/Y') }}</p>
                        <p class="text-xs text-zinc-400">{{ $reintegro->unidad_asignada }}</p>
                        @if($reintegro->observaciones)
                            <p class="text-xs text-zinc-500 mt-1">{{ $reintegro->observaciones }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-zinc-500 italic">No hay reintegros registrados.</p>
                @endforelse
                @if($personal->reintegros->count() > 2)
                    <button @click="expanded = !expanded" class="mt-4 w-full flex items-center justify-center gap-1 text-xs font-semibold text-emerald-500 hover:text-emerald-400 transition-colors pt-3 border-t border-zinc-800/50">
                        <span x-text="expanded ? 'Ver menos' : 'Ver más (' . ($personal->reintegros->count() - 2) . ')'"></span>
                        <svg class="h-3 w-3 transition-transform" :class="expanded ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                @endif
            </div>
        </div>

        <!-- Familiares -->
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/40 overflow-hidden flex flex-col" x-data="{ expanded: false }">
            <div class="border-b border-zinc-800 px-5 py-4 bg-zinc-900/60">
                <h3 class="text-sm font-bold text-emerald-400 flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Familiares
                </h3>
            </div>
            <div class="p-5 flex-1 overflow-y-auto scrollbar-thin scrollbar-thumb-zinc-700" :class="expanded ? 'max-h-96' : 'max-h-64'">
                @forelse($personal->familiares as $index => $familiar)
                    <div class="mb-4 last:mb-0 border-l-2 border-emerald-500/30 pl-3 transition-all" x-show="expanded || {{ $index }} < 2">
                        <p class="text-sm font-semibold text-zinc-200">
                            {{ $familiar->nombre }} {{ $familiar->apellido }}
                            @if($familiar->es_contacto_emergencia)
                                <span class="ml-2 inline-flex items-center rounded bg-red-400/10 px-2 py-0.5 text-[10px] font-medium text-red-400 ring-1 ring-inset ring-red-400/20">Emergencia</span>
                            @endif
                        </p>
                        <p class="text-xs text-zinc-400">Parentesco: {{ $familiar->parentesco }}</p>
                        @if($familiar->telefono)
                            <p class="text-xs text-zinc-500 mt-1">Tel: {{ $familiar->telefono }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-zinc-500 italic">No hay familiares registrados.</p>
                @endforelse
                @if($personal->familiares->count() > 2)
                    <button @click="expanded = !expanded" class="mt-4 w-full flex items-center justify-center gap-1 text-xs font-semibold text-emerald-500 hover:text-emerald-400 transition-colors pt-3 border-t border-zinc-800/50">
                        <span x-text="expanded ? 'Ver menos' : 'Ver más (' . ($personal->familiares->count() - 2) . ')'"></span>
                        <svg class="h-3 w-3 transition-transform" :class="expanded ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                @endif
            </div>
        </div>

        <!-- Direcciones -->
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/40 overflow-hidden flex flex-col" x-data="{ expanded: false }">
            <div class="border-b border-zinc-800 px-5 py-4 bg-zinc-900/60">
                <h3 class="text-sm font-bold text-emerald-400 flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Direcciones
                </h3>
            </div>
            <div class="p-5 flex-1 overflow-y-auto scrollbar-thin scrollbar-thumb-zinc-700" :class="expanded ? 'max-h-96' : 'max-h-64'">
                @forelse($personal->direcciones as $index => $direccion)
                    <div class="mb-4 last:mb-0 border-l-2 border-emerald-500/30 pl-3 transition-all" x-show="expanded || {{ $index }} < 2">
                        <p class="text-sm font-semibold text-zinc-200">{{ $direccion->tipo }}</p>
                        <p class="text-xs text-zinc-400">{{ $direccion->calle }}</p>
                        <p class="text-xs text-zinc-500 mt-1">{{ $direccion->localidad }}, {{ $direccion->provincia }} {{ $direccion->codigo_postal }}</p>
                    </div>
                @empty
                    <p class="text-sm text-zinc-500 italic">No hay direcciones registradas.</p>
                @endforelse
                @if($personal->direcciones->count() > 2)
                    <button @click="expanded = !expanded" class="mt-4 w-full flex items-center justify-center gap-1 text-xs font-semibold text-emerald-500 hover:text-emerald-400 transition-colors pt-3 border-t border-zinc-800/50">
                        <span x-text="expanded ? 'Ver menos' : 'Ver más (' . ($personal->direcciones->count() - 2) . ')'"></span>
                        <svg class="h-3 w-3 transition-transform" :class="expanded ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                @endif
            </div>
        </div>

    </div>
</div>
