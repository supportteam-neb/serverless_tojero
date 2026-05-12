<ul>
    @foreach($childs as $child)
        <li>
            {{ $child->name }}
        @if(count($child->articleTojeros) > 0)
            <ul>
            @foreach($child->articleTojeros as $article)
                    @if($article->archive == 0)
                <li id="articlecontent">
                    <a id="artcontent" class="art_{{$article->id}}" href="?view={{$article->id}}" data-id="{{$article->id}}"> {{ $article->title }}</a>
                </li>
                    @endif
                @endforeach
            </ul>
                @endif
            @if(count($child->childs))
                @include('userguide/manageChild',['childs' => $child->childs])
            @endif
        </li>
    @endforeach
</ul>
