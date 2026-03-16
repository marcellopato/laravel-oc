<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ConnectionResource\Pages;
use App\Filament\Resources\ConnectionResource\RelationManagers;
use App\Models\Connection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ConnectionResource extends Resource
{
    protected static ?string $model = Connection::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('instance_name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('status')
                    ->required()
                    ->maxLength(255)
                    ->default('disconnected'),
                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->maxLength(255),
                Forms\Components\TextInput::make('evolution_data'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('instance_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('connect')
                    ->label('QR Code')
                    ->icon('heroicon-o-qr-code')
                    ->color('success')
                    ->modalHeading(fn (Connection $record) => 'Connect WA - ' . $record->instance_name)
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close')
                    ->fillForm(function (Connection $record): array {
                        try {
                            $service = app(\App\Services\EvolutionApiService::class);
                            $response = $service->createInstance($record->instance_name);

                            $base64 = $response['qrcode']['base64'] ?? null;
                            if (!$base64 && isset($response['base64'])) { // Fallback if format is different
                                $base64 = $response['base64'];
                            }

                            if ($base64) {
                                $record->update([
                                    'status' => 'connecting',
                                    'evolution_data' => $response,
                                ]);
                            }

                            return [
                                'qrCode' => $base64,
                            ];
                        } catch (\Exception $e) {
                            return ['qrCode' => null, 'error' => $e->getMessage()];
                        }
                    })
                    ->form([
                        Forms\Components\Placeholder::make('qrCodeImage')
                            ->label('Scan this QR Code in WhatsApp')
                            ->content(function ($get) {
                                $base64 = $get('qrCode');
                                if ($base64) {
                                    return new \Illuminate\Support\HtmlString("<img src='{$base64}' style='width: 300px; height: 300px; margin: 0 auto; display: block;' />");
                                }
                                
                                $error = $get('error');
                                if ($error) {
                                    return new \Illuminate\Support\HtmlString("<div class='text-danger-600 font-bold'>Error communicating with Evolution API: {$error}</div>");
                                }

                                return new \Illuminate\Support\HtmlString("<div class='text-gray-500'>No QR Code returned. The instance might already be connected. Please verify in WhatsApp or Evolution API logs.</div>");
                            }),
                        Forms\Components\Hidden::make('qrCode'),
                        Forms\Components\Hidden::make('error'),
                    ]),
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
            'index' => Pages\ListConnections::route('/'),
            'create' => Pages\CreateConnection::route('/create'),
            'edit' => Pages\EditConnection::route('/{record}/edit'),
        ];
    }
}
