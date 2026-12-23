<x-main-layout>
    <div class="stack">
        <h1 class="page-title">
            <span class="page-title__label">Редактировать магазин</span>
            <span class="page-title__name">{{ $shop->name }}</span>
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
                <div class="btn-group">
                    <button form="form-delete" class="btn" type="submit">Удалить</button>
                    <a class="btn btn_wire" href="{{ url()->previous() }}">Отмена</a>
                </div>
            @endif
            
            
        </form>
        
        
    </div>
</x-main-layout>