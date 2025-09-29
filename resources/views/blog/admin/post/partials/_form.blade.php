{{--
    @var \App\Models\BlogPost|null $model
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

@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
        {{ $errors->first() }}
    </div>
@endif

@if(!empty($model))
    @if($model->is_published)
        <div class="mb-4 px-4 py-2 bg-green-200 text-green-800 rounded">
            {{ __('Active') }}
        </div>
    @else
        <div class="mb-4 px-4 py-2 bg-red-200 text-red-800 rounded">
            {{ __('Not Active') }}
        </div>
    @endif
@endif

<form action="{{ $action }}" method="POST" class="mx-auto p-4 bg-white rounded shadow">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div x-data="{ activeTab: '1' }" class="tabs-container">

        <div class="flex space-x-4 border-b">
            <button
                type="button"
                @click="activeTab = '1'"
                :class="activeTab === '1' ? 'border-blue-600 text-blue-600' : 'text-gray-500'"
                class="tab-btn border-b-2 px-4 py-2 font-medium"
            >
                {{ __('Main') }}
            </button>

            <button
                type="button"
                @click="activeTab = '2'"
                :class="activeTab === '2' ? 'border-blue-600 text-blue-600' : 'text-gray-500'"
                class="tab-btn border-b-2 px-4 py-2 font-medium"
            >
                {{ __('Details') }}
            </button>
        </div>

        <div class="tab-content mt-4" x-show="activeTab === '1'">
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
                <label for="category_id" class="block text-gray-700 font-bold mb-2">{{ __('Category') }}</label>
                <select
                    name="category_id"
                    id="category_id"
                    class="border border-gray-300 rounded px-3 py-2 w-full @error('category_id') border-red-500 @enderror"
                >
                    @foreach($categoryList ?? [] as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $model->category_id ?? '') == $category->id ? 'selected' : '' }}>
                            {{ $category->title }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4 flex items-center">
                <input type="hidden" name="is_published" value="0">

                <input
                    type="checkbox"
                    name="is_published"
                    id="is_published"
                    value="1"
                    {{ old('is_published', $model->is_published ?? false) ? 'checked' : '' }}
                    class="mr-2"
                >
                <label for="is_published" class="text-gray-700 font-bold">{{ __('Published') }}</label>
            </div>
        </div>

        <div class="tab-content mt-4" x-show="activeTab === '2'" x-cloak>
            <div class="mb-4">
                <label for="excerpt" class="block text-gray-700 font-bold mb-2">{{ __('Summary') }}</label>
                <textarea
                    name="excerpt"
                    id="excerpt"
                    rows="4"
                    class="border border-gray-300 rounded px-3 py-2 w-full @error('excerpt') border-red-500 @enderror"
                >{{ old('excerpt', $model->excerpt ?? '') }}</textarea>
                @error('excerpt')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="content_row" class="block text-gray-700 font-bold mb-2">{{ __('Description') }}</label>
                <textarea
                    name="content_row"
                    id="content_row"
                    rows="4"
                    class="border border-gray-300 rounded px-3 py-2 w-full @error('content_row') border-red-500 @enderror"
                >{{ old('content_row', $model->content_row ?? '') }}</textarea>
                @error('content_row')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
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
