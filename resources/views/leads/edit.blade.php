@extends('layouts.app')

@section('title', 'Edit Lead')

@section('content')

<div class="bg-white shadow-xl rounded-2xl p-10 max-w-3xl mx-auto">

    <h2 class="text-3xl font-bold text-center mb-6 text-gray-800">
        Edit Lead
    </h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-6">
            <ul class="list-disc ml-6">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('leads.update', $lead->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Name</label>
            <input type="text"
                   name="name"
                   value="{{ old('name', $lead->name) }}"
                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                   placeholder="Enter name">
        </div>

        <!-- Email -->
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Email</label>
            <input type="email"
                   name="email"
                   value="{{ old('email', $lead->email) }}"
                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                   placeholder="Enter email">
        </div>

        <!-- Message -->
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Message</label>
            <textarea name="message"
                      rows="4"
                      class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                      placeholder="Write your message">{{ old('message', $lead->message) }}</textarea>
        </div>

        <!-- Buttons -->
        <div class="flex justify-between mt-6">
            <a href="{{ route('leads.index') }}"
               class="px-5 py-3 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">
                Cancel
            </a>

            <button type="submit"
                    class="px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">
                Update Lead
            </button>
        </div>

    </form>

</div>

@endsection
