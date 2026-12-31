<?php

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Mail;
use Webkul\Support\Models\EmailLog;
use Webkul\Support\Services\EmailService;

require_once __DIR__.'/../../Helpers/SecurityHelper.php';
require_once __DIR__.'/../../Helpers/TestBootstrapHelper.php';

beforeEach(fn () => TestBootstrapHelper::ensureERPInstalled());

it('logs an email without an address as failed and keeps the original error', function () {
    SecurityHelper::authenticateWithPermissions([]);

    Mail::shouldReceive('to')->once()->andThrow(new Exception('The email has no recipient.'));

    expect(fn () => app(EmailService::class)->send(
        view: 'support::emails.layout',
        mailClass: Mailable::class,
        payload: [
            'subject' => 'Your Job Application',
            'to'      => ['address' => null, 'name' => 'Jane Doe'],
        ],
    ))->toThrow(Exception::class, 'The email has no recipient.');

    $log = EmailLog::query()->where('subject', 'Your Job Application')->sole();

    expect($log->status)->toBe('failed')
        ->and($log->error_message)->toBe('The email has no recipient.');
});
