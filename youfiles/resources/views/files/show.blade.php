<x-app-layout>
    <div class="max-w-2xl mx-auto p-4 sm:p-6 lg:p-8">
        <div class="mt-6 bg-white shadow-sm rounded-lg divide-y">
            <div class="p-6 flex space-x-2">
                <div class="flex-1">
                    <div class="justify-between items-center">
                        <div>
                            <p class="text-gray-800">{{ $file->name }}</p>
                            <p class="ml-2 text-gray-800">{{ $file->creator->name }}</p>
                            <div class="mt-6 bg-gray-300 shadow-sm rounded-lg divide-y">
                                <p class="text-gray-800 bg-gray-300">{{ $file->created_at->format('j M Y, g:i a') }}</p>
                                <p class="text-gray-800 bg-gray-300">{{ $file->description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</x-app-layout>