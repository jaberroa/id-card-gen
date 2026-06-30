@props(['slug'])

<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label class="text-xs text-zinc-400">Personal (legajo)</label>
        <select wire:model="state.personal_id" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white">
            <option value="">— Seleccionar —</option>
            @foreach($this->personalOptions as $p)
                <option value="{{ $p->id }}">{{ $p->codigo }} — {{ $p->apellido }}, {{ $p->nombre }}</option>
            @endforeach
        </select>
        @error('state.personal_id') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
    </div>

    @if($slug === 'ascensos')
        <div><label class="text-xs text-zinc-400">Grado anterior</label><input type="text" wire:model="state.grado_anterior" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
        <div><label class="text-xs text-zinc-400">Grado nuevo</label><input type="text" wire:model="state.grado_nuevo" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />@error('state.grado_nuevo')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
        <div><label class="text-xs text-zinc-400">Nº orden / documento</label><input type="text" wire:model="state.numero_orden" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
        <div><label class="text-xs text-zinc-400">Fecha</label><input type="date" wire:model="state.fecha" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />@error('state.fecha')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
        <div class="sm:col-span-2"><label class="text-xs text-zinc-400">Notas</label><textarea wire:model="state.notas" rows="2" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white"></textarea></div>
    @elseif($slug === 'funciones')
        <div class="sm:col-span-2"><label class="text-xs text-zinc-400">Denominación de la función</label><input type="text" wire:model="state.denominacion" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />@error('state.denominacion')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
        <div><label class="text-xs text-zinc-400">Fecha desde</label><input type="date" wire:model="state.fecha_desde" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />@error('state.fecha_desde')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
        <div><label class="text-xs text-zinc-400">Fecha hasta</label><input type="date" wire:model="state.fecha_hasta" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />@error('state.fecha_hasta')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
        <div><label class="text-xs text-zinc-400">Unidad</label><input type="text" wire:model="state.unidad" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
        <div><label class="text-xs text-zinc-400">Documento respaldo</label><input type="text" wire:model="state.documento_respaldo" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
    @elseif($slug === 'cursos')
        <div class="sm:col-span-2"><label class="text-xs text-zinc-400">Nombre del curso</label><input type="text" wire:model="state.nombre_curso" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />@error('state.nombre_curso')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
        <div class="sm:col-span-2"><label class="text-xs text-zinc-400">Institución</label><input type="text" wire:model="state.institucion" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
        <div><label class="text-xs text-zinc-400">Carga horaria</label><input type="number" wire:model="state.carga_horaria" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
        <div><label class="text-xs text-zinc-400">Fecha finalización</label><input type="date" wire:model="state.fecha_finalizacion" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
        <div><label class="text-xs text-zinc-400">Calificación</label><input type="text" wire:model="state.calificacion" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
        <div><label class="text-xs text-zinc-400">Nº certificado</label><input type="text" wire:model="state.numero_certificado" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
    @elseif($slug === 'licencias')
        <div class="sm:col-span-2"><label class="text-xs text-zinc-400">Tipo (médica, administrativa, etc.)</label><input type="text" wire:model="state.tipo" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />@error('state.tipo')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
        <div><label class="text-xs text-zinc-400">Fecha inicio</label><input type="date" wire:model="state.fecha_inicio" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />@error('state.fecha_inicio')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
        <div><label class="text-xs text-zinc-400">Fecha fin</label><input type="date" wire:model="state.fecha_fin" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />@error('state.fecha_fin')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
        <div class="sm:col-span-2"><label class="text-xs text-zinc-400">Autoridad</label><input type="text" wire:model="state.autoridad" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
        <div class="sm:col-span-2"><label class="text-xs text-zinc-400">Motivo resumido</label><textarea wire:model="state.motivo_resumido" rows="2" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white"></textarea></div>
    @elseif($slug === 'meritos')
        <div class="sm:col-span-2"><label class="text-xs text-zinc-400">Descripción</label><textarea wire:model="state.descripcion" rows="3" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white"></textarea>@error('state.descripcion')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
        <div><label class="text-xs text-zinc-400">Fecha</label><input type="date" wire:model="state.fecha" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />@error('state.fecha')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
        <div><label class="text-xs text-zinc-400">Nº acto / resolución</label><input type="text" wire:model="state.numero_acto" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
        <div><label class="text-xs text-zinc-400">Categoría</label><input type="text" wire:model="state.categoria" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
    @elseif($slug === 'castigos')
        <div><label class="text-xs text-zinc-400">Tipo</label><input type="text" wire:model="state.tipo" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />@error('state.tipo')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
        <div><label class="text-xs text-zinc-400">Fecha</label><input type="date" wire:model="state.fecha" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />@error('state.fecha')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
        <div><label class="text-xs text-zinc-400">Nº acto</label><input type="text" wire:model="state.numero_acto" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
        <div><label class="text-xs text-zinc-400">Días arresto (si aplica)</label><input type="number" wire:model="state.dias_arresto" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
        <div class="sm:col-span-2"><label class="text-xs text-zinc-400">Descripción</label><textarea wire:model="state.descripcion" rows="3" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white"></textarea>@error('state.descripcion')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
    @elseif($slug === 'reintegros')
        <div><label class="text-xs text-zinc-400">Fecha reintegro</label><input type="date" wire:model="state.fecha_reintegro" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />@error('state.fecha_reintegro')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
        <div><label class="text-xs text-zinc-400">Unidad asignada</label><input type="text" wire:model="state.unidad_asignada" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
        <div class="sm:col-span-2"><label class="text-xs text-zinc-400">Referencia licencia / parte</label><input type="text" wire:model="state.referencia_licencia" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
        <div class="sm:col-span-2"><label class="text-xs text-zinc-400">Observaciones</label><textarea wire:model="state.observaciones" rows="2" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white"></textarea></div>
    @elseif($slug === 'familiares')
        <div><label class="text-xs text-zinc-400">Parentesco</label><input type="text" wire:model="state.parentesco" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />@error('state.parentesco')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
        <div class="flex items-end sm:col-span-2"><label class="flex cursor-pointer items-center gap-2 text-sm text-zinc-300"><input type="checkbox" wire:model.boolean="state.es_contacto_emergencia" class="rounded border-zinc-600 text-emerald-600" /> Contacto de emergencia</label></div>
        <div><label class="text-xs text-zinc-400">Apellido</label><input type="text" wire:model="state.apellido" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />@error('state.apellido')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
        <div><label class="text-xs text-zinc-400">Nombre</label><input type="text" wire:model="state.nombre" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />@error('state.nombre')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
        <div><label class="text-xs text-zinc-400">Fecha nacimiento</label><input type="date" wire:model="state.fecha_nacimiento" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
        <div><label class="text-xs text-zinc-400">Teléfono</label><input type="text" wire:model="state.telefono" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
        <div class="sm:col-span-2"><label class="text-xs text-zinc-400">Domicilio</label><input type="text" wire:model="state.domicilio" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
    @elseif($slug === 'direcciones')
        <div><label class="text-xs text-zinc-400">Tipo (particular, laboral…)</label><input type="text" wire:model="state.tipo" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />@error('state.tipo')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
        <div><label class="text-xs text-zinc-400">Vigente desde</label><input type="date" wire:model="state.vigente_desde" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
        <div class="sm:col-span-2"><label class="text-xs text-zinc-400">Calle y número</label><input type="text" wire:model="state.calle" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />@error('state.calle')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror</div>
        <div><label class="text-xs text-zinc-400">Localidad</label><input type="text" wire:model="state.localidad" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
        <div><label class="text-xs text-zinc-400">Provincia</label><input type="text" wire:model="state.provincia" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
        <div><label class="text-xs text-zinc-400">Código postal</label><input type="text" wire:model="state.codigo_postal" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" /></div>
    @endif
</div>
