<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-2xl font-semibold">Создать карточку</h2>
                    <form method="POST" action="{{ route('cards.store') }}">
                        @csrf
                        <div class="mt-4">
                            <x-input-label for="author" value="Автор" />
                            <x-text-input id="author" class="block mt-1 w-full" type="text" name="author" required />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="title" value="Название книги" />
                            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" required />
                        </div>
                        <div class="mt-4">
                            <label class="block">
                                <input type="radio" name="type" value="share" required> Готов поделиться
                            </label>
                            <label class="block mt-2">
                                <input type="radio" name="type" value="want" required> Хочу в свою библиотеку
                            </label>
                        </div>
                        <div class="mt-6">
                            <x-primary-button>Отправить</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>