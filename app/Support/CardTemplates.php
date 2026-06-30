<?php

namespace App\Support;

final class CardTemplates
{
    /**
     * @return list<array{id: string, name: string, description: string}>
     */
    public static function definitions(): array
    {
        return [
            ['id' => 'corporate', 'name' => 'Corporativo', 'description' => 'Banda de color y tipografía ejecutiva'],
            ['id' => 'minimal', 'name' => 'Minimal', 'description' => 'Fondo claro, mucho espacio en blanco'],
            ['id' => 'health', 'name' => 'Salud / ID', 'description' => 'Estilo identificación clínica o escolar'],
            ['id' => 'military_modern', 'name' => 'Militar Moderno', 'description' => 'Tonos oscuros, bordes definidos y estética táctica'],
            ['id' => 'military_gold', 'name' => 'Gala Militar', 'description' => 'Detalles dorados y fondo solemne'],
            ['id' => 'executive_platinum', 'name' => 'Ejecutivo Platinum', 'description' => 'Diseño minimalista premium con acentos metálicos'],
            ['id' => 'event', 'name' => 'Evento', 'description' => 'Pase vertical tipo conferencia'],
        ];
    }

    public static function ids(): array
    {
        return array_column(self::definitions(), 'id');
    }

    public static function defaultId(): string
    {
        return 'corporate';
    }
}
