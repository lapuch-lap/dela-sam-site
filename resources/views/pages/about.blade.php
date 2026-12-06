<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                <h2 class="text-3xl font-black text-gray-900 mb-6 uppercase">О компании "Делай Сам"</h2>
                <div class="prose prose-indigo max-w-none text-gray-600 leading-relaxed">
                    {!! nl2br(e($aboutText)) !!}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>