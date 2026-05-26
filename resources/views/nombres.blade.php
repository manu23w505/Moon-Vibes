<x-layout>
    <x-slot name="title">Compañeros {{ $encontrados}}</x-slot>
    <div class="container mt-5">
        <h2>Lista de Compañeros {{ $encontrados }}</h2>
        <ol class="list-group shadow">
            @foreach($presentes as $compañero)
                <li class="list-group-item">
                    {{$compañero}}
                </li>
            @endforeach
        </ol>
    </div>
</x-layout>