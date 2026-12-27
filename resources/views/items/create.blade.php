<x-main-layout>
    <div class="stack">
        <h1 class="page-title">
            <a class="btn btn_wire page-title__btn" href="{{ route('shopping-lists.show', ['id' => $list->id]) }}">←</a>
            <span class="page-title__content">
                <span class="page-title__label">Новый товар для списка</span>
                <span class="page-title__name">{{ $list->name }}</span>
            </span>
        </h1>
        <form class="form-container" method="POST" action="{{ route('items.store', ['shopping_list_id' => $list->id ]) }}">
            @csrf
            <fieldset class="form-fieldset">
                <legend class="form-fieldset__title">Создать</legend>
                
                @if($shop_name)
                    <div>Для похода в магазин <b>"{{ $shop_name }}"</b></div>
                @endif
                
                <div class="form-row">
                    <label for="name">Название товара</label>
                    <input class="form-input" type="text" name="name" id="name" value="{{ old('name') }}" autocomplete="off" />
                    
                    @error('name')
                    <div class="form-err">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-row">
                    <label for="note">Заметки</label>
                    <textarea class="form-textarea" name="note" id="note">{{ old('note') }}</textarea>
                    
                    @error('note')
                        <div class="form-err">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="btn-group">
                    <button class="btn" type="submit">Создать товар</button>
                    <a class="btn btn_wire" href="{{ route('shopping-lists.show', ['id' => $list->id]) }}">Отмена</a>
                </div>
            </fieldset>
        </form>
    </div>
</x-main-layout>