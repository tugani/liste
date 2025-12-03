<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReviewResource\Pages;
use App\Models\Review;
use App\Models\Venue;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get; // Veri okumak için gerekli
use Filament\Forms\Set; // Veri yazmak için gerekli
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';
    protected static ?string $navigationLabel = 'Yorumlar';

public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\Section::make('İnceleme Detayları')->schema([
                
                Forms\Components\Select::make('venue_id')
                    ->label('Mekan')
                    ->relationship('venue', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, Set $set) {
                        if (! $state) return;
                        
                        $venue = Venue::find($state);
                        // Kategori veya kriter yoksa dur
                        if (! $venue || ! $venue->category || empty($venue->category->criteria)) {
                            $set('detailed_ratings', []); 
                            return;
                        }

                        $rawCriteria = $venue->category->criteria;
                        $criteriaList = [];

                        // --- GÜVENLİK KONTROLÜ (HATA ÇÖZÜMÜ) ---
                        // Eğer veri String gelirse (Model cast çalışmazsa) Array'e biz çevirelim
                        if (is_string($rawCriteria)) {
                            // Önce JSON mu diye bak
                            $decoded = json_decode($rawCriteria, true);
                            if (is_array($decoded)) {
                                $rawCriteria = $decoded;
                            } else {
                                // JSON değilse virgülle ayrılmış düz yazıdır
                                $rawCriteria = explode(',', $rawCriteria);
                            }
                        }
                        // ---------------------------------------

                        // Hala array değilse işlemi durdur (Hata vermesin)
                        if (! is_array($rawCriteria)) return;

                        foreach ($rawCriteria as $criterion) {
                            // İç içe virgül varsa temizle (Senin hatanı düzeltmek için)
                            if (is_string($criterion) && str_contains($criterion, ',')) {
                                $exploded = explode(',', $criterion);
                                foreach ($exploded as $item) {
                                    $criteriaList[] = trim($item);
                                }
                            } else {
                                $criteriaList[] = trim($criterion);
                            }
                        }

                        // Repeater formatına çevir
                        $criteriaData = collect($criteriaList)
                            ->filter() // Boş olanları temizle
                            ->map(fn ($item) => ['name' => $item, 'score' => null])
                            ->values() // Keyleri sıfırla
                            ->toArray();

                        $set('detailed_ratings', $criteriaData);
                    }),

                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required(),

                // PUANLAMA
                Forms\Components\Repeater::make('detailed_ratings')
                    ->label('Kriter Puanlaması')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('name')
                                ->hiddenLabel()
                                ->disabled()
                                ->dehydrated()
                                ->columnSpan(1),

                            Forms\Components\Select::make('score')
                                ->hiddenLabel()
                                ->placeholder('Puan Ver')
                                ->options([1=>1, 2=>2, 3=>3, 4=>4, 5=>5])
                                ->required()
                                ->live()
                                ->afterStateUpdated(function (Get $get, Set $set) {
                                    $items = $get('../../detailed_ratings'); 
                                    $totalScore = 0;
                                    $count = 0;
                                    // Hata önleyici kontrol: $items array mi?
                                    if (is_array($items)) {
                                        foreach ($items as $item) {
                                            if (! empty($item['score']) && is_numeric($item['score'])) {
                                                $totalScore += $item['score'];
                                                $count++;
                                            }
                                        }
                                    }
                                    if ($count > 0) {
                                        $set('../../rating', round($totalScore / $count, 1));
                                    }
                                })
                                ->columnSpan(1),
                        ]),
                    ])
                    ->addable(false)
                    ->deletable(false)
                    ->reorderable(false)
                    ->columnSpanFull(),

                Forms\Components\TextInput::make('rating')
                    ->label('Genel Ortalama')
                    ->numeric()
                    ->readOnly()
                    ->required(),

                Forms\Components\Textarea::make('content')
                    ->columnSpanFull(),

                Forms\Components\FileUpload::make('images')
                    ->multiple()
                    ->directory('reviews')
                    ->columnSpanFull(),
            ])
        ]);
}

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('venue.name')->label('Mekan')->searchable(),
                Tables\Columns\TextColumn::make('user.name')->label('Yazan')->searchable(),
                Tables\Columns\TextColumn::make('rating')
                    ->label('Puan')
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        $state >= 4 => 'success', // Yeşil
                        $state >= 3 => 'warning', // Sarı
                        default => 'danger',      // Kırmızı
                    }),
                Tables\Columns\TextColumn::make('created_at')->dateTime('d.m.Y'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListReviews::route('/'),
            'create' => Pages\CreateReview::route('/create'),
            'edit' => Pages\EditReview::route('/{record}/edit'),
        ];
    }
}