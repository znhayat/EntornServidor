<div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg">
    <div class="p-6 text-gray-900 dark:text-gray-100">
        <div class="flex justify-between mb-4">
            <div class="font-medium">{{ $title }}</div>
            <a href="{{ $createRoute }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
               Afegir {{ $itemName }}
            </a>
        </div>

        @if($items->count())
            <table class="min-w-full text-left">
                <thead>
                    <tr>
                        @foreach($columns as $col)
                            <th class="px-3 py-2">{{ $col }}</th>
                        @endforeach
                        <th class="px-3 py-2">Accions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr class="border-t">
                            @foreach($fields as $field)
                                <td class="px-3 py-2">{{ $item->$field }}</td>
                            @endforeach
                            <td class="px-3 py-2 space-x-3">
                                <a href="{{ route($editRoute, $item) }}"
                                   class="text-indigo-600 hover:underline">Editar</a>
                                <form action="{{ route($deleteRoute, $item) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline"
                                            onclick="return confirm('Eliminar?')">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4">
                {{ $items->links() }}
            </div>
        @else
            <p>No hi ha {{ $itemName }}.</p>
        @endif
    </div>
</div>
