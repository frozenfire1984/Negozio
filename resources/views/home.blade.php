<x-main-layout>
    <div class="entry-actions">
        @auth
            <a class="btn" href="{{ route('shopping-lists.create') }}">Создать список покупок</a>
            <span class="entry-actions__text-separator">Или</span>
            <a class="btn" href="{{ route('shopping-lists.index') }}">Посмотреть мои списки</a>
        @else
            <a class="btn" href="{{ route('login') }}">Войти</a>
            <span class="entry-actions__text-separator">Или</span>
            <a class="btn" href="{{ route('register') }}">Зарегистрироваться</a>
        @endauth
    </div>
</x-main-layout>