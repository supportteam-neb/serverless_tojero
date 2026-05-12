
@if(count($childs) > 0)
    <ol class="dd-list ">
        @foreach($childs as $child)
            <li class="dd-item" data-id="{{ $child->id }}" >
                <div class="dd-handle" >{{ $child->name }}</div>

                <div class="dd-option-handle">
                    <a title="Edit" href="{{ route('categories.edit', $child->id) }}"> <i class="fas fa-edit"></i></a>
                    <form action="{{ route('categories.destroy',$child->id) }}" method="POST" style="display: inline-block;">
                        @method('DELETE')
                        @csrf
                        <button style="background: none;padding: 0;vertical-align: baseline;" class="btn" title="Edit"  type="submit" onclick="return confirm('Are you sure you want to DELETE ID:' +{{$child->id}}+'?')"> <i class="fas fa-trash" style="color: #d52a1a;"></i></button>

                    </form>
                </div>
                @if(count($child->childs))
                @include('userguide/indexchild',['childs' => $child->childs])
                @endif
            </li>
        @endforeach
    </ol>
@endif
