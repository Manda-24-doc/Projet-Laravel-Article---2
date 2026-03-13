<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{csrf_token()}}">
    <title>Créer un article</title>    
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="text-primary">Créer un nouveau article</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="d-flex justify-content-center align-items-center" id="message"></div>
    <form method="POST" id="formCreerArticle">
        <div class="mb-3">
            <label for="titre" class="form-label">Titre</label>
            <input type="text" name="titre" class="form-control" id="titre">
        </div>

        <div class="mb-3">
            <label for="contenu" class="form-label">Contenu</label>
            <textarea name="contenu" class="form-control" id="contenu"></textarea>
        </div>

        <!--
            On remplace cette formulaire par l'insertion de l'utilisateur qui est connecté $user.
            <div class="mb-3">
                <label for="user_id" class="form-label">Utilisateur</label>
                <input type="number" name="user_id" class="form-control" id="user_id" value="1">
            </div>
        -->
        
        <div class="mb-3">
            <label for="categories" class="form-label">Catégorie</label>
            <select name="categories[]" class="form-select" multiple>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ in_array($cat->id, old('categories', [])) ? 'selected':'' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <small class="form-text text-muited">Vous pouvez sélectionner une ou plusieurs catégorie</small>
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Créer</button>
            <a class="btn btn-primary align-items-center float-end" href="{{ route('articles.index') }}">Liste des articles</a>
        </div>
    </form>

    <script src="{{ asset('js/bootstrap.bundle.js') }}"></script>
    <script src="{{ asset('JavaScript/User.creerArticle.js') }}"></script>
</div>
</body>
</html>
