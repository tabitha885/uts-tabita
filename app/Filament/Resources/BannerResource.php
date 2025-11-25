<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BannerResource\Pages;
use App\Filament\Resources\BannerResource\RelationManagers;
use App\Models\Banner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Card; 
use Filament\Forms\Components\TextInput; 
use Filament\Forms\Components\Textarea; 

use Filament\Tables\Columns\ImageColumn; 
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\BooleanColumn; // Mungkin Anda butuh ini juga

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            Card::make()->schema([
                // Judul dan Subtitle
                TextInput::make('title')->required()->maxLength(150)->label('Judul Banner'),
                TextInput::make('subtitle')->maxLength(255)->label('Sub Judul'),
                
                // Posisi dan Link URL
                Grid::make(2)->schema([
                    Select::make('position')
                        ->options([
                            'pop_up' => 'Pop-up Banner',
                            'side_bar_left' => 'Sidebar Kiri',
                            'side_bar_right' => 'Sidebar Kanan',
                            'top_header' => 'Header Atas',
                            'footer' => 'Footer Bawah',
                        ])
                        ->required()
                        ->label('Posisi Banner'),

                    TextInput::make('url')
                        ->url() // Validasi URL
                        ->label('Link URL Tujuan (Opsional)'),
                ]),
                
                // Upload Gambar (Kita asumsikan kita hanya menyimpan path)
                FileUpload::make('image_path')
                    ->label('Gambar Banner')
                    ->directory('banners') // Folder penyimpanan
                    ->image()
                    ->required(),
                
                // Jadwal Tayang
                Grid::make(2)->schema([
                    DateTimePicker::make('start_time')->label('Mulai Tayang (Opsional)'),
                    DateTimePicker::make('end_time')->label('Selesai Tayang (Opsional)'),
                ]),

                // Status Aktif
                Toggle::make('is_active')
                    ->label('Tayangkan Banner')
                    ->default(true),
            ])
        ]);
    }

    public static function table(Table $table): Table
    {
      return $table
        ->columns([
            // 👇 HARUS DITAMBAHKAN DI SINI!
            ImageColumn::make('image_path')
                ->label('Gambar')
                ->disk('public')      // ✅ Benar: Menentukan disk
                ->visibility('public'), // ✅ Benar: Memastikan gambar terlihat

            TextColumn::make('title')->sortable()->searchable(),
            TextColumn::make('position')->sortable(),
            
            // 👇 Kolom ini biarkan sederhana (tanpa disk/visibility)
            IconColumn::make('is_active')
                ->boolean()
                ->label('Status Aktif'),
                
            TextColumn::make('start_time')->dateTime(),
            TextColumn::make('end_time')->dateTime(),
        ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanner::route('/create'),
            'edit' => Pages\EditBanner::route('/{record}/edit'),
        ];
    }
}
