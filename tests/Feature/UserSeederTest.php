<?php

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Support\Facades\Hash;

test('user seeder uses explicitly configured passwords', function () {
    config([
        'services.seed_users.user_password' => 'test-user-password',
        'services.seed_users.admin_password' => 'test-admin-password',
    ]);

    $this->seed(UserSeeder::class);

    $user = User::where('email', 'utilizador@biblioteca.pt')->firstOrFail();
    $admin = User::where('email', 'admin@biblioteca.pt')->firstOrFail();

    expect(Hash::check('test-user-password', $user->password))->toBeTrue();
    expect(Hash::check('test-admin-password', $admin->password))->toBeTrue();
    expect($admin->admin)->toBeTrue();
});

test('user seeder refuses to run without configured passwords', function () {
    config([
        'services.seed_users.user_password' => null,
        'services.seed_users.admin_password' => null,
    ]);

    $this->expectException(RuntimeException::class);
    $this->expectExceptionMessage(
        'Set SEED_USER_PASSWORD and SEED_ADMIN_PASSWORD before running UserSeeder.'
    );

    $this->seed(UserSeeder::class);
});
