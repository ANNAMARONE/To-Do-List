@extends('layouts.app')

@section('content')

    <div class="input-field">
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf
            <input type="text" name="titre" placeholder="Ajouter un titre" required>
            <textarea name="description" placeholder="Ajouter une description (optionnel)">

                    </textarea>
            <button type="submit" class="add">
                <i class="fa fa-plus"></i> Ajouter
            </button>
        </form>
    </div>

    <div class="uncomp-tasks">
        <h2>Tâches en cours</h2>
        <ul class="items">
            @foreach($tasks->where('statut', 'en_cours') as $task)
                <li class="item">
                    <h3>{{ $task->titre }}</h3>
                    <p>{{ $task->description }}</p>

                    <div class="actions">
                        <form action="{{ route('tasks.update', $task) }}" method="POST" style="display:inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="statut" value="terminé">
                            <button type="submit" class="check" title="Marquer comme terminé">
                                <i class="fa fa-check" style="color: green;"></i>
                            </button>
                        </form>
                        <a href="{{ route('tasks.edit', $task) }}" class="edit" title="Modifier">
                            <i class="fa fa-pen"></i>
                        </a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="trash" title="Supprimer">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Tâches terminées --}}
    <div class="comp-tasks">
        <h2>Tâches terminées</h2>
        <ul class="items">
            @foreach($tasks->where('statut', 'terminé') as $task)
                <li class="item">
                    <span>
                        <h3>{{ $task->titre }}</h3>
                        <p>{{ $task->description }}</p>
                    </span>

                    <div class="actions">
                        <form action="{{ route('tasks.update', $task) }}" method="POST" style="display:inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="statut" value="en_cours">
                            <button type="submit" class="check" title="Remettre en cours">
                                <i class="fa fa-rotate-left" style="color: orange;"></i>
                            </button>
                        </form>
                        <a href="{{ route('tasks.edit', $task) }}" class="edit" title="Modifier">
                            <i class="fa fa-pen"></i>
                        </a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="trash" title="Supprimer">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>

@endsection