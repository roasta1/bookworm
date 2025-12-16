<!-- Dashboard Link -->
<x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
    Главная
</x-nav-link>

<!-- Cards Link -->
<x-nav-link :href="route('cards.index')" :active="request()->routeIs('cards.*')">
    Мои карточки
</x-nav-link>

<!-- Admin Panel -->
@if(auth()->check() && auth()->user()->name === 'admin')
    <x-nav-link :href="route('admin.cards.index')" :active="request()->routeIs('admin.*')">
        Админка
    </x-nav-link>
@endif