<?php

namespace App\Enums;

enum UserStatus: string
{
    case ACTIVE = 'ACTIVE';
    case PENDING = 'PENDING';
    case REJECTED = 'REJECTED';
}
