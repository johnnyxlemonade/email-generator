<?php

declare(strict_types=1);

/*
 * This file is part of the Lemonade Framework.
 *
 * (c) Jan Mudrak <honzamudrak@gmail.com>
 *
 * This source file is licensed under the Apache License, Version 2.0.
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Lemonade\EmailGenerator\Tests\Unit;

use Closure;
use Lemonade\EmailGenerator\Component\Button;
use Lemonade\EmailGenerator\Component\Spacer;
use Lemonade\EmailGenerator\Component\Text;
use Lemonade\EmailGenerator\Configuration\EmailConfigDefinition;
use Lemonade\EmailGenerator\Configuration\EmailConfigResolver;
use Lemonade\EmailGenerator\Exception\ErrorCode;
use Lemonade\EmailGenerator\Exception\InvalidInputException;
use Lemonade\EmailGenerator\ValueObject\Color;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Verifies stable error codes across public validation boundaries
 */
final class ExceptionTest extends TestCase
{
    #[DataProvider('invalidInputs')]
    public function testErrorsExposeStableTypedCodes(Closure $operation, ErrorCode $expected): void
    {
        try {
            $operation();
            self::fail('Invalid input was accepted.');
        } catch (InvalidInputException $exception) {
            self::assertSame($expected, $exception->errorCode());
            self::assertNotSame('', $exception->getMessage());
        }
    }

    public function testInvalidWidthMessageListsEverySupportedVariant(): void
    {
        $this->expectException(InvalidInputException::class);
        $this->expectExceptionMessage(
            'Email width must be 480 (Compact), 600 (Standard), 800 (Wide) or 1200 (Desktop).',
        );

        (new EmailConfigResolver())->resolve(EmailConfigDefinition::fromArrayData(['width' => 1000]));
    }

    /**
     * @return iterable<string, array{Closure(): mixed, ErrorCode}>
     */
    public static function invalidInputs(): iterable
    {
        yield 'color' => [static fn() => new Color('red'), ErrorCode::ColorInvalid];
        yield 'URL' => [static fn() => new Button('Open', 'javascript:alert(1)'), ErrorCode::UrlInvalid];
        yield 'text' => [static fn() => new Text("\xFF"), ErrorCode::TextInvalid];
        yield 'dimension' => [static fn() => new Spacer(-1), ErrorCode::ValueOutOfRange];
        yield 'width' => [static fn() => (new EmailConfigResolver())->resolve(EmailConfigDefinition::fromArrayData(['width' => 640])), ErrorCode::WidthInvalid];
        yield 'font family' => [static fn() => (new EmailConfigResolver())->resolve(EmailConfigDefinition::fromArrayData(['font_family' => 'unknown'])), ErrorCode::FontFamilyInvalid];
        yield 'config type' => [static fn() => (new EmailConfigResolver())->resolve(EmailConfigDefinition::fromArrayData(['width' => '600'])), ErrorCode::ConfigurationInvalidType];
        yield 'config key' => [static fn() => (new EmailConfigResolver())->resolve(EmailConfigDefinition::fromArrayData(['unknown' => true])), ErrorCode::ConfigurationUnknownOption];
    }
}
