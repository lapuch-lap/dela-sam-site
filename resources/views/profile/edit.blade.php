<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-gray-900 tracking-wider uppercase leading-tight">
            {{ __('Личный кабинет') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Форма с личными данными -->
            <div class="p-4 sm:p-8 bg-white shadow-sm sm:rounded-xl border border-gray-200">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Блок Мои заказы -->
            <div class="p-4 sm:p-8 bg-white shadow-sm sm:rounded-xl border border-gray-200">
                <h2 class="text-xl font-bold text-gray-900 mb-6">
                    {{ __('Мои заказы') }}
                </h2>

                @if(auth()->user()->orders->isEmpty())
                    <p class="text-gray-500">У вас пока нет активных или завершенных заказов.</p>
                @else
                    <div class="space-y-4">
                        @foreach(auth()->user()->orders as $order)
                            <div class="border border-gray-200 p-4 rounded-lg flex flex-col md:flex-row justify-between items-start md:items-center bg-gray-50">
                                <div class="mb-4 md:mb-0">
                                    <p class="font-bold text-lg text-gray-900">{{ $order->tool->name }}</p>
                                    <p class="text-sm text-gray-600 mt-1">
                                        Способ получения: <span class="text-gray-900 font-medium">{{ $order->delivery_type }}</span>
                                        @if($order->address)
                                            <br>Адрес: {{ $order->address }}
                                        @endif
                                    </p>
                                </div>
                                <div>
                                    <span class="px-4 py-2 rounded-lg text-sm font-bold
                                        @if($order->status == 'Подготавливается') bg-yellow-100 text-yellow-800
                                        @elseif($order->status == 'В ожидании') bg-gray-200 text-gray-800
                                        @elseif($order->status == 'Доставляется') bg-blue-100 text-blue-800
                                        @elseif($order->status == 'Доставлен') bg-green-100 text-green-800
                                        @elseif($order->status == 'Получен') bg-emerald-100 text-emerald-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ $order->status }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>