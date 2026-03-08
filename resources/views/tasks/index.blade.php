@extends('layouts.app')

@section('content')

    @include('tasks.create')

    {{-- afficher les tâches en cours --}}
    <div class="taches-en_cours">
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

    {{-- Afficher les tâches terminées --}}
    <div class="taches-termine">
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