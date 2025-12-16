<?php

namespace Mafioznek\Git9;

class PasswordValidTest extends PasswordValid
{
    public static function passwordProvider(): array
    {
        return [
            ['Password1', true],
            ['Test1234', true],
            ['MyPass123', true],
            ['VALID123password', true],
            ['A1bcdefg', true],
            ['Ab1', false],
            ['', false],
            ['password1', false],
            ['Abcdefgh', false],
            ['Pass word1', false],
        ];
    }
}