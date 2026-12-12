@props(['titulo' => 'null', 'evidencias' => 'null', 'id' => $id])

<x-layout :titulo="$titulo">
    <h2 class="text-4xl font-bold text-center">
        {{ $titulo }}
    </h2>
    <div class="flex justify-center">
        <x-bookme.member :frase="$evidencias['descripcion']" :nombre="'estudiante '.$evidencias['estudiante_id']" :puesto="'tarea '.$evidencias['tarea_id']" :estado="$evidencias['estado_validacion']">
            <x-slot:saberMas>
                <x-bookme.boton naranja :href="$evidencias['url']">Evidencia {{$id}}</x-bookme.boton>
                @auth
                    <x-bookme.boton :href="route('evidencias.edit', $evidencias['id'])">Editar</x-bookme.boton>                    
                @endauth
                <a href="{{route('evidencias.index')}}">Volver</a>
            </x-slot:saberMas>
        </x-bookme.member>
    </div>
</x-layout>
