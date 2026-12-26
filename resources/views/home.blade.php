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
        <button type="button" class="btn btn-dark">
            <a href="{{ url('/tasks/create') }}" class="btn btn-dark">
                <i class="bi bi-plus-lg me-2"></i>
                Nueva tarea
            </a>
        </button>
    </div>

    <div class="row g-5">
        @forelse($tasks as $task)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $task->title }}</h5>
                        <p class="card-text">{{ $task->description }}</p>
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