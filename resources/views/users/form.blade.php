@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('users.index') }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
            &larr; Back to List
        </a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">
            {{ isset($user) ? 'Edit User' : 'Create New User' }}
        </h1>
    </div>

    <div class="bg-white shadow-md rounded-xl p-6">
        <form action="{{ isset($user) ? route('users.update', $user->id) : route('users.store') }}" method="POST">
            @csrf
            @if(isset($user))
                @method('PUT')
            @endif

            <div class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border @error('name') border-red-500 @enderror">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border @error('email') border-red-500 @enderror">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password {{ isset($user) ? '(Leave blank to keep current)' : '' }}</label>
                    <input type="password" name="password" id="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border @error('password') border-red-500 @enderror">
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div id="hobbies-container">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Hobbies</label>
                    <div id="hobbies-list" class="space-y-2">
                        @if(isset($user) && count($user->hobbies) > 0)
                            @foreach($user->hobbies as $hobby)
                                <div class="flex gap-2 hobby-item">
                                    <input type="text" name="hobbies[]" value="{{ $hobby->name }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                                    <button type="button" class="remove-hobby text-red-500 hover:text-red-700 font-bold px-2">X</button>
                                </div>
                            @endforeach
                        @else
                            <div class="flex gap-2 hobby-item">
                                <input type="text" name="hobbies[]" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border" placeholder="e.g. Reading">
                                <button type="button" class="remove-hobby text-red-500 hover:text-red-700 font-bold px-2">X</button>
                            </div>
                        @endif
                    </div>
                    <button type="button" id="add-hobby" class="mt-2 text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                        + Add Another Hobby
                    </button>
                </div>
            </div>

            <div class="mt-8">
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg shadow-md transition duration-150">
                    {{ isset($user) ? 'Update User' : 'Save User' }}
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const hobbiesList = document.getElementById('hobbies-list');
        const addHobbyBtn = document.getElementById('add-hobby');

        addHobbyBtn.addEventListener('click', function() {
            const div = document.createElement('div');
            div.className = 'flex gap-2 hobby-item';
            div.innerHTML = `
                <input type="text" name="hobbies[]" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border" placeholder="New hobby">
                <button type="button" class="remove-hobby text-red-500 hover:text-red-700 font-bold px-2">X</button>
            `;
            hobbiesList.appendChild(div);
        });

        hobbiesList.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-hobby')) {
                if (hobbiesList.querySelectorAll('.hobby-item').length > 1) {
                    e.target.closest('.hobby-item').remove();
                } else {
                    e.target.closest('.hobby-item').querySelector('input').value = '';
                }
            }
        });
    });
</script>
@endsection
