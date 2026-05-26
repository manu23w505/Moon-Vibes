<x-layout>
    <x-slot name="title">Formulario Formatos</x-slot>
    <div class="container mt-5">
        <br>
        @if (session('status'))
            <div class="alert alert-success shadow-lg border-0 mb-4" style="background-color: #2ecc71; color: white;">
                {{ session('status') }}
            </div>
        @endif
        <form action="{{ URL('/formatos/save') }}" method="post">
            {{ csrf_field() }}
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-50">Formato deseado</label>
                    <select name="nomformato" class="form-select bg-dark text-white border-secondary">
                        <option value="" selected disabled>Selecciona uno...</option>
                        <option value="vinilo">Vinilo (LP)</option>
                        <option value="cassette">Cassette</option>
                        <option value="cd">CD Edición Especial</option>
                    </select>
                </div>
            </div>

            <input action="{{ url('formatos') }}" type="submit" class="btn btn-lg text-white w-100" style="background-color: #7b2cbf; border-radius: 10px;" value="Registrar Formato!">
        </form>
    </div>
</x-layout>