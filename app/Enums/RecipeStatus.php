<?php

namespace App\Enums;

enum RecipeStatus: string
{
    /**
     * Status of recipe is Pending
     *
     * @return string
     */
    case Pending = 'pending';

    /**
     * Status of recipe is Ready
     *
     * @return string
     */
    case Ready = 'ready';
}
