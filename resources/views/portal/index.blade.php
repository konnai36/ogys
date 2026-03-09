<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Organizations
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-lg font-semibold mb-4">
                        Your Organizations
                    </h3>

                    @if($organizations->isEmpty())
                        <p>No organizations found.</p>
                    @else
                        <ul class="space-y-2">
                            @foreach($organizations as $org)
                                <li>
                                    <a href="{{ route('portal.org', ['org' => $org->slug]) }}" class="text-blue-600 hover:underline">
                                        {{ $org->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                </div>
            </div>

        </div>
    </div>

</x-app-layout>