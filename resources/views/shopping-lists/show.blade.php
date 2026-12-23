<x-main-layout>
    <div class="stack">
        <div class="top-wrapper">
            <h1 class="page-title top-wrapper__page-title">
                <a class="btn btn_wire page-title__btn" href="{{ route('shopping-lists.index') }}">←</a>
                <span class="page-title__content">
                    <span class="page-title__label">Список</span>
                    <span class="page-title__name">{{ $list->name }}</span>
                </span>
            </h1>
            
            <div class="btn-group top-wrapper__actions">
                <a class="btn" href="{{ route('shopping-lists.edit', ['id' => $list->id ]) }}">✎ Редактировать</a>
                {{--<a class="btn" href="{{ route('items.index', ['shopping_list_id' => $list->id ]) }}">Показать все товары</a>--}}
                <a class="btn" href="{{ route('items.create', ['shopping_list_id' => $list->id ]) }}">+ Добавить товар</a>
                <a class="btn btn_wire" href="{{ route('shopping-lists.delete', ['id' => $list->id ]) }}">× Удалить</a>
            </div>
            
            @if($list->shop)
                <dl class="dl-flex top-wrapper__shop">
                    <dt>Магазин:</dt>
                    <dd>{{ $list->shop->display_name ?? $list->shop->name }}</dd>
                </dl>
            @endif
        </div>
        
        @if(session('success'))
            <div class="flash-msg">{{ session('success') }}</div>
        @endif
        
        <div class="stack">
            @if($list->notes)
                <dl class="dl-flex">
                    <dt>Заметки:</dt>
                    <dd>{{ $list->notes }}</dd>
                </dl>
            @endif
            
            <h2 class="page-sub-title">Товары:</h2>
            
            <ul class="list">
                @forelse($items as $item)
                    <li class="s-list__item">
                        <a class="s-list__link" href="{{ route('items.show', ['id' => $item->id]) }}">
                            {{ $item->name }}
                        </a>
                    </li>
                @empty
                    <li>Список покупок пуст</li>
                @endforelse
                <li><a class="btn btn_sm" href="{{ route('items.create', ['shopping_list_id' => $list->id ]) }}">+ Добавить товар</a></li>
            </ul>
        </div>
    </div>
</x-main-layout>