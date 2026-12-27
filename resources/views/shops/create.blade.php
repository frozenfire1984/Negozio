<x-main-layout>
    <div class="stack">
        <h1 class="page-title">
            <a class="btn btn_wire page-title__btn" href="{{ route('shops.index') }}">←</a>
            Добавить новый магазин
        </h1>
        
        <form class="form-container" method="POST" action="{{ route('shops.store') }}">
            <fieldset class="form-fieldset">
                
                <legend class="form-fieldset__title">Создать</legend>
                
                @csrf
                
                <div class="form-row">
                    <label for="name">Имя</label>
                    <input class="form-input" type="text" name="name" id="name" value="{{ old('name') }}" autocomplete="off" />
                    
                    @error('name')
                        <div class="form-err">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-row">
                    <label for="display_name">Отображаемое имя</label>
                    <input class="form-input" type="text" name="display_name" id="display_name" value="{{ old('display_name') }}" />
                    
                    @error('display_name')
                        <div class="form-err">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-row">
                    <label for="address">Адрес</label>
                    <textarea class="form-textarea" name="address" id="address">{{ old('address') }}</textarea>
                    
                    @error('address')
                        <div class="form-err">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="btn-group">
                    <button class="btn" type="submit">Создать</button>
                    <a class="btn btn_wire" href="{{ route('shops.index') }}">Отмена</a>
                </div>
            </fieldset>
        </form>
    </div>
</x-main-layout>