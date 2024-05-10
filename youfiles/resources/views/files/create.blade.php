<x-app-layout>
    <div class="max-w-2xl mx-auto p-4 sm:p-6 lg:p-8">
        <form method="POST" action="{{ route('files.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="text" name="name" placeholder="{{ __('Name of the project') }}" class="block w-full border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-2" value="{{ old('name') }}" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
            <label for="myfile">Select a file:</label><br>
            <input type="file" name="file"><br>
            <x-input-error :messages="$errors->get('file')" class="mt-2" />
            <textarea name="description" placeholder="{{ __('Description of the project') }}" class="block w-full border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-2">{{ old('description') }}</textarea>
            <x-input-error :messages="$errors->get('description')" class="mt-2" />
            <x-primary-button class="mt-4">{{ __('Create') }}</x-primary-button>
        </form>
    </div>
</x-app-layout>