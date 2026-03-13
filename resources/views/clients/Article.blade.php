<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('CascadeStyleSheet/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap-icon/bootstrap-icons.css') }}">        
    <title>Listes des articles</title>
</head>
<body class="bg-light">    
    <div class="container">
        @if (Auth::guard('client')->check())
            <p class="fs-3 text-black text-center mb-5 mt-4"> Vous êtes le bienvenue
               <strong class="text-primary">{{ Auth::guard('client')->user()->email }}</strong>
            </p>
        @endif
        <div class="text-primary mb-3 fs-1">Toutes les articles :</div>
        <div class="row">
            @foreach ($articles as $article)            
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title text-primary"> {{ $article->titre }}</h5>
                            <p class="card-text text-dark"> Contenu: {{ $article->contenu }}</p>
                            @if ($article->categories->isNotEmpty())
                                <p class="text-muted"> Catégorie: {{ $article->categories->pluck('name')->join(', ') }}</p>
                            @else
                                <p class="text-muted"> Catégorie: Aucune</p>
                            @endif
                        </div>
                                                
                        <div class="mx-3 mb-3"> 
                            <p class="text-title text-primary float-end">{{ $article->created_at->format('Y-m-d') }}</p>                                                                                                                                         
                            <div class="d-flex">
                                    @php
                                        $clientReaction = $article->reactions->where('client_id', $client->id)->first();
                                    @endphp
                                    
                                    <span class="reaction-count text-muted me-2">{{ $article->reactions_count ?: '' }}</span>

                                    <button type="button"
                                            data-article="{{ $article->id }}"
                                            data-type="like"
                                            class="btn like-btn {{ $clientReaction && $clientReaction->type === 'like' ? 'btn-success':'btn-outline-success' }}">
                                        <i class="mx-1 bi bi-hand-thumbs-up"></i>
                                    </button>

                                    <button type="button"
                                            data-article="{{ $article->id }}"
                                            data-type="dislike"
                                            class="btn dislike-btn {{ $clientReaction && $clientReaction->type === 'dislike' ? 'btn-danger':'btn-outline-danger' }}">
                                        <i class="mx-1 bi bi-hand-thumbs-down"></i>
                                    </button>

                            </div>                              
                            <!-- Afficher les noms ou pseudo des personnes qui ont réagi l'article
                                <p class="text-muted mt-5">                                 
                                    @foreach ($article->reactions as $reaction)
                                        {{ $reaction->client->pseudo }}
                                        
                                    @endforeach
                                </p>
                            -->
                            <p class="mt-5 my-2 text-center text-muted">
                                <a href="#" data-article="{{ $article->id }}" class="load-contenu text-decoration-none text-secondary">
                                    <span id="nbrComment">{{ $article->commentaires_count != '0' ? $article->commentaires_count:'' }}</span> 
                                    <i class="text-muted bi bi-chat-square"></i>
                                </a>
                            </p>

                            <div id="comments-container-{{ $article->id }}">
                                <div class="comment-list"></div>
                            </div>

                            <form>
                                <div class="d-flex justify-content-between p-2">
                                    <textarea name="commentaire" rows="1" class="w-100 me-1 form-control h-100 px-2" placeholder="Ecrire votre commentaire ..." required></textarea>
                                    <button type="button" data-article="{{ $article->id }}" class="ajoutComment btn btn-primary"><i class="bi bi-caret-right"></i></button>
                                </div>
                            </form>

                        </div>                        
                    </div>
                </div>
            @endforeach
            <div class="d-flex justify-content-center mt-2">{{ $articles->links() }}</div>                
        </div>

        <div class="py-3">
            <form id="deconnexion">                
                <button class="btn btn-primary" type="button">Déconnexion</button>
            </form>
        </div>
    </div>
    <script src="{{ asset('js/bootstrap.bundle.js') }}"></script>
    <script src="{{ asset('JavaScript/Client.reaction.js') }}"></script>
    <script src="{{ asset('JavaScript/Client.comment.js') }}"></script>    
    <script src="{{ asset('JavaScript/Client.ajouterComment.js') }}"></script>
    <script src="{{ asset('JavaScript/Client.deconnexion.js') }}"></script>
</body>
</html>