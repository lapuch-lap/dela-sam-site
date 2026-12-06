<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-gray-900 tracking-wider uppercase leading-tight">
            {{ __('Управление инструментами') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 font-bold rounded-lg border border-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-6">
                <a href="{{ route('admin.tools.create') }}" class="inline-block px-4 py-2 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 transition shadow-sm">
                    + Добавить инструмент
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">
                <div class="p-6 text-gray-900">
                    @if($tools->isEmpty())
                        <p class="text-center text-gray-500">Инструментов пока нет.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b-2 border-indigo-600">
                                        <th class="py-3 px-4 text-indigo-600 font-bold uppercase text-sm">ID</th>
                                        <th class="py-3 px-4 text-indigo-600 font-bold uppercase text-sm">Название</th>
                                        <th class="py-3 px-4 text-indigo-600 font-bold uppercase text-sm">В наличии</th>
                                        <th class="py-3 px-4 text-indigo-600 font-bold uppercase text-sm">Цена/день</th>
                                        <th class="py-3 px-4 text-indigo-600 font-bold uppercase text-sm">Залог</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tools as $tool)
                                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                            <td class="py-3 px-4">{{ $tool->id }}</td>
                                            <td class="py-3 px-4 text-gray-900 font-bold">{{ $tool->name }}</td>
                                            <td class="py-3 px-4">{{ $tool->quantity }} шт.</td>
                                            <td class="py-3 px-4">{{ $tool->price_per_day }} ₽</td>
                                            <td class="py-3 px-4">{{ $tool->deposit }} ₽</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>