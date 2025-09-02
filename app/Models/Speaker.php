<?php

namespace App\Models;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Speaker extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'qualifications' => 'array',
        ];
    }

    public function conferences(): BelongsToMany
    {
        return $this->belongsToMany(Conference::class);
    }

    public static function getForm(): array
    {
        return [
                Tabs::make()
                    ->columnSpanFull()
                    ->tabs([
                        Tabs\Tab::make('Speaker Informations')
                        ->schema([
                            TextInput::make('name')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('email')
                                ->email()
                                ->required()
                                ->maxLength(255),
                            Textarea::make('bio')
                                ->required()
                                ->columnSpanFull(),
                            TextInput::make('twitter_handle')
                                ->required()
                                ->maxLength(255),
                        ]),
                        Tabs\Tab::make('Qualifications')
                        ->schema([
                            CheckboxList::make('qualifications')
                                ->searchable()
                                ->bulkToggleable()
                                ->columnSpanFull()
                                ->options([
                                    'business' => 'business',
                                    'qa' => 'qa',
                                    'business1' => 'business1',
                                    'qa1' => 'qa1',
                                    'business2' => 'business2',
                                    'qa2' => 'qa2',
                                    'business3' => 'business3',
                                    'qa3' => 'qa3',
                                ])
                                ->descriptions([
                                    'business' => 'this is business',
                                    'qa' => 'this is qa',
                                ])
                                ->columns(3)         
                        ])
                    ]),  
                ];
    }
}