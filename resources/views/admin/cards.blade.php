<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-2xl font-semibold mb-6">Модерация карточек</h2>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y">
                    <thead>
                        <tr>
                            <th>Пользователь</th>
                            <th>Автор</th>
                            <th>Книга</th>
                            <th>Тип</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cards as $card)
                        <tr>
                            <td>{{ $card->user->full_name }}</td>
                            <td>{{ $card->author }}</td>
                            <td>{{ $card->title }}</td>
                            <td>{{ $card->type === 'share' ? 'Готов поделиться' : 'Хочу в библиотеку' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.cards.approve', $card) }}" class="inline">
                                    @csrf
                                    <x-primary-button>Одобрить</x-primary-button>
                                </form>
                                <form method="POST" action="{{ route('admin.cards.reject', $card) }}" class="inline ml-2">
                                    @csrf
                                    <input type="text" name="reason" placeholder="Причина отклонения" required class="border rounded px-2 py-1">
                                    <x-danger-button type="submit">Отклонить</x-danger-button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>