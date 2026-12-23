<x-main-layout>
    <div class="stack">
        <div class="top-wrapper top-wrapper_align-center">
            <h1 class="page-title top-wrapper__page-title">Список магазинов</h1>
            
            <div class="btn-group top-wrapper__actions">
                <a class="btn" href="{{ route('shops.create') }}">+ Добавить магазин</a>
            </div>
        </div>
        
        @if(session('success'))
            <div class="flash-msg">{{ session('success') }}</div>
        @endif

        <ul class="list">
            @forelse($shops as $shop)
                <li class="s-list__item">
                    <a class="s-list__link" href="{{ route('shops.show', ['id' => $shop->id]) }}">
                        {{ $shop->display_name ?? $shop->name }}
                    </a>
                </li>
            @empty
                <li>Список магазинов пуст</li>
            @endforelse
        </ul>
    </div>
</x-main-layout>