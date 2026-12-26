<?php

return [

    /*
    | Seasonal theme: "halloween", "christmas", "none", or empty for automatic
    | (October => halloween, December => christmas).
    */
    'season' => env('SHOP_SEASON'),

    /* Timezone of the times entered and shown in the admin panel. */
    'timezone' => env('SHOP_TIMEZONE', 'Europe/Prague'),

];
