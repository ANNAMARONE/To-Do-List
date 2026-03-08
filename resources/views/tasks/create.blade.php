{{-- Formulaire pour créer une tâche --}}
<div class="input-field">
    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        <input type="text" name="titre" placeholder="Ajouter un titre" required>
        <textarea name="description" placeholder="Ajouter une description">
                </textarea>
        <button type="submit" class="add">
            <i class="fa fa-plus"></i> Ajouter
        </button>
    </form>
</div>