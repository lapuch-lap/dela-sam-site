<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-800 font-bold rounded-lg border border-green-200">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-6 p-4 bg-red-100 text-red-800 font-bold rounded-lg border border-red-200">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-lg border border-red-200">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($tools->isEmpty())
                <p class="text-center text-gray-500 text-xl mt-10">Пока нет доступных инструментов.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($tools as $tool)
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden hover:shadow-lg transition duration-300 flex flex-col">
                            <div class="h-48 bg-gray-100 flex items-center justify-center text-gray-400">
                                <span class="text-5xl">🛠️</span>
                            </div>

                            <form method="POST" action="{{ route('orders.store', $tool) }}" class="p-6 flex-grow flex flex-col justify-between">
                                @csrf
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $tool->name }}</h3>
                                    <p class="text-gray-500 mb-4">В наличии: {{ $tool->quantity }} шт.</p>
                                </div>

                                <div class="space-y-4">
                                    <div class="flex justify-between text-sm mb-2 border-b border-gray-200 pb-2">
                                        <span class="text-gray-500">Прокат: <b class="text-gray-900">{{ $tool->price_per_day }} ₽/день</b></span>
                                        <span class="text-gray-500">Залог: <b class="text-gray-900">{{ $tool->deposit }} ₽</b></span>
                                    </div>

                                    <div>
                                        <label class="block text-gray-600 text-sm mb-1">Количество:</label>
                                        <input type="number" name="quantity" value="1" min="1" max="{{ $tool->quantity }}"
                                            class="w-full p-2 bg-white text-gray-900 rounded border border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 outline-none" required>
                                    </div>

                                    <div>
                                        <label class="block text-gray-600 text-sm mb-1">Получение:</label>
                                        <select name="delivery_type"
                                            class="w-full p-2 bg-white text-gray-900 rounded border border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 outline-none" required>
                                            <option value="Самовывоз">Самовывоз</option>
                                            <option value="Доставка">Доставка</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-gray-600 text-sm mb-1">Адрес (если доставка):</label>
                                        <input type="text" name="address"
                                            class="w-full p-2 bg-white text-gray-900 rounded border border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 outline-none text-sm"
                                            value="{{ auth()->user()->address ?? '' }}">
                                    </div>

                                    <button type="submit"
                                        class="w-full bg-indigo-600 text-white font-bold py-3 rounded-lg hover:bg-indigo-700 transition mt-2 shadow-sm">
                                        Оформить заказ
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>