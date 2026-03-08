@extends('layouts.app')

@section('content')
    {{-- formulaire pour modifier une tâche --}}
    <div class="input-field">
        <form action="{{ route('tasks.update', $task) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="text" name="titre" value="{{ $task->titre }}" required>
            <textarea name="description">{{ $task->description }}</textarea>
            <button type="submit" class="add">
                <i class="fa fa-pen"></i> Modifier
            </button>
        </form>
    </div>

@endsection