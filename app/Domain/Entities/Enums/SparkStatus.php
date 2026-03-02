<?php

namespace App\Domain\Entities\Enums;

enum SparkStatus: string {
    case INBOX = 'inbox';
    case ACTIVE = 'active';
    case MASTERED = 'mastered';
    case GRAVEYARD = 'graveyard';
}