<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VenueResource\Pages;
use App\Filament\Resources\VenueResource\RelationManagers;
use App\Models\Venue;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VenueResource extends Resource
{
    protected static ?string $navigationLabel = 'Mekanlar';
    protected static ?string $modelLabel = 'Mekan';
    protected static ?string $pluralModelLabel = 'Mekanlar';
    protected static ?string $model = Venue::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

public static function form(Form $form): Form
{
    return $form
        ->schema([
            // İlişkiler (Select Box)
            Forms\Components\Select::make('category_id')
                ->relationship('category', 'name') // Kategorileri listele
                ->required(),
            
            Forms\Components\Select::make('user_id')
                ->relationship('user', 'name') // Kullanıcıları listele (Mekan sahibi kim?)
                ->required()
                ->searchable(),

            // Temel Bilgiler
            Forms\Components\TextInput::make('name')
                ->label('Mekan Adı')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => 
                    $operation === 'create' ? $set('slug', \Illuminate\Support\Str::slug($state)) : null),

            Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
            
            // form schema içindeki image kısmını bununla değiştir:
            Forms\Components\FileUpload::make('images')
                ->label('Mekan Fotoğrafları')
                ->multiple() // İşte çoklu yüklemeyi sağlayan sihir
                ->reorderable() // Resimlerin sırasını sürükle bırak yapabilirsin
                ->directory('venues')
                ->columnSpanFull(),

            Forms\Components\Textarea::make('description')->columnSpanFull(),
            Forms\Components\TextInput::make('address'),
            Forms\Components\TextInput::make('phone')->tel(),

            Forms\Components\Group::make()->schema([
    Forms\Components\TextInput::make('website')
        ->prefix('https://')
        ->url(),
    Forms\Components\TextInput::make('email')
        ->email(),
    Forms\Components\Select::make('price_level')
        ->label('Fiyat Seviyesi')
        ->options([
            1 => '$ (Ucuz)',
            2 => '$$ (Orta)',
            3 => '$$$ (Pahalı)',
            4 => '$$$$ (Lüks)',
        ]),
])->columns(3),

// KONUM VE ÖZELLİKLER
Forms\Components\Group::make()->schema([
    Forms\Components\TextInput::make('latitude')->numeric()->label('Enlem (Lat)'),
    Forms\Components\TextInput::make('longitude')->numeric()->label('Boylam (Log)'),
    
    // Olanaklar (Wifi, Otopark vb.)
    Forms\Components\TagsInput::make('amenities')
        ->label('Mekan Özellikleri (Amenities)')
        ->placeholder('Özellik ekle ve Enter\'a bas (Wifi, Vale, Teras...)')
        ->suggestions([ // Hazır öneriler sunabilirsin
            'Wifi', 'Otopark', 'Kredi Kartı', 'Dış Mekan', 'Sigara İçilebilir', 'Rezervasyon Gerekli'
        ]),
])->columns(2),

// ÇALIŞMA SAATLERİ (Repeater ile Gün Gün Girme)
Forms\Components\Repeater::make('working_hours')
    ->label('Çalışma Saatleri')
    ->schema([
        Forms\Components\Select::make('day')
            ->label('Gün')
            ->options([
                'monday' => 'Pazartesi',
                'tuesday' => 'Salı',
                'wednesday' => 'Çarşamba',
                'thursday' => 'Perşembe',
                'friday' => 'Cuma',
                'saturday' => 'Cumartesi',
                'sunday' => 'Pazar',
            ])
            ->required(),
        Forms\Components\TimePicker::make('open')->label('Açılış')->required(),
        Forms\Components\TimePicker::make('close')->label('Kapanış')->required(),
    ])
    ->columns(3)
    ->defaultItems(0)
    ->columnSpanFull(),
            
        ]);
}
public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\ImageColumn::make('images')
                ->circular()
                ->stacked() // Resimleri üst üste bindirerek gösterir
                ->limit(3), // Listede en fazla 3 tane göster
            Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('category.name')->label('Kategori')->sortable(),
            Tables\Columns\TextColumn::make('user.name')->label('Sahibi'),
            Tables\Columns\TextColumn::make('created_at')->dateTime('d.m.Y'),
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
            'index' => Pages\ListVenues::route('/'),
            'create' => Pages\CreateVenue::route('/create'),
            'edit' => Pages\EditVenue::route('/{record}/edit'),
        ];
    }
}
