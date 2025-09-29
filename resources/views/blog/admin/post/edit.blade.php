{{--
    @var \App\Models\BlogPost $model
    @var \App\Models\BlogCategory[] $categoryList
--}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Post #') . $model->id }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="flex space-x-6">
            <div class="w-2/3 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                @include('blog.admin.post.partials._form', [
                    'action' => route('admin.blog.posts.update', $model->id),
                    'method' => 'PATCH',
                    'model' => $model,
                    'categoryList' => $categoryList,
                ])
            </div>
            <div class="w-1/3 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                @include('blog.admin.post.partials._edit-sidebar', [
                    'model' => $model,
                ])
            </div>
        </div>
    </div>

</x-app-layout>
