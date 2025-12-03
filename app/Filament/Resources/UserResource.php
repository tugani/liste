<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $navigationLabel = 'Kullanıcılar';
    protected static ?string $modelLabel = 'Kullanıcı';
    protected static ?string $pluralModelLabel = 'Kullanıcılar';
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\TextInput::make('name')
                ->required()
                ->maxLength(255),
                
            Forms\Components\TextInput::make('email')
                ->email()
                ->required()
                ->maxLength(255),

            // BURASI DEĞİŞTİ: Text yerine Select yaptık
            Forms\Components\Select::make('role')
                ->label('Kullanıcı Rolü')
                ->options([
                    'user' => 'Normal Üye',
                    'business' => 'Mekan Sahibi',
                    'admin' => 'Yönetici (Admin)',
                    'banned' => '⛔ YASAKLI (BAN)', // Yeni seçenek
                ])
                ->default('user')
                ->required(),

            // Avatar yükleme (Bunu da eklemiş olalım hazır girmişken)
            Forms\Components\FileUpload::make('avatar')
                ->image()
                ->avatar() // Yuvarlak önizleme
                ->directory('avatars'),

            Forms\Components\TextInput::make('password')
                ->password()
                ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                ->dehydrated(fn ($state) => filled($state))
                ->required(fn (string $context): bool => $context === 'create'),
        ]);
}
public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\ImageColumn::make('avatar')
                ->circular(),
                
            Tables\Columns\TextColumn::make('name')
                ->searchable(),
                
            Tables\Columns\TextColumn::make('email')
                ->searchable(),

            // BURASI GÜZELLEŞTİ: Role göre renk veriyoruz
            Tables\Columns\TextColumn::make('role')
                ->badge() // Etiket görünümü
                ->color(fn (string $state): string => match ($state) {
                    'admin' => 'danger',   // Kırmızı
                    'business' => 'info',  // Mavi
                    'user' => 'success',   // Yeşil
                    'banned' => 'gray',    // Gri (Banlı)
                    default => 'warning',
                })
                ->formatStateUsing(fn (string $state): string => match ($state) {
                    'admin' => 'Yönetici',
                    'business' => 'Mekan Sahibi',
                    'user' => 'Üye',
                    'banned' => 'YASAKLI',
                    default => $state,
                }),

            Tables\Columns\TextColumn::make('created_at')
                ->dateTime('d.m.Y'),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
