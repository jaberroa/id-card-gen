<?php

use App\Models\Contact;
use App\Support\CardTemplates;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts.app')]
#[Title('Estudio de credencial')]
class extends Component
{
    use WithFileUploads;

    public ?string $selected_contact_id = null;

    public string $organization_name = '';

    public string $first_name = '';

    public string $last_name = '';

    public string $job_title = '';

    public string $rank = '';

    public string $department = '';

    public string $employee_id = '';

    public string $email = '';

    public string $phone = '';

    public string $card_template = '';

    public string $orientation = 'horizontal';

    public string $card_size = 'cr80';

    public string $text_color = '#ffffff';

    public string $font_family = 'sans-serif';

    public string $bg_color = '#111827';

    public string $bg_image_size = 'cover';

    public int $bg_opacity = 100;

    public int $bg_pos_x = 50;

    public int $bg_pos_y = 50;

    public $bg_image;

    public $custom_photo;

    public ?string $bg_image_url = null;

    public ?string $custom_photo_url = null;

    public function mount(?Contact $contact = null): void
    {
        $this->card_template = CardTemplates::defaultId();
        if (request()->filled('contact')) {
            $contact = Contact::find((int) request('contact'));
        }
        if ($contact) {
            $this->selected_contact_id = (string) $contact->id;
            $this->hydrateFromContact($contact);
        }
    }

    public function updatedSelectedContactId($value): void
    {
        if ($value === '' || $value === null) {
            return;
        }
        $c = Contact::with('organization')->find((int) $value);
        if ($c) {
            $this->hydrateFromContact($c);
        }
    }

    public function updatedBgImage(): void
    {
        $this->validate(['bg_image' => 'image|max:2048']);
        $this->bg_image_url = $this->bg_image->temporaryUrl();
    }

    public function updatedCustomPhoto(): void
    {
        $this->validate(['custom_photo' => 'image|max:2048']);
        $this->custom_photo_url = $this->custom_photo->temporaryUrl();
    }

    public function resetBgImage(): void
    {
        $this->bg_image = null;
        $this->bg_image_url = null;
    }

    public function resetCustomPhoto(): void
    {
        $this->custom_photo = null;
        $this->custom_photo_url = null;
    }

    protected function hydrateFromContact(Contact $c): void
    {
        $this->first_name = $c->first_name;
        $this->last_name = $c->last_name;
        $this->job_title = (string) $c->job_title;
        $this->department = (string) $c->department;
        $this->employee_id = (string) $c->employee_id;
        $this->email = (string) $c->email;
        $this->phone = (string) $c->phone;
        $this->card_template = $c->card_template;
        $this->organization_name = $c->organization?->name ?? '';
        $this->rank = ''; // Opcional: cargar desde el modelo si existiera
    }

    public function saveTemplateToContact(): void
    {
        if (! $this->selected_contact_id) {
            session()->flash('studio', 'Selecciona un contacto guardado para actualizar su plantilla.');

            return;
        }
        Contact::whereKey((int) $this->selected_contact_id)->update([
            'card_template' => $this->card_template,
        ]);
        session()->flash('studio', 'Plantilla guardada en el contacto.');
    }

    #[Computed]
    public function photoUrl(): ?string
    {
        if ($this->custom_photo_url) {
            return $this->custom_photo_url;
        }
        if (! $this->selected_contact_id) {
            return null;
        }
        $c = Contact::find((int) $this->selected_contact_id);
        if (! $c?->photo_path) {
            return null;
        }

        return Storage::disk('public')->url($c->photo_path);
    }

    #[Computed]
    public function contactOptions()
    {
        return Contact::query()->orderBy('last_name')->orderBy('first_name')->get(['id', 'first_name', 'last_name']);
    }
};
?>

<div class="mx-auto max-w-6xl space-y-8">
    @if (session('studio'))
        <div class="rounded-xl border border-amber-500/40 bg-amber-950/40 px-4 py-3 text-sm text-amber-100">{{ session('studio') }}</div>
    @endif

    <div>
        <h1 class="text-2xl font-bold text-white">Estudio</h1>
        <p class="mt-1 text-sm text-zinc-400">Vista previa en vivo. Elige plantilla y datos; imprime desde el navegador.</p>
    </div>

    <div class="grid gap-8 lg:grid-cols-2">
        <div class="space-y-5 rounded-2xl border border-zinc-800 bg-zinc-900/50 p-6">
            <div class="flex items-center justify-between">
                <label class="text-xs font-medium text-zinc-400">Cargar contacto</label>
                <div class="flex gap-2">
                    <label class="cursor-pointer rounded-lg bg-zinc-800 px-3 py-1.5 text-xs font-medium text-zinc-300 hover:bg-zinc-700">
                        <input type="file" wire:model="custom_photo" class="hidden" />
                        Foto personal
                    </label>
                    @if($custom_photo_url)
                        <button wire:click="resetCustomPhoto" class="text-xs text-red-400 hover:text-red-300">Quitar</button>
                    @endif
                </div>
            </div>
            <select wire:model.live="selected_contact_id" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white">
                <option value="">— Manual —</option>
                @foreach($this->contactOptions as $c)
                    <option value="{{ $c->id }}">{{ $c->full_name }}</option>
                @endforeach
            </select>

            <div>
                <label class="text-xs font-medium text-zinc-400">Organización (texto en tarjeta)</label>
                <input type="text" wire:model.live="organization_name" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="text-xs text-zinc-400">Nombre</label>
                    <input type="text" wire:model.live="first_name" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
                </div>
                <div>
                    <label class="text-xs text-zinc-400">Apellidos</label>
                    <input type="text" wire:model.live="last_name" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
                </div>
                <div>
                    <label class="text-xs text-zinc-400">Rango</label>
                    <input type="text" wire:model.live="rank" placeholder="Ej: Capitán, Lic." class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
                </div>
                <div>
                    <label class="text-xs text-zinc-400">Puesto</label>
                    <input type="text" wire:model.live="job_title" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
                </div>
                <div>
                    <label class="text-xs text-zinc-400">Departamento</label>
                    <input type="text" wire:model.live="department" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
                </div>
                <div>
                    <label class="text-xs text-zinc-400">ID empleado</label>
                    <input type="text" wire:model.live="employee_id" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
                </div>
            </div>

            <div class="grid gap-4 border-t border-zinc-800 pt-5 sm:grid-cols-2">
                <div>
                    <label class="text-xs font-medium text-zinc-400 text-white">Orientación y Tamaño</label>
                    <div class="mt-2 flex gap-2">
                        <button wire:click="$set('orientation', 'horizontal')" class="flex-1 rounded-lg border py-2 text-xs font-medium transition {{ $orientation === 'horizontal' ? 'border-indigo-500 bg-indigo-950/40 text-white' : 'border-zinc-700 text-zinc-400 hover:border-zinc-500' }}">Horizontal</button>
                        <button wire:click="$set('orientation', 'vertical')" class="flex-1 rounded-lg border py-2 text-xs font-medium transition {{ $orientation === 'vertical' ? 'border-indigo-500 bg-indigo-950/40 text-white' : 'border-zinc-700 text-zinc-400 hover:border-zinc-500' }}">Vertical</button>
                    </div>
                    <select wire:model.live="card_size" class="mt-2 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-xs text-white">
                        <option value="cr80">Estándar CR80 (85.6 x 54 mm)</option>
                        <option value="cr79">Pequeño CR79 (83.9 x 51 mm)</option>
                        <option value="cr100">Grande CR100 (98.5 x 67 mm)</option>
                        <option value="business">Tarjeta Visita (91 x 55 mm)</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-medium text-zinc-400 text-white">Fondo y Color</label>
                    <div class="mt-2 flex items-center gap-3">
                        <input type="color" wire:model.live="bg_color" title="Color de fondo" class="h-9 w-12 cursor-pointer rounded border-0 bg-transparent p-0" />
                        <label class="cursor-pointer rounded-lg bg-zinc-800 px-3 py-1.5 text-xs font-medium text-zinc-300 hover:bg-zinc-700">
                            <input type="file" wire:model="bg_image" class="hidden" />
                            Imagen
                        </label>
                        <select wire:model.live="bg_image_size" class="flex-1 rounded-lg border border-zinc-700 bg-zinc-950 px-2 py-1.5 text-[10px] text-white">
                            <option value="cover">Cubrir</option>
                            <option value="contain">Ajustar</option>
                            <option value="100% 100%">Estirar</option>
                        </select>
                        @if($bg_image_url)
                            <button wire:click="resetBgImage" class="text-xs text-red-400 hover:text-red-300">×</button>
                        @endif
                    </div>
                    @if($bg_image_url)
                        <div class="mt-3 space-y-2 rounded-lg bg-zinc-950/50 p-3">
                            <div>
                                <div class="flex justify-between text-[10px] text-zinc-500"><span>Opacidad</span><span>{{ $bg_opacity }}%</span></div>
                                <input type="range" wire:model.live="bg_opacity" min="0" max="100" class="h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-zinc-800 accent-indigo-500" />
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <div class="flex justify-between text-[10px] text-zinc-500"><span>Posición X</span><span>{{ $bg_pos_x }}%</span></div>
                                    <input type="range" wire:model.live="bg_pos_x" min="0" max="100" class="h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-zinc-800 accent-indigo-500" />
                                </div>
                                <div>
                                    <div class="flex justify-between text-[10px] text-zinc-500"><span>Posición Y</span><span>{{ $bg_pos_y }}%</span></div>
                                    <input type="range" wire:model.live="bg_pos_y" min="0" max="100" class="h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-zinc-800 accent-indigo-500" />
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="grid gap-4 border-t border-zinc-800 pt-5 sm:grid-cols-2">
                <div>
                    <label class="text-xs font-medium text-zinc-400 text-white">Tipografía</label>
                    <select wire:model.live="font_family" class="mt-2 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-xs text-white">
                        <option value="sans-serif">Sans Serif (Moderna)</option>
                        <option value="'DM Sans', sans-serif">DM Sans (Limpia)</option>
                        <option value="serif">Serif (Formal)</option>
                        <option value="monospace">Monospace (Técnica)</option>
                        <option value="'Impact', sans-serif">Militar / Impact</option>
                        <option value="'Georgia', serif">Elegante / Georgia</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-medium text-zinc-400 text-white">Plantilla base</label>
                    <select wire:model.live="card_template" class="mt-2 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-xs text-white">
                        @foreach(CardTemplates::definitions() as $tpl)
                            <option value="{{ $tpl['id'] }}">{{ $tpl['name'] }} — {{ $tpl['description'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="border-t border-zinc-800 pt-5">
                <label class="text-xs font-medium text-zinc-400 text-white">Color de Texto</label>
                <div class="mt-2 flex items-center gap-3">
                    <input type="color" wire:model.live="text_color" class="h-9 w-full cursor-pointer rounded border border-zinc-700 bg-zinc-950 p-1" />
                    <span class="text-[10px] text-zinc-500">{{ strtoupper($text_color) }}</span>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <button type="button" wire:click="saveTemplateToContact" class="rounded-lg bg-zinc-100 px-4 py-2 text-sm font-semibold text-zinc-900 hover:bg-white">Guardar en contacto</button>
                <button type="button" @click="window.print()" class="rounded-lg border border-zinc-600 px-4 py-2 text-sm font-medium text-zinc-200 hover:bg-zinc-800">Imprimir / PDF</button>
            </div>
        </div>

        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/30 p-6 lg:sticky lg:top-8 lg:self-start">
            <p class="mb-4 text-xs font-medium uppercase tracking-wide text-zinc-500">Vista previa</p>
            <div id="card-print-area" class="flex justify-center bg-zinc-950/50 p-6 print:bg-white print:p-0">
                @include('studio.partials.card-face', [
                    'template' => $card_template,
                    'organization_name' => $organization_name,
                    'first_name' => $first_name,
                    'last_name' => $last_name,
                    'job_title' => $job_title,
                    'rank' => $rank,
                    'department' => $department,
                    'employee_id' => $employee_id,
                    'email' => $email,
                    'phone' => $phone,
                    'photo_url' => $this->photoUrl,
                    'orientation' => $orientation,
                    'card_size' => $card_size,
                    'text_color' => $text_color,
                    'font_family' => $font_family,
                    'bg_color' => $bg_color,
                    'bg_image_url' => $bg_image_url,
                    'bg_image_size' => $bg_image_size,
                    'bg_opacity' => $bg_opacity,
                    'bg_pos_x' => $bg_pos_x,
                    'bg_pos_y' => $bg_pos_y,
                ])
            </div>
        </div>
    </div>
</div>
