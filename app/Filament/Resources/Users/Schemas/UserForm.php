<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome')
                    ->required(),
                TextInput::make('email')
                    ->label('E-mail')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('password')
                    ->label('Nova palavra-passe')
                    ->password()
                    ->revealable()
                    ->dehydrateStateUsing(fn(string $state): string => Hash::make($state))
                    ->dehydrated(fn(?string $state): bool => filled($state))
                    ->columnSpanFull(),
                CheckboxList::make('permissions')
                    ->label('Permissões')
                    ->relationship(titleAttribute: 'name')
                    ->columns(3)
                    ->searchable()
                    ->bulkToggleable()
                    ->columnSpanFull()
                    ->visible(function (?User $record): bool {
                        $user = auth()->user();
                        $email = 'carlosfmreis91@gmail.com';

                        if (!$user) {
                            return false;
                        }

                        if ($user->email !== $email && $record->email === $email) {
                            return false;
                        }

                        return true;
                    }),
            ]);
    }
}
