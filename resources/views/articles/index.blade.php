<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap-icon/bootstrap-icons.css') }}">
    <title>Listes des articles</title>
</head>
<body class="bg-light">
    <div class="container mt-5">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif        

        @if (session('DeleteSuccess'))
            <div class="alert alert-success">
                {{ session('DeleteSuccess') }}
            </div>
        @endif

        @if (Auth::check())
            <p class="fs-3 text-primary text-center mb-2"> Vous êtes le bienvenue 
                <a href="{{ route('user.FormProfile') }}" class="text-decoration-none">
                    <strong>{{ Auth::user()->email }}</strong>
                </a>
            </p>
            <div class="text-center">
                @if ($photo)                    
                    <img src="{{ asset('storage/'. $photo) }}" class="rounded-circle" 
                    alt="Photo" width="10%" height="100px">                    
                @else
                <img src="{{ asset('images/M.jpg') }}" 
                class="rounded-circle" alt="Photo" width="10%" height="100px">                    
                @endif
            </div>            

            <div class="text-center">
                <p>Votre Bio: <strong class="text-secondary">{{ ($bio) }}</strong></p>
                <p>Téléphone: <strong class="text-secondary">{{ ($numero) }}</strong></p>    
            </div>
        @endif

        <h1 class="mb-4 text-primary text-center">Listes des articles</h1>

        <form class="mb-3" role="search" method="GET">
            <div class="d-flex justify-content-center">
                <div class="input-group w-50">
                    <input name="motCle" class="motCle form-control" value="{{ $motCle ?? '' }}" type="search" placeholder="Recherche ..." aria-label="Search">
                    <span class="input-group-text">
                        <span class="bi bi-search"></span>
                    </button>                                                                  
                </div>
            </div>
        </form>

        <form  method="get" class="mb-3 d-flex justify-content-center">
            <select name="tri" id="tri" class="form-select w-25 d-inline-block mx-3">
                <option value="">-- Trier par --</option>
                <option value="recent" {{ request('tri') == 'recent' ? 'selected':'' }}>Date la plus récente</option>
                <option value="ancien" {{ request('tri') == 'ancien' ? 'selected':'' }}>Date la plus ancienne</option>
                <option value="titre_asc" {{ request('tri') == 'titre_asc' ? 'selected':'' }}>Titre A-Z</option>
                <option value="titre_desc" {{ request('tri') == 'titre_desc' ? 'selected':'' }}>Titre Z-A</option>
            </select>

            <input type="hidden" name="motCle" value="{{ request('motCle') }}">
        </form>
        
        <div id="articles-container" data-current-page="{{$articles->currentPage()}}" 
            data-last-page="{{ $articles->lastPage() }}">
            @include('articles.PartielArticleList', ['articles'=>$articles, 'motCle'=>$motCle])
        </div>

        <div class="text-center my-3" style="display: none" id="chargement">
            <span>Chargement...</span>
        </div>
        
        <div class="my-3" id="classementArticle">
            <button class="btn btn-danger" id="boutonClassement">Classement des articles</button>
            <div class="ListesArticleAimer my-2">
                
            </div>
        </div>

        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('articles.create') }}" class="btn btn-primary">Créer un article</a>
            <form action="{{ route('logout')}}" method="POST">
                @csrf
                <button class="btn btn-primary" type="submit">Déconnexion</button>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalModifierArticle" tabindex="-1" aria-labelledby="modalModifierArticleLabe" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalModifierArticleLabel">Modifier l'article</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <form id="formModifierArticle">
                        <input type="hidden" name="id" id="articleId">
            
                        <div class="mb-3">
                            <label for="titre" class="form-label">Titre</label>
                            <input type="text" class="form-control" id="titreArticle" name="titre">
                        </div>
            
                        <div class="mb-3">
                            <label for="contenu" class="form-label">Contenu</label>
                            <textarea class="form-control" id="contenuArticle" name="contenu" rows="3"></textarea>
                        </div>
            
                        <div id="messageUpdate"></div>
            
                        <button type="submit" class="btn btn-success w-100">Mettre à jour</button>
                    </form>
                </div>
            </div>
        </div>
    </div>  

    <script src="{{ asset('js/bootstrap.bundle.js') }}"></script>
    <script src="{{asset('JavaScript/User.ModfierRapide.js')}}"></script>
    <script src="{{ asset('JavaScript/User.chargementArticle.js') }}"></script>
    <script src="{{ asset('JavaScript/User.classement.js') }}"></script>
</body>
</html>