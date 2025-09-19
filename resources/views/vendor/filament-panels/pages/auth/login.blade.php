<x-filament-panels::page.simple>
    <body class="min-h-screen bg-cover bg-center" 
      style="background-image: url('{{ asset('images/foto_gedung_bps.jpg') }}')
">

    {{ \Filament\Support\Facades\FilamentView::renderHook(
        \Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, 
        scopes: $this->getRenderHookScopes()
    ) }}

    <x-filament-panels::form id="form" wire:submit="authenticate">
        {{ $this->form }}

        <x-filament-panels::form.actions
            :actions="$this->getCachedFormActions()"
            :full-width="$this->hasFullWidthFormActions()"
        />
    </x-filament-panels::form>
    @if (filament()->hasRegistration())
        <div class="mt-4 text-center text-sm text-gray-600">
            {{ __('filament-panels::pages/auth/login.actions.register.before') }}
             <span class="text-blue-600 hover:text-blue-800 font-semibold">
            {{ $this->registerAction }}
        </div>
    @endif


    {{ \Filament\Support\Facades\FilamentView::renderHook(
        \Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_AFTER, 
        scopes: $this->getRenderHookScopes()
    ) }}
</x-filament-panels::page.simple>
