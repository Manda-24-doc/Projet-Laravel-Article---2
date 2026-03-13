@php
    // Palette de couleurs pour les 3 premiers groupes
    $couleurs = [
        0 => 'table-success',
        1 => 'table-warning', 
        2 => 'table-info',    
    ];
@endphp

<table class="table text-center">
    <thead>
        <tr class="table-dark">
            <th>Titre</th>
            <th>Réactions</th>
            <th>Commentaires</th>
            <th>Auteur</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($articleClassements as $article)
            @php
                $rang = $topPopularites->search($article->popularite_totale);
                $class = $rang !== false && isset($couleurs[$rang]) ? $couleurs[$rang] : 'table-light';
            @endphp
            <tr class="{{ $class }}">
                <td>{{ $article->titre }}</td>
                <td>
                    <span class="me-1 badge bg-primary">{{$article->likes_count}} <i class="bi bi-hand-thumbs-up-fill"></i></span>
                    <span class="badge bg-danger">{{$article->dislikes_count}} <i class="bi bi-hand-thumbs-down"></i> </span>
                </td>
                <td>{{ $article->commentaires_count }}</td>
                <td>{{ $article->user->name }}</td>
            </tr>
        @endforeach
    </tbody>