<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        //Metodo para mostrar los objetos (Task)
        $tasks = Task::latest()->get();

        return view('home', ['tasks' => $tasks]); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Metodo para crear los objetos (Task)
        $validated = $request->validate([
            'title' => 'required|string|max:30',
            'description' => 'nullable|string|max:255',
            'due_date' => 'nullable|date|after_or_equal:today',
        ], [
            'title.required' => 'Debes agregar un titulo.',
            'title.max' => 'El titulo debe ser de maximo 30 caracteres.',
            'description.max' => 'La descripción debe ser de 255 caracteres o menos.',
            'due_date.after_or_equal' => 'La fecha debe ser igual o posterior a hoy'
        ]);


        Task::create($validated);

        return redirect('/')->with('success', 'Tarea colocada');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        //Metodo para preparar y mostrar la interfaz de edición
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        //Metodo para actualizar objetos (Task)
        $validated = $request->validate([
            'title' => 'required|string|max:30',
            'description' => 'nullable|string|max:255',
            'due_date' => 'nullable|date|after_or_equal:today',
        ], [
            'title.required' => 'Debes agregar un titulo.',
            'title.max' => 'El titulo debe ser de maximo 30 caracteres.',
            'description.max' => 'La descripción debe ser de 255 caracteres o menos.'
        ]);

        $task->update($validated);

        return redirect('/')->with('success', 'Tarea actualizada');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        //Metodo para eliminar objetos (Task)
        $task->delete();
        
        return redirect('/')->with('success', 'Tarea actualizada');

    }

    public function toggleCompleted(Task $task)
    {
        if($task->isCompleted()){
            $task->markAsPending();
        } else{
            $task->markAsCompleted();
        }

        return redirect('/');

    }

}
