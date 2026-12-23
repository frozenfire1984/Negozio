<x-main-layout>
    <div class="stack">
        <div class="top-wrapper top-wrapper_align-center">
            <h1 class="page-title top-wrapper__page-title">
                <a class="btn btn_wire page-title__btn" href="{{ route('shops.index') }}">←</a>
                <span class="page-title__content">
                    <span class="page-title__label">Магазин</span>
                    <span class="page-title__name">{{ $shop->name }}</span>
                </span>
            </h1>
            
            <div class="btn-group top-wrapper__actions">
                <a class="btn" href="{{ route('shops.edit', ['id' => $shop->id ]) }}">✎ Редактировать</a>
                <a class="btn btn_wire" href="{{ route('shops.delete', ['id' => $shop->id ]) }}">× Удалить</a>
            </div>
        </div>
        
        <section class="stack">
            @if(session('success'))
                <div class="flash-msg">{{ session('success') }}</div>
            @endif
                
            <dl class="dl-flex">
                <dt>Название:</dt>
                <dd>{{ $shop->name }}</dd>
            </dl>
            
            @if($shop->display_name)
                <dl class="dl-flex">
                    <dt>Отображаемое название:</dt>
                    <dd>{{ $shop->display_name }}</dd>
                </dl>
            @endif
            
            @if($shop->address)
                <dl class="dl-flex">
                    <dt>Адрес:</dt>
                    <dd>{{ $shop?->address }}</dd>
                </dl>
            @endif
        </section>
    </div>
</x-main-layout>