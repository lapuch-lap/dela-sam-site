<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Добавить инструмент') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <form method="POST" action="{{ route('admin.tools.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Название</label>
                        <input type="text" name="name"
                            class="w-full p-2 bg-white text-gray-900 rounded border border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 outline-none" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Количество на складе</label>
                        <input type="number" name="quantity"
                            class="w-full p-2 bg-white text-gray-900 rounded border border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 outline-none" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Стоимость проката (за сутки)</label>
                        <input type="number" step="0.01" name="price_per_day"
                            class="w-full p-2 bg-white text-gray-900 rounded border border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 outline-none" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Залоговая стоимость</label>
                        <input type="number" step="0.01" name="deposit"
                            class="w-full p-2 bg-white text-gray-900 rounded border border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 outline-none" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Стоимость доставки (оставьте пустым, если нет)</label>
                        <input type="number" step="0.01" name="delivery_price"
                            class="w-full p-2 bg-white text-gray-900 rounded border border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 outline-none">
                    </div>

                    <button type="submit"
                        class="bg-indigo-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-indigo-700 transition shadow-sm">
                        Сохранить
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>