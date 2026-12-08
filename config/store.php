<?php

return [
    'brand_name' => env('STORE_BRAND_NAME', 'Amigo Shines'),
    'tagline' => env('STORE_TAGLINE', 'গাড়ির যত্নে প্রতিদিন'),
    'announcement' => env('STORE_ANNOUNCEMENT', 'সারা দেশে ডেলিভারি'),
    'contact_phone' => env('STORE_CONTACT_PHONE', '01736130130'),
    'contact_email' => env('STORE_CONTACT_EMAIL', ''),
    'address' => env('STORE_ADDRESS', 'Baya Bazar, Airport Road, Paba, Rajshahi-6210'),
    'delivery_fee' => (int) env('STORE_DELIVERY_FEE', 80),
    'bkash_number' => env('BKASH_RECEIVER_NUMBER', '01736130130'),
    'low_stock_threshold' => (int) env('LOW_STOCK_THRESHOLD', 5),
];
