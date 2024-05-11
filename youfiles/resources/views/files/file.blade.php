<div class="p-6 flex space-x-2 mt-6 bg-white shadow-sm rounded-lg divide-y">
    <div class="flex-1">
        <div class="justify-between items-center">
            <div>
                <h1 class="text-gray-800">{{ $file->name }}</h1>
            </div>
            <div>
                <h2 class="text-sm text-gray-600">{{ $file->creator->name }}</h2>
            </div>
            <div>
                <h2 class="text-sm text-gray-600">{{ $file->created_at->format('j M Y, g:i a') }}</h2>
            </div>
        </div>
    </div>
</div>