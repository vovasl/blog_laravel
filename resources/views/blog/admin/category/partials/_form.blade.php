{{--
    @var \App\Models\BlogCategory|null $model
    @var string $action
    @var string $method
    @var \App\Models\BlogCategory[] $categoryList
--}}

@if(session('success'))
    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
        {{ session('error') }}
    </div>
@endif

<form action="{{ $action }}" method="POST" class="mx-auto p-4 bg-white rounded shadow">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="mb-4">
        <label for="title" class="block text-gray-700 font-bold mb-2">{{ __('Name') }}</label>
        <input
            type="text"
            name="title"
            id="title"
            value="{{ old('title', $model->title ?? '') }}"
            class="border border-gray-300 rounded px-3 py-2 w-full @error('title') border-red-500 @enderror"
            required
        >
        @error('title')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label for="slug" class="block text-gray-700 font-bold mb-2">{{ __('Slug') }}</label>
        <input
            type="text"
            name="slug"
            id="slug"
            value="{{ old('slug', $model->slug ?? '') }}"
            class="border border-gray-300 rounded px-3 py-2 w-full @error('slug') border-red-500 @enderror"
        >
        @error('slug')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label for="parent_id" class="block text-gray-700 font-bold mb-2">{{ __('Parent') }}</label>
        <select
            name="parent_id"
            id="parent_id"
            class="border border-gray-300 rounded px-3 py-2 w-full @error('parent_id') border-red-500 @enderror"
        >
            <option value="" {{ old('parent_id', $model->parent_id ?? '') === null ? 'selected' : '' }}></option>
            @foreach($categoryList ?? [] as $category)
                <option value="{{ $category->id }}"
                    {{ old('parent_id', $model->parent_id ?? '') == $category->id ? 'selected' : '' }}>
                    {{ $category->title }}
                </option>
            @endforeach
        </select>
        @error('parent_id')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label for="description" class="block text-gray-700 font-bold mb-2">{{ __('Description') }}</label>
        <textarea
            name="description"
            id="description"
            rows="4"
            class="border border-gray-300 rounded px-3 py-2 w-full @error('description') border-red-500 @enderror"
        >{{ old('description', $model->description ?? '') }}</textarea>
        @error('description')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex justify-end">
        <button
            type="submit"
            class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition"
        >
            {{ __('Save') }}
        </button>
    </div>
</form>
