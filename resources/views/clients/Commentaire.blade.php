    <hr>
        <div class="p-3 comment-list">   
            @if ($commentaires->isNotEmpty())                                
                @foreach ($commentaires as $commentaire)
                    <p><strong class="me-4 text-primary">{{ $commentaire->client->pseudo }}</strong> 
                        {{ $commentaire->contenu }} <span class="float-end text-muted" style="font-size: 12px">
                            <i>{{ $commentaire->created_at->format('Y-m-d') }}</i></span>
                    </p>
                @endforeach
            @else
                <p class="text-muted text-center">Aucun commentaire pour le moment</p>
            @endif   
        </div>

        <!--
        <form>
            <div class="d-flex justify-content-between p-2">
                <textarea name="commentaire" rows="1" class="w-100 me-1 form-control h-100 px-2" placeholder="Ecrire votre commentaire ..." required></textarea>
                <button type="button" class="ajoutComment btn btn-primary"><i class="bi bi-caret-right"></i></button>
            </div>
        </form>     
        -->           