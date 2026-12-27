<?php

namespace App\Enums;

enum Feature: string
{
    case Analytics = 'analytics';
    case Customers = 'customers';
    case Reviews = 'reviews';
    case Offers = 'offers';
}
