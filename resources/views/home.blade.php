@extends('layouts.app')

@section('title', 'Mis tareas')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">Mis tareas</h1>
            <p class="text-secondary mb-0">
                Organiza lo que tienes pendiente
            </p>
        </div>

        <a href="{{ url('/tasks/create') }}" class="btn btn-dark">
            <i class="bi bi-plus-lg me-2"></i>
            Nueva tarea
        </a>

    </div>

    <div class="row g-5">
        @forelse($tasks as $task)

            <div class="col-12 col-md-6 col-lg-4">

                <div class="card shadow-sm">
                    <div class="card-body">

                        <div class="row align-items-center">
                            <div class="col-12 col-md-8">

                                <h5 class="card-title">{{ $task->title }}</h5>
                                <p class="card-text">{{ $task->description }}</p>

                                <p class="text-secondary mb-3">
                                    <i class="bi bi-calendar-event me-1"></i>
                                    {{ $task->due_date?->format('d/m/Y') ?? 'Sin fecha límite' }}
                                </p>

                            </div>

                            <div class="col-12 col-md-4 mt-3 mt-md-0">
                                <div class="d-flex flex-column align-items-md-end gap-3">
                                    @if($task->completed)
                                        <span class="badge text-bg-success mb-3">Completada</span>
                                    @else
                                        <span class="badge text-bg-secondary mb-3">Pendiente</span>
                                    @endif

                                    <div class="d-flex gap-2">
                                        <a href="{{ url('/tasks/' . $task->id . '/edit') }}"
                                            class="btn btn-outline-primary btn-sm" title="editar">
                                            <i class="bi bi-pencil me-1"></i>
                                        </a>

                                        <form method="POST" action="{{ url('/tasks/' . $task->id) }}"
                                            onsubmit="return confirm('¿Eliminar esta tarea?')">

                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="eliminar">
                                                <i class="bi bi-trash me-1"></i>
                                            </button>

                                        </form>

                                        <form method="POST" action="{{ url('/tasks/' . $task->id . '/toggle') }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-outline-success btn-sm"
                                                title="{{ $task->isCompleted() ? 'Marcar pendiente' : 'Marcar completada' }}">
                                                <i
                                                    class="bi {{ $task->isCompleted() ? 'bi-arrow-counterclockwise' : 'bi-check-lg' }}"></i>
                                            </button>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>





                    </div>
                </div>

            </div>

        @empty
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Aun no tienes tareas.</h5>
                    </div>
                </div>
            </div>
        @endforelse
    </div>


@endsection