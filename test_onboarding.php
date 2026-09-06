<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = \Illuminate\Http\Request::create(
        'http://hainan.test/hainan',
        'GET'
    )
);

// We will find a student user to login
$user = \App\Models\User::where('role', 'student')->first();
if (!$user) {
    echo "No student user found\n";
    exit;
}

auth()->login($user);

// Simulate the Step 2 request
$request = \Illuminate\Http\Request::create(
    'http://hainan.test/hainan/student/onboarding',
    'POST',
    [
        'step' => 2,
        'first_name' => 'John',
        'last_name' => 'Doe',
        'gender' => 'male',
        'nationality' => 'Bahamas',
        'date_of_birth' => '1999-01-01',
        'passport_number' => '5467890',
        'passport_expiry' => '2026-08-08',
        'address' => 'dfggh',
    ]
);

$request->headers->set('Accept', 'application/json');
$request->headers->set('X-Requested-With', 'XMLHttpRequest');

$response = $kernel->handle($request);
echo "Status: " . $response->getStatusCode() . "\n";
echo "Content:\n" . $response->getContent() . "\n";
