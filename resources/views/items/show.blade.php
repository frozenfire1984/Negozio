<x-main-layout>
    <div class="stack">
        
        <div class="top-wrapper">
            <h1 class="page-title top-wrapper__page-title">
                <a class="btn btn_wire page-title__btn" href="{{ route('shopping-lists.show', ['id' => $list->id]) }}">←</a>
                <span class="page-title__content">
                    <span class="page-title__label">Товар</span>
                    <span class="page-title__name">{{ $item->name }}</span>
                </span>
            </h1>
            
            <div class="btn-group top-wrapper__actions">
                <a class="btn" href="{{ route('items.edit', ['id' => $item->id ]) }}">✎ Редактировать</a>
                <a class="btn" href="{{ route('items.transfer', ['id' => $item->id ]) }}">→ Перенести в другой список</a>
                
                <a class="btn btn_wire" href="{{ route('items.delete', ['id' => $item->id ]) }}">× Удалить товар</a>
            </div>
        </div>
        
        @if(session('success'))
            <div class="flash-msg">{{ session('success') }}</div>
        @endif
        
        @if($item->note)
            <dl class="dl-flex">
                <dt>Заметки:</dt>
                <dd>{{ $item->note }}</dd>
            </dl>
        @endif
        
        @if($list)
            <dl class="dl-flex">
                <dt>Список:</dt>
                <dd>{{ $list->name }}</dd>
            </dl>
        @endif
        
        @if($shop_name)
            <dl class="dl-flex">
                <dt>Магазин:</dt>
                <dd>{{ $shop_name }}</dd>
            </dl>
        @endif
    </div>
</x-main-layout>