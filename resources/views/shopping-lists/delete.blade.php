<x-main-layout>
    <div class="stack">
        <h1 class="page-title">
            <span class="page-title__content">
                <span class="page-title__label">Удалить</span>
                <span class="page-title__name">{{ $list->name }}</span>?
            </span>
        </h1>
        
        <form method="POST" action="{{ route('shopping-lists.destroy', ['id' => $list->id]) }}">
            @csrf
            @method('DELETE')
            <div class="btn-group">
                <button class="btn" type="submit">Удалить</button>
                <a class="btn btn_wire" href="{{ url()->previous() }}">Отмена</a>
            </div>
        </form>
    </div>
</x-main-layout>