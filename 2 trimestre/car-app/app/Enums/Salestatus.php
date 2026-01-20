<?php

namespace App\Enums;

enum Salestatus:string
{
    case CREATED = 'CREATED';
    case PAID = 'PAID';
    case CANCELLED = 'CANCELLED';
    
    public static function values():array{
        return array_column(Self::cases(),'value');
    }
}
