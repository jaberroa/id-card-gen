<?php

use App\Models\Contact;
use App\Models\Organization;
use App\Models\Personal;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.app')]
#[Title('Panel')]
class extends Component
{
    public int $organizations = 0;
    public int $contacts = 0;
    public int $personal = 0;
    public string $greeting = '';
    public string $currentDate = '';

    public function mount(): void
    {
        $this->organizations = Organization::count();
        $this->contacts = Contact::count();
        $this->personal = Personal::count();

        $hour = now()->hour;
        if ($hour < 12) {
            $this->greeting = '¡Buenos días';
        } elseif ($hour < 19) {
            $this->greeting = '¡Buenas tardes';
        } else {
            $this->greeting = '¡Buenas noches';
        }
        
        $userName = auth()->user()->name ?? 'Administrador';
        $this->greeting .= ', ' . explode(' ', $userName)[0] . '!';
        
        Carbon::setLocale('es');
        $this->currentDate = ucfirst(now()->translatedFormat('F jS Y, g:i A'));
        // Reemplazar sufijos en inglés a formato español si Carbon falla el sufijo
        $this->currentDate = str_replace(['th', 'st', 'nd', 'rd'], '', $this->currentDate);
    }
};
?>

<div class="mx-auto max-w-6xl space-y-8">
    <div class="flex flex-col gap-1">
        <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white md:text-3xl">{{ $greeting }}</h1>
        <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400 capitalize">{{ $currentDate }}</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Tarjeta 1: Personal Militar (Esmeralda) -->
        <a href="{{ route('military.personal') }}" wire:navigate class="group relative overflow-hidden rounded-2xl border border-emerald-200 bg-gradient-to-br from-emerald-50/80 to-emerald-100/30 p-5 shadow-sm transition-all hover:-translate-y-1 hover:shadow-md dark:border-emerald-900/50 dark:from-emerald-950/40 dark:to-emerald-900/10 dark:hover:border-emerald-700/50">
            <div class="absolute right-0 top-0 -mr-4 -mt-4 h-24 w-24 rounded-full bg-emerald-100/40 blur-2xl transition-all group-hover:bg-emerald-200/50 dark:bg-emerald-900/10 dark:group-hover:bg-emerald-800/20"></div>
            <div class="relative flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-widest text-emerald-700 dark:text-emerald-500">Personal militar</p>
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600 shadow-inner dark:bg-emerald-900/50 dark:text-emerald-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
            </div>
            <p class="relative mt-4 text-4xl font-black text-zinc-900 dark:text-white">{{ $personal }}</p>
            <div class="relative mt-4 flex items-center gap-1 text-sm font-semibold text-emerald-600 dark:text-emerald-400 group-hover:text-emerald-700 dark:group-hover:text-emerald-300">
                <span>Gestión de Legajos</span>
                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>

        <!-- Tarjeta 2: Organizaciones -->
        <a href="{{ route('organizations.index') }}" wire:navigate class="group relative overflow-hidden rounded-2xl border border-emerald-200 bg-gradient-to-br from-emerald-50/80 to-emerald-100/30 p-5 shadow-sm transition-all hover:-translate-y-1 hover:shadow-md dark:border-emerald-900/50 dark:from-emerald-950/40 dark:to-emerald-900/10 dark:hover:border-emerald-700/50">
            <div class="absolute right-0 top-0 -mr-4 -mt-4 h-24 w-24 rounded-full bg-emerald-100/40 blur-2xl transition-all group-hover:bg-emerald-200/50 dark:bg-emerald-900/10 dark:group-hover:bg-emerald-800/20"></div>
            <div class="relative flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-widest text-emerald-700 dark:text-emerald-500">Organizaciones</p>
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600 shadow-inner dark:bg-emerald-900/50 dark:text-emerald-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
            </div>
            <p class="relative mt-4 text-4xl font-black text-zinc-900 dark:text-white">{{ $organizations }}</p>
            <div class="relative mt-4 flex items-center gap-1 text-sm font-semibold text-emerald-600 dark:text-emerald-400 group-hover:text-emerald-700 dark:group-hover:text-emerald-300">
                <span>Gestionar directorios</span>
                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>

        <!-- Tarjeta 3: Contactos -->
        <a href="{{ route('contacts.index') }}" wire:navigate class="group relative overflow-hidden rounded-2xl border border-emerald-200 bg-gradient-to-br from-emerald-50/80 to-emerald-100/30 p-5 shadow-sm transition-all hover:-translate-y-1 hover:shadow-md dark:border-emerald-900/50 dark:from-emerald-950/40 dark:to-emerald-900/10 dark:hover:border-emerald-700/50">
            <div class="absolute right-0 top-0 -mr-4 -mt-4 h-24 w-24 rounded-full bg-emerald-100/40 blur-2xl transition-all group-hover:bg-emerald-200/50 dark:bg-emerald-900/10 dark:group-hover:bg-emerald-800/20"></div>
            <div class="relative flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-widest text-emerald-700 dark:text-emerald-500">Total Tarjetas</p>
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600 shadow-inner dark:bg-emerald-900/50 dark:text-emerald-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                </div>
            </div>
            <p class="relative mt-4 text-4xl font-black text-zinc-900 dark:text-white">{{ $contacts }}</p>
            <div class="relative mt-4 flex items-center gap-1 text-sm font-semibold text-emerald-600 dark:text-emerald-400 group-hover:text-emerald-700 dark:group-hover:text-emerald-300">
                <span>Ver y emitir credenciales</span>
                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>

        <!-- Tarjeta 4: Estudio -->
        <a href="{{ route('studio.designer') }}" wire:navigate class="group relative overflow-hidden rounded-2xl border border-emerald-200 bg-gradient-to-br from-emerald-50/80 to-emerald-100/30 p-5 shadow-sm transition-all hover:-translate-y-1 hover:shadow-md dark:border-emerald-900/50 dark:from-emerald-950/40 dark:to-emerald-900/10 dark:hover:border-emerald-700/50">
            <div class="absolute right-0 top-0 -mr-8 -mt-8 h-32 w-32 rounded-full bg-emerald-200/40 blur-2xl transition-all group-hover:bg-emerald-300/40 dark:bg-emerald-900/10 dark:group-hover:bg-emerald-800/20"></div>
            <div class="relative flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-widest text-emerald-700 dark:text-emerald-500">Estudio ID</p>
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600 shadow-inner dark:bg-emerald-900/50 dark:text-emerald-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <p class="relative mt-2 text-sm font-medium text-emerald-900/80 dark:text-emerald-200/90">Diseña nuevas credenciales en vivo y guarda plantillas personalizadas.</p>
            <div class="relative mt-4 flex items-center gap-1 text-sm font-bold text-emerald-600 dark:text-emerald-400 group-hover:text-emerald-700 dark:group-hover:text-emerald-300">
                <span>Abrir diseñador</span>
                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </div>
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="col-span-2 overflow-hidden rounded-2xl border border-zinc-200 bg-zinc-50/30 shadow-sm dark:border-zinc-800/60 dark:bg-zinc-900/30">
            <div class="border-b border-zinc-100 px-6 py-5 dark:border-zinc-800/50 bg-zinc-100/50 dark:bg-zinc-800/30">
                <h2 class="text-base font-bold tracking-tight text-zinc-900 dark:text-white">Distribución del Sistema</h2>
            </div>
            <div class="p-6" wire:ignore>
                <div class="relative h-[300px] w-full">
                    <canvas id="dashboardChart"></canvas>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-zinc-50/30 shadow-sm dark:border-zinc-800/60 dark:bg-zinc-900/30">
            <div class="border-b border-zinc-100 px-6 py-5 dark:border-zinc-800/50 bg-zinc-100/50 dark:bg-zinc-800/30">
                <h2 class="text-base font-bold tracking-tight text-zinc-900 dark:text-white">Flujo recomendado</h2>
            </div>
            <div class="p-6">
                <ol class="list-decimal space-y-4 pl-5 text-sm text-zinc-600 dark:text-zinc-400 font-medium marker:text-zinc-400 dark:marker:text-zinc-500">
                    <li class="pl-2">Registra <a href="{{ route('military.personal') }}" wire:navigate class="text-emerald-600 transition-colors hover:text-emerald-700 hover:underline dark:text-emerald-400 dark:hover:text-emerald-300">personal militar</a> y asigna sus módulos.</li>
                    <li class="pl-2">Crea una <a href="{{ route('organizations.index') }}" wire:navigate class="text-indigo-600 transition-colors hover:text-indigo-700 hover:underline dark:text-indigo-400 dark:hover:text-indigo-300">organización</a> para agrupar tarjetas.</li>
                    <li class="pl-2">Añade <a href="{{ route('contacts.index') }}" wire:navigate class="text-indigo-600 transition-colors hover:text-indigo-700 hover:underline dark:text-indigo-400 dark:hover:text-indigo-300">contactos</a> o importa vía CSV de forma masiva.</li>
                    <li class="pl-2">Abre el <a href="{{ route('studio.designer') }}" wire:navigate class="text-indigo-600 transition-colors hover:text-indigo-700 hover:underline dark:text-indigo-400 dark:hover:text-indigo-300">Estudio ID</a> y exporta diseños terminados.</li>
                </ol>
            </div>
        </div>
    </div>
</div>

@script
<script>
    function initDashboardChart() {
        const ctx = document.getElementById('dashboardChart');
        if (!ctx) return;
        
        if (typeof Chart === 'undefined') {
            setTimeout(initDashboardChart, 100);
            return;
        }

        // Destruir instancia previa si existe para evitar errores de renderizado
        let existingChart = Chart.getChart(ctx);
        if (existingChart) {
            existingChart.destroy();
        }
        
        const isDark = document.documentElement.classList.contains('dark');
        const textColor = isDark ? '#a1a1aa' : '#52525b';
        const gridColor = isDark ? '#27272a' : '#e4e4e7';

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Personal Militar', 'Contactos', 'Organizaciones'],
                datasets: [{
                    label: 'Registros Activos',
                    data: [{{ $personal }}, {{ $contacts }}, {{ $organizations }}],
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.8)', // Emerald 500
                        'rgba(52, 211, 153, 0.8)', // Emerald 400
                        'rgba(5, 150, 105, 0.8)'   // Emerald 600
                    ],
                    borderRadius: 8,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { color: textColor },
                        grid: { color: gridColor, drawBorder: false }
                    },
                    x: {
                        ticks: { color: textColor },
                        grid: { display: false, drawBorder: false }
                    }
                }
            }
        });
    }

    initDashboardChart();
    
    // Escuchar cambios de tema (opcional, pero ayuda)
    document.addEventListener('livewire:navigated', initDashboardChart);
</script>
@endscript
