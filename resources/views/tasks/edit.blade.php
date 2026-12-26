@extends('layouts.app')

@section('title', 'Editar tarea')

@section('content')

    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">

            <div class="card shadow-sm rounded-3">
                <div class="card-body p-4">

                    <h3 class="card-title mb-4">Editar tarea</h3>

                    <form method="POST" action="{{ url('/tasks/' . $task->id) }}">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label">Titulo</label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $task->title) }}">
                            @error('title')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Descripción</label>
                            <textarea name="description" id="description" class="form-control" rows="3">
                                {{ old('description', $task->description) }}
                            </textarea>
                            @error('description')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="due_date" class="form-label">Fecha limite</label>
                            <input type="date" name="due_date" id="due_date" class="form-control" value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}">
                            @error('due_date')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-dark w-100 mb-3">
                            Guardar cambios
                        </button>
                        <a href="{{ url('/') }}" class="btn btn-outline-danger mb-3">Cancelar</a>


                    </form>

                </div>
            </div>
        </div>
    </div>

@endsection