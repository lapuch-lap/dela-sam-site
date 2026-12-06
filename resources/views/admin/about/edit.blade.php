<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-gray-900 tracking-wider uppercase leading-tight">
            {{ __('Редактирование страницы "О компании"') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-800 font-bold rounded-lg border border-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <form method="POST" action="{{ route('admin.about.update') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="about_text" class="block text-gray-700 font-bold mb-2">Текст страницы</label>
                        <textarea id="about_text" name="about_text" rows="10"
                            class="w-full p-2 bg-white text-gray-900 rounded border border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 outline-none"
                            required>{{ old('about_text', $aboutText) }}</textarea>
                        <x-input-error :messages="$errors->get('about_text')" class="mt-2 text-red-500" />
                    </div>

                    <button type="submit" class="bg-indigo-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-indigo-700 transition shadow-sm">
                        Сохранить изменения
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>