<x-layout>
    <h2>Currently Available Users</h2>
    <ul>
        @foreach ($items as $item)
            <li>
                <x-card href="{{ route('Users.show',$item->id) }}" :highlight="$item['skill']>70">
                    <div>
                        <h3>{{ $item->name}}</h3>
                        <p>{{ $item->adress->name }}</p>
                    </div>
                </x-card>
            </li>
        @endforeach
    </ul>
    {{ $items->links() }}
</x-layout>