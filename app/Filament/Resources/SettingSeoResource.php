<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingSeoResource\Pages;
use App\Filament\Resources\SettingSeoResource\RelationManagers;
use App\Models\SettingSeo;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;

class SettingSeoResource extends Resource
{
    protected static ?string $model = SettingSeo::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            Card::make()->schema([
                TextInput::make('meta_title')
                    ->label('Meta Title')
                    ->maxLength(150)
                    ->helperText('Judul yang muncul di hasil pencarian (maks. 150 karakter)'),

                Textarea::make('meta_description')
                    ->label('Meta Description')
                    ->rows(3)
                    ->maxLength(255)
                    ->helperText('Deskripsi singkat website untuk SEO (maks. 255 karakter)'),

                TextInput::make('meta_keywords')
                    ->label('Meta Keywords')
                    ->maxLength(255)
                    ->helperText('Pisahkan kata kunci dengan koma (,)'),

                TextInput::make('robots')
                    ->label('Robots Tag')
                    ->maxLength(50)
                    ->default('index, follow')
                    ->helperText('Contoh: index, follow atau noindex, nofollow'),
            ])
        ]);
    }

    public static function table(Table $table): Table
    {
       return $table
        ->columns([
            // Tambahkan kolom yang ingin dilihat di daftar
            TextColumn::make('meta_title')
                ->label('Meta Title Global')
                ->searchable(),

            TextColumn::make('robots')
                ->label('Robots Tag'),
            
            TextColumn::make('updated_at')
                ->dateTime()
                ->label('Terakhir Diubah'),
        ])
        ->filters([
            //
        ])
        // ... (sisanya biarkan sama)
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSettingSeos::route('/'),
        ];
    }
}
