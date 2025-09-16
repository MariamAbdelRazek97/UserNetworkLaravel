<x-layout>
  <form action="{{ route('Users.store') }}" method="POST">
    @csrf
    <h2>Create a New Client</h2>

    <label for="name">Client Name:</label>
    <input 
        type="text" 
        id="name" 
        name="name" 
        value="{{ old('name') }}" 
        class="bg-white border rounded p-2"
        required
    >

    <label for="skill">Client Skill (0-100):</label>
    <input 
        type="number" 
        id="skill" 
        name="skill" 
        value="{{ old('skill') }}"
        class="bg-white border rounded p-2"
        required
    >

    <label for="bio">Biography:</label>
    <textarea
        rows="5"
        id="bio" 
        name="bio" 
        required
        class="bg-white border rounded p-2"
    >{{ old('bio') }}</textarea>

    <label for="adress_id">Address:</label>
    <select id="adress_id" name="adress_id" required class="bg-white border rounded p-2">
        <option value="" disabled {{ old('adress_id') ? '' : 'selected' }}>Select an Address</option>
        
        @foreach($addresses as $address)
            <option value="{{ $address->id }}" {{ $address->id==old('adress_id')?'selected':'' }}>
                {{ $address->name}}
            </option>
        @endforeach
    </select>

    <button type="submit" class="btn mt-4">Create Client</button>

    <!-- validation errors -->
    @if ($errors->any())
      <div class="text-red-500 mt-2">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif
  </form>
</x-layout>