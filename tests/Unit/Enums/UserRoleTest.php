<?php

use App\Enums\UserRole;

test('user roles expose the expected values', function () {
    expect(UserRole::Admin->value)->toBe('admin')
        ->and(UserRole::Dev->value)->toBe('dev')
        ->and(UserRole::User->value)->toBe('user');
});

test('user role labels are human friendly', function () {
    expect(UserRole::Admin->label())->toBe('Administrador')
        ->and(UserRole::Dev->label())->toBe('Dev')
        ->and(UserRole::User->label())->toBe('Usuario');
});
