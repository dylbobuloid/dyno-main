<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 leading-tight flex justify-center py-2">
            {{ __('Generate Training Plan') }}
        </h2>
    </x-slot>
    <div><livewire:generate-plan /></div>

</x-app-layout>
