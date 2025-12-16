<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between mb-6">
                <h2 class="text-2xl font-semibold">Мои карточки</h2>
                <a href="{{ route('cards.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Добавить карточку</a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y">
                    <thead>
                        <tr>
                            <th>Автор</th>
                            <th>Книга</th>
                            <th>Тип</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cards as $card)
                        <tr>
                            <td>{{ $card->author }}</td>
                            <td>{{ $card->title }}</td>
                            <td>{{ $card->type === 'share' ? 'Готов поделиться' : 'Хочу в библиотеку' }}</td>
                            <td>
                                @if($card->status === 'approved') <span class="text-green-600">Опубликована</span>
                                @elseif($card->status === 'rejected') <span class="text-red-600">Отклонена</span>
                                @else <span class="text-gray-600">В архиве</span> @endif
                            </td>
                            <td>
                                @if($card->status === 'rejected')
                                    <p class="text-sm text-red-500">Причина: {{ $card->rejection_reason }}</p>
                                @endif
                                @if(in_array($card->status, ['approved', 'rejected']))
                                    <form method="POST" action="{{ route('cards.archive', $card) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-blue-600">Архивировать</button>
                                    </form>
                                @endif
                                @if($card->status === 'approved')
                                    <form method="POST" action="{{ route('cards.destroy', $card) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 ml-2">Удалить</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>