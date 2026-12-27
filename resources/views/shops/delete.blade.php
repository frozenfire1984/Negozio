<x-main-layout>
    <div class="stack">
        <h1 class="page-title">
            <a class="btn btn_wire page-title__btn" href="{{ route('shops.show', ['id' => $shop->id]) }}">←</a>
            <span class="page-title__content">
                <span class="page-title__label">Удалить магазин</span>
                <span class="page-title__name">{{ $shop->name }}</span>
            </span>
        </h1>
        
        <form class="stack" method="POST" action="{{ route('shops.destroy', ['id' => $shop->id]) }}">
            @csrf
            @method('DELETE')
            
            @if(session('success'))
                <div class="flash-msg">{{ session('success') }}</div>
            @endif
            
            @if($related_lists->isNotEmpty())
                <div>
                    <p>К этому магазину привязаны следующие списки покупок:</p>
                    
                    <ul class="list list_min-gap">
                        @foreach($related_lists as $list)
                            <li class="s-list__item">
                                <a class="s-list__link" href="{{ route('shopping-lists.show', ['id' => $list->id]) }}">
                                    {{ $list->name }}
                                </a>
                                <input type="hidden" name="confirmed_list_ids[]" value="{{ $list->id }}">
                            </li>
                        @endforeach
                    </ul>
                    <p>Вы точно хотите удалить этот магазин?</p>
                </div>
                <hr>
            @endif
            
            <div class="btn-group">
                <button class="btn" type="submit">Удалить</button>
                <a class="btn btn_wire" href="{{ route('shops.show', ['id' => $shop->id]) }}">Отмена</a>
            </div>
        </form>
    </div>
</x-main-layout>