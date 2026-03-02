<?php

namespace App\Domain\Entities\Enums;

enum SparkType: string {
    case IDEA = 'idea';
    case TASK = 'task';
    case LEARN = 'learn';
}