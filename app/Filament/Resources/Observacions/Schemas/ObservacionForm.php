<?php

namespace App\Filament\Resources\Observacions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use App\Models\Sesion;
use App\Models\CatSeveridad;

class ObservacionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // 1. SESIÓN: Ahora muestra Participante y Tarea en lugar de ID
                Select::make('sesion_id')
            ->label('Sesión del Participante')
            ->required()
            ->options(function () {
                // Cargamos las sesiones con sus relaciones para traer el Código real
                return Sesion::with(['participante', 'tarea', 'aplicativo'])->get()->mapWithKeys(function ($sesion) {
                    // Accedemos al código del participante (P1, P2...) y no a su ID numérico
                    $participante = $sesion->participante ? $sesion->participante->codigo : "S/N";
                    $tarea = $sesion->tarea ? $sesion->tarea->codigo : "T/N";
                    $aplicativo = $sesion->aplicativo ? $sesion->aplicativo->nombre : "App";

                    return [
                        $sesion->id => "Sesión #{$sesion->id} | {$participante} | {$tarea} | {$aplicativo}"
                    ];
                });
            })
            ->searchable()
            ->preload(),

                // 2. SEVERIDAD: Ahora muestra los nombres (Alta, Media, Baja)
                Select::make('severidad_id')
                    ->label('Nivel de Severidad')
                    ->options(function() {
                        return CatSeveridad::all()->pluck('nombre', 'id');
                    })
                    ->required()
                    ->searchable(),

                // 3. ÉXITO (Ya estaba bien como Select)
                Select::make('exito')
                    ->label('Estado de Finalización')
                    ->options([
                        'Sí, sin ayuda' => 'Sí, sin ayuda',
                        'Sí, con poca ayuda' => 'Sí, con poca ayuda',
                        'Sí, con mucha ayuda' => 'Sí, con mucha ayuda',
                        'No completó' => 'No completó',
                    ])
                    ->default(null),

                TextInput::make('eficacia')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(3)
                    ->label('Eficacia (0-3)')
                    ->helperText('0 = No completó | 1 = Mucha ayuda | 2 = Poca ayuda | 3 = Sin ayuda')
                    ->default(null),

                TextInput::make('eficiencia')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(4)
                    ->label('Eficiencia (1-4)')
                    ->helperText('1 = Muy ineficiente | 2 = Poco eficiente | 3 = Eficiente | 4 = Muy eficiente')
                    ->default(null),

                TextInput::make('satisfaccion')
                    ->label('Satisfacción Likert (1.0 - 5.0)')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(5)
                    ->step(0.1)
                    ->helperText('Escala de 1.0 (muy insatisfecho) a 5.0 (muy satisfecho)')
                    ->default(null),

                TextInput::make('tiempo_seg')
                    ->label('Tiempo empleado (segundos)')
                    ->numeric()
                    ->minValue(0)
                    ->suffix('seg')
                    ->default(null),

                TextInput::make('errores')
                    ->label('Número de errores')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->helperText('Clics erróneos y retrocesos durante la tarea')
                    ->default(0),

                Textarea::make('comentarios')
                    ->default(null)
                    ->columnSpanFull(),

                Textarea::make('problema_detectado')
                    ->default(null)
                    ->columnSpanFull(),

                Textarea::make('mejora_propuesta')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}