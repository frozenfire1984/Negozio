<x-main-layout>
    <div class="stack">
        <h1 class="page-title">
            <a class="btn btn_wire page-title__btn" href="{{ route('shopping-lists.show', ['id' => $list->id]) }}">←</a>
            <span class="page-title__content">
                <span class="page-title__label">Удалить</span>
                <span class="page-title__name">{{ $list->name }}</span>?
            </span>
        </h1>
        
        @if(session('warning'))
            <div class="flash-msg flash-msg_warning">{{ session('warning') }}</div>
        @endif
        
        @if($related_items->isNotEmpty())
            <div>
                <p>
                    В этом списке находятся товары.
                    Что бы удалить этот список, сперва удалите товары или перенесите их в другой список
                </p>
                
                <ul class="list list_min-gap">
                    @foreach($related_items as $item)
                        <li class="s-list__item">
                            <a class="s-list__link" href="{{ route('items.show', ['id' => $item->id]) }}">
                                {{ $item->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form method="POST" action="{{ route('shopping-lists.destroy', ['id' => $list->id]) }}">
            @csrf
            @method('DELETE')
            <div class="btn-group">
                <button class="btn" type="submit" @disabled($related_items->isNotEmpty())>Удалить</button>
                <a class="btn btn_wire" href="{{ route('shopping-lists.show', ['id' => $list->id]) }}">Отмена</a>
            </div>
        </form>
    </div>
</x-main-layout>