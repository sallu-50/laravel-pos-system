<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Setting;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;

class SettingsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog';

    protected static string $view = 'filament.pages.settings-page';

    protected static ?string $title = 'Settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'company_name' => Setting::where('key', 'company_name')->first()?->value,
            'company_logo' => Setting::where('key', 'company_logo')->first()?->value,
            'currency' => Setting::where('key', 'currency')->first()?->value,
            'tax_rate' => Setting::where('key', 'tax_rate')->first()?->value,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('company_name')
                    ->label('Company Name'),
                TextInput::make('company_logo')
                    ->label('Company Logo URL'),
                TextInput::make('currency')
                    ->label('Currency'),
                TextInput::make('tax_rate')
                    ->label('Tax Rate')
                    ->numeric(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }
}
