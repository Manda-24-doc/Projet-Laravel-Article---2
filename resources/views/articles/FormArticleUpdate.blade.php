<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <title>Mise à jour des article</title>
</head>
<body class="bg-light">
    <div class="container mt-5">
        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <li>{{$error}}</li>
                @endforeach
            </div>
        @endif

        @if (session('ArticleUpdateSuccess'))
            <div class="alert alert-success">
                {{ session('ArticleUpdateSuccess') }}
            </div>
        @endif
        
        <h1 class="mb-4 text-center text-primary fs-3">Modification de l'article</h1>
        <div class="card">
            <div class="p-4">
                <div class="">

                    <form method="POST" action="{{ route('articles.UpdateArticle', $article->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="titre" class="form-label">Titre</label>
                            <input type="text" name="titre" class="form-control" id="titre" value="{{ old('titre', $article->titre) }}">
                        </div>

                        <div class="mb-3">
                            <label for="contenu" class="form-label">Contenu</label>
                            <textarea name="contenu" class="form-control" id="contenu">{{ old('contenu', $article->contenu) }}</textarea>
                        </div>
    
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Catégorie</label>
                            <select name="category_id[]" class="form-select" multiple>
                                @foreach($categories as $cat)
                                    <option value="{{$cat->id}}" {{ $article->categories->contains($cat->id) ? 'selected':'' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">Vous pouvez sélectionner une ou plusieurs catégorie</small>
                        </div>                        

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        </div>
                    </form>
                    <form action="{{ route('articles.DeleteArticle', $article->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger float-end" type="submit">Supprimer</a>
                    </form>                    
                </div>
            </div>
        </div>
        <a class="btn btn-primary align-items-center float-end mt-3 mb-3" href="{{ route('articles.index') }}">Liste des articles</a>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.js') }}"></script>
</body>
</html>