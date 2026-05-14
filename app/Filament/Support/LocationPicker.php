<?php

namespace App\Filament\Support;

use Filament\Actions\Action;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Nnjeim\World\Models\City;
use Nnjeim\World\Models\Country;
use Nnjeim\World\Models\State;

class LocationPicker
{
    /**
     * Create a reusable Location Picker component.
     */
    public static function make(
        string $countryField = 'country_id',
        string $stateField = 'state_id',
        string $cityField = 'city_id'
    ): array {
        return [
            Hidden::make($countryField)->dehydrated(),
            Hidden::make($stateField)->dehydrated(),
            Hidden::make($cityField)->dehydrated(),

            Actions::make([
                Action::make('select_location')
                    ->icon('heroicon-o-map-pin')
                    ->label(function (Get $get) use ($countryField, $stateField, $cityField) {
                        $country = Country::find($get($countryField))?->name;
                        $state = State::find($get($stateField))?->name;
                        $city = City::find($get($cityField))?->name;

                        if ($country && $state && $city) {
                            return "{$country} | {$state} | {$city}";
                        }

                        return 'Select Location';
                    })
                    ->color(fn (Get $get) => $get($countryField) && $get($stateField) && $get($cityField) ? 'success' : 'primary')
                    ->fillForm(fn (Get $get) => [
                        'country_id' => $get($countryField),
                        'state_id' => $get($stateField),
                        'city_id' => $get($cityField),
                    ])
                    ->action(function (array $data, Set $set) use ($countryField, $stateField, $cityField) {
                        $set($countryField, $data['country_id']);
                        $set($stateField, $data['state_id']);
                        $set($cityField, $data['city_id']);
                    })
                    ->form([
                        Select::make('country_id')
                            ->label('Country')
                            ->options(Country::query()->pluck('name', 'id'))
                            ->searchable()
                            ->optionsLimit(10)
                            ->live()
                            ->afterStateUpdated(function (Set $set) {
                                $set('state_id', null);
                                $set('city_id', null);
                            }),

                        Select::make('state_id')
                            ->label('State')
                            ->options(function (Get $get) {
                                if (blank($get('country_id'))) {
                                    return [];
                                }

                                return State::query()
                                    ->where('country_id', $get('country_id'))
                                    ->pluck('name', 'id');
                            })
                            ->searchable()
                            ->optionsLimit(10)
                            ->live()
                            ->disabled(fn (Get $get) => blank($get('country_id')))
                            ->afterStateUpdated(fn (Set $set) => $set('city_id', null)),

                        Select::make('city_id')
                            ->label('City')
                            ->options(function (Get $get) {
                                if (blank($get('state_id'))) {
                                    return [];
                                }

                                return City::query()
                                    ->where('state_id', $get('state_id'))
                                    ->pluck('name', 'id');
                            })
                            ->searchable()
                            ->optionsLimit(10)
                            ->disabled(fn (Get $get) => blank($get('state_id'))),
                    ])
                    ->modalWidth('md')
                    ->modalSubmitActionLabel('Save Location'),
            ]),
        ];
    }
}
