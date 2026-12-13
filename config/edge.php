<?php

return [
    'archive_key_path'=>env('CASHIER_ARCHIVE_KEY_PATH'),
    'archive_path'=>env('CASHIER_ARCHIVE_PATH'),
    'archive_days'=>(int)env('CASHIER_ARCHIVE_DAYS',30),
    'mysqldump'=>env('CASHIER_MYSQLDUMP','mysqldump'),
    'license_private_key_path'   => env('EDGE_LICENSE_PRIVATE_KEY_PATH'),
    'require_tls'                => env('EDGE_REQUIRE_TLS', env('APP_ENV') === 'production'),
    'require_request_signatures' => env('EDGE_REQUIRE_REQUEST_SIGNATURES', true),
    'signature_ttl_seconds'      => (int) env('EDGE_SIGNATURE_TTL_SECONDS', 120),
    'process_events_inline'      => env('EDGE_PROCESS_EVENTS_INLINE', env('APP_ENV') === 'testing'),
    'max_sync_batch_size'        => (int) env('EDGE_MAX_SYNC_BATCH_SIZE', 100),
];
