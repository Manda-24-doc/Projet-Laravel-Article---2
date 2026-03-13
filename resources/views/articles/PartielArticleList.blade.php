<div class="partial-articles"
     data-current-page="{{ $articles->currentPage() }}"
     data-last-page="{{ $articles->lastPage() }}">
    @if ($articles->isEmpty())
            @if (isset($motCle) && $motCle)
                    <div class="text-center text-muted- my-4">
                        <p>Aucun article trouvé pour <span class="text-danger">« {{ $motCle }} » </span></p>
                    </div>
                @else
                    <div class="border mb-3">
                        <p class="text-secondary text-center fs-3 p-3">Aucun article créé pour le moment</p>
                    </div>
                @endif
            @else
                <div class="row">
                    @foreach ($articles as $article)
                        @php
                            $resultaRecherche = isset($motCle) && (stripos($article->titre, $motCle) !== false or stripos($article->created_at, $motCle) !== false) ;
                        @endphp
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 {{ $resultaRecherche}} " data-id="{{ $article->id }}">
                                <div class="border-1 border-secondary text-decoration-none">
                                <div class="card-body">
                                    <a href="{{ route('articles.FormArticleUpdate', $article->id) }}" class="text-decoration-none">
                                        <span class="float-end"><i class="bi bi-pencil-square text-danger fs-4"></i></span>
                                    </a>
                                    <h5 class="card-title {{ $resultaRecherche}} text-primary"> 
                                        <span class="article-title">
                                            {{ $article->titre }} 
                                        </span>
                                        <span class="mx-2"><i class="bi bi-pencil-fill fs-6 modifier-article" 
                                            data-id="{{ $article->id }}" data-titre="{{$article->titre}}" 
                                            data-contenu="{{ $article->contenu }}"></i>
                                        </span>
                                    </h5>                                
                                    <p class="card-text text-dark">{{ $article->contenu }}</p>
                                    @if ($article->categories->isNotEmpty())
                                        <p class="text-muted"> Source: {{ $article->categories->pluck('name')->join(', ') }}</p>
                                    @else
                                        <p class="text-muted"></p>
                                    @endif
                                </div>

                                <div class="float-start mx-3 {{ $resultaRecherche}}">
                                    <p class="text-title text-primary">{{ $article->created_at->format('Y-m-d') }}</p>
                                </div>
                                </div>
                            </div>
                        </div>
                    @endforeach                
                </div>
    @endif
</div>