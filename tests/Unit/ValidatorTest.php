<?php

use Core\Validator;

it('Validates a string', function () {
    expect(Validator::string('foobar'))->toBeTrue();
    expect(Validator::string(false))->toBeFalse();
    expect(Validator::string(''))->toBeFalse();
    
});

it('Validates a string with a minimum length', function () {
    expect(Validator::string('foobar', 20))->toBeFalse();
});

it('Validates an email', function () {
    expect(Validator::email('foobar'))->toBeFalse();
    expect(Validator::email('foobar@example.com'))->toBeTrue();
});

// tdd example (writes test before actual code, writes code based on tests)
it('Validates if a number is greater than another', function () {
    expect(Validator::greatenThan(1, 5))->toBeFalse();
    expect(Validator::greatenThan(105, 5))->toBeTrue();
})->only();
