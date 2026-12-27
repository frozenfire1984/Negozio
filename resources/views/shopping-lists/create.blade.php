<x-main-layout>
    <div class="stack">
        <h1 class="page-title">
            @if(rtrim(request()->header('referer') ?? '', '/') !== rtrim(route('home'), '/'))
                <a class="btn btn_wire page-title__btn" href="{{ route('shopping-lists.index') }}">←</a>
            @endif
            Создать новый список покупок
        </h1>
        <form class="form-container" method="POST" action="{{ route('shopping-lists.store') }}">
            @csrf
            <fieldset class="form-fieldset">
                <legend class="form-fieldset__title">Создать</legend>
                
                <div class="form-row">
                    <label for="name">Имя</label>
                    <input list="dev-data" class="form-input" type="text" name="name" id="name" value="{{ old('name') }}" autocomplete="off" />
                    
                    @error('name')
                        <div class="form-err">{{ $message }}</div>
                    @enderror
                    
                    <datalist id="dev-data">
                        <option>Список покупок для </option>
                    </datalist>
                </div>
                
                @if($shops->isNotEmpty())
                    <div class="form-row">
                        <label for="shop_id">Магазин</label>
                        
                        <select class="form-input" id="shop_id" name="shop_id">
                            <option value="">Без магазина</option>
                            @foreach($shops as $shop)
                                <option value="{{$shop->id}}" {{ $shop->id == old('shop_id') ? 'selected' : null }}>
                                    {{ $shop->display_name ?? $shop->name }}
                                </option>
                            @endforeach
                        </select>
                        
                        @error('shop_id')
                            <div class="form-err">{{ $message }}</div>
                        @enderror
                    </div>
                @endif
                
                <div class="form-row">
                    <label for="notes">Заметки</label>
                    <textarea class="form-textarea" name="notes" id="notes">{{ old('notes') }}</textarea>
                    
                    @error('notes')
                        <div class="form-err">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="btn-group">
                    <button class="btn" type="submit">Создать</button>
                    
                    @if(rtrim(request()->header('referer') ?? '', '/') === rtrim(route('home'), '/'))
                        <a class="btn btn_wire" href="{{ route('home') }}">Отмена</a>
                    @else
                        <a class="btn btn_wire" href="{{ route('shopping-lists.index') }}">Отмена</a>
                    @endif
                </div>
            </fieldset>
        </form>
    </div>
</x-main-layout>