<?php

namespace App\Enums;

enum TypeGender: string
{
    /**
     * Type of gender is Male
     *
     * @return string
     */
    case Male = 'male';

    /**
     * Type of gender Female
     *
     * @return string
     */
    case Female = 'female';
}
