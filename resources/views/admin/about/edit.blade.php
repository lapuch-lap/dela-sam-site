<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-yellow-500 tracking-wider uppercase leading-tight">
            {{ __('Редактирование страницы "О компании"') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-black min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-yellow-500 text-black font-bold rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-neutral-900 p-6 rounded-lg shadow-lg border border-yellow-500">
                <form method="POST" action="{{ route('admin.about.update') }}">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="about_text" class="block text-yellow-500 font-bold mb-2">Текст страницы</label>
                        <textarea id="about_text" name="about_text" rows="10" 
                            class="w-full p-2 bg-black text-white rounded border border-neutral-700 focus:border-yellow-500 outline-none"
                            required>{{ old('about_text', $aboutText) }}</textarea>
                        <x-input-error :messages="$errors->get('about_text')" class="mt-2 text-red-500" />
                    </div>

                    <button type="submit" class="bg-yellow-500 text-black font-bold py-2 px-6 rounded hover:bg-yellow-400 transition">
                        Сохранить изменения
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>