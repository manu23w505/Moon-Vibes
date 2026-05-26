<x-layout>
    <x-slot name="title">Actualizar Formatos</x-slot>
    <div class="container mt-5">
        <br>
        @if (!@empty($formato))
        <form action="{{ URL('/formatos/update/'.$formato->id) }}" method="post">
            {{ csrf_field() }}
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-50">Formato deseado</label>
                    <select name="nomformato" class="form-select bg-dark text-white border-secondary">
                        <option value="" disabled>Selecciona uno...</option>
                        <option value="vinilo" {{ $formato->nomformato == 'vinilo' ? 'selected' : '' }}>
                            Vinilo (LP)
                        </option>
                        <option value="cassette" {{ $formato->nomformato == 'cassette' ? 'selected' : '' }}>
                            Cassette
                        </option>
                        <option value="cd" {{ $formato->nomformato == 'cd' ? 'selected' : '' }}>
                            CD Edición Especial
                        </option>
                    </select>
                </div>
            </div>

            <input type="submit" class="btn btn-lg text-white w-100" style="background-color: #7b2cbf; border-radius: 10px;" value="Actualizar Formato!">
        </form>
        @endif
    </div>
</x-layout>