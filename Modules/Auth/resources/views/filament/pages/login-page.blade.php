<x-filament-panels::page.simple>
    {{ $this->form }}

    @foreach ($this->getFormActions() as $action)
        {{ $action->extraAttributes(['class' => 'w-full']) }}
    @endforeach


</x-filament-panels::page.simple>
