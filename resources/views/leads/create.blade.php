@extends('layouts.app')

@section('title', 'Add Lead')

@section('content')
    <div class="bg-white p-8 rounded-xl shadow-lg">

        <h2 class="text-3xl font-bold mb-6 text-gray-800">Add New Lead</h2>

        {{-- Show All Errors at Top --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 border border-red-300 p-4 rounded mb-6">
                <ul class="list-disc ml-6">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('leads.store') }}" method="POST">
            @csrf

            {{-- Name --}}
            <div class="mb-5">
                <label class="font-semibold">Name</label>
                <input class="w-full mt-1 p-3 border rounded-lg @error('name') border-red-500 @enderror"
                       type="text"
                       name="name"
                       value="{{ old('name') }}">

                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div class="mb-5">
                <label class="font-semibold">Email</label>
                <input class="w-full mt-1 p-3 border rounded-lg @error('email') border-red-500 @enderror"
                       type="email"
                       name="email"
                       value="{{ old('email') }}">

                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Message --}}
            <div class="mb-5">
                <label class="font-semibold">Message</label>
                <textarea class="w-full mt-1 p-3 border rounded-lg @error('message') border-red-500 @enderror"
                          name="message"
                          rows="4">{{ old('message') }}</textarea>

                @error('message')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                Submit Lead
            </button>
        </form>
    </div>
@endsection
