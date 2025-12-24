@extends('layouts.app')

@section('title', 'Manage Categories')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Manage Categories</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Add Category Form -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Add New Category</h2>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category Name *</label>
                        <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Parent Category (Optional)</label>
                        <select name="parent_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <option value="">None (Top Level)</option>
                            @foreach($categories->whereNull('parent_id') as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
                        Add Category
                    </button>
                </div>
            </form>
        </div>

        <!-- Categories List -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Existing Categories</h2>
            @if($categories->count() > 0)
            <div class="space-y-2">
                @foreach($categories as $category)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div>
                        <div class="font-semibold text-gray-900">{{ $category->name }}</div>
                        @if($category->parent)
                            <div class="text-sm text-gray-600">Parent: {{ $category->parent->name }}</div>
                        @endif
                    </div>
                    <div class="text-sm text-gray-500">
                        {{ $category->products_count ?? 0 }} products
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-gray-600 text-center py-8">No categories yet. Add your first category!</p>
            @endif
        </div>
    </div>
</div>
@endsection
