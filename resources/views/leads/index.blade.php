@extends('layouts.app')

@section('title', 'Leads Dashboard')

@section('content')

<div class="bg-white shadow-xl rounded-2xl p-8">

    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Leads</h2>

        <a href="{{ route('leads.create') }}"
           class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            + Add New Lead
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-5">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full text-left border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase text-sm">#</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase text-sm">Name</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase text-sm">Email</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase text-sm">Message</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase text-sm text-right">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @forelse ($leads as $lead)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">{{ $lead->id }}</td>
                        <td class="px-6 py-4">{{ $lead->name }}</td>
                        <td class="px-6 py-4">{{ $lead->email }}</td>
                        <td class="px-6 py-4">{{ Str::limit($lead->message, 50) }}</td>

                        <td class="px-6 py-4 text-right space-x-4">
                            <a href="{{ route('leads.show', $lead->id) }}"
                               class="text-blue-600 hover:underline">View</a>

                            <a href="{{ route('leads.edit', $lead->id) }}"
                               class="text-indigo-600 hover:underline">Edit</a>

                            <form action="{{ route('leads.destroy', $lead->id) }}" 
                                  method="POST" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this lead?');">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-6 text-center text-gray-500">
                            No leads found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
