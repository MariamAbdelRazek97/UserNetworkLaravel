<x-layout>
    <h2>{{ $Client->name }}</h1>
        <div class="bg-gray-200 p-4 rounded">
            <p><strong>Skill Level :</strong>{{ $Client->skill }}</p>
             <p><strong>About me:</strong></p>
             <p>{{ $Client->bio }}</p>
        </div>
          <div class="border-2 border-dashed bg-white px-4 pb-4 my-4 rounded">
            <h3>Address Information</h3>
            <p><strong>Address Name:</strong>{{ $Client->adress->name}}</p>
            <p><strong>Location:</strong>{{ $Client->adress->location}}</p>
            <p><strong>About Address</strong></p>
            <p>{{$Client->adress->description }}</p>
        </div>
        <form action="{{ route('Users.delete',$Client->id) }}" method="POST">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn my-4">Delete Client</button>
        </form>
</x-layout>