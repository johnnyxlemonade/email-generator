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

use InvalidArgumentException;
use Lemonade\EmailGenerator\Configuration\{EmailConfig, EmailConfigDefinition, EmailConfigResolver};
use Lemonade\EmailGenerator\Enum\EmailWidth;
use Lemonade\EmailGenerator\Enum\FontFamily;
use Lemonade\EmailGenerator\ValueObject\{Color, EmailPalette};
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Verifies configuration defaults, ordered overrides and invalid settings
 */
final class ConfigTest extends TestCase
{
    public function testDefinitionNormalizesColorValues(): void
    {
        $defaults = new EmailConfig();
        self::assertSame(EmailWidth::Standard, $defaults->width());
        self::assertEquals(new EmailPalette(), $defaults->palette());
        self::assertSame(FontFamily::Arial, $defaults->fontFamily());
        $config = (new EmailConfigResolver())->resolve(EmailConfigDefinition::fromArrayData(['background_color' => 'ABC']));
        self::assertSame('#aabbcc', $config->backgroundColor()->hex());
    }

    public function testDefaultsAndOrderedOverrides(): void
    {
        $resolver = new EmailConfigResolver();
        self::assertEquals(new EmailConfig(), $resolver->resolve());
        $base = EmailConfigDefinition::create()->width(EmailWidth::Compact)->accentColor(new Color('#ff0000'))
            ->backgroundColor(new Color('#eeeeee'))->fontFamily(FontFamily::Georgia);
        $override = EmailConfigDefinition::create()->width(EmailWidth::Wide)->accentColor(new Color('#00ff00'))
            ->textColor(new Color('#111111'))->contentColor(new Color('#fafafa'))->buttonTextColor(new Color('#000000'));
        $resolved = $resolver->resolve($base, $override);
        self::assertSame(EmailWidth::Wide, $resolved->width());
        self::assertSame('#00ff00', $resolved->accentColor()->hex());
        self::assertSame('#eeeeee', $resolved->backgroundColor()->hex());
        self::assertSame('#111111', $resolved->textColor()->hex());
        self::assertSame('#fafafa', $resolved->contentColor()->hex());
        self::assertSame('#000000', $resolved->buttonTextColor()->hex());
        self::assertSame(FontFamily::Georgia, $resolved->fontFamily());
        self::assertSame(EmailWidth::Compact, $resolver->resolve($base)->width());
        self::assertEquals($override, EmailConfigDefinition::fromArrayData($override->toArray()));
    }

    public function testEverySupportedEmailWidthResolvesFromPublicConfiguration(): void
    {
        $resolver = new EmailConfigResolver();

        foreach (EmailWidth::cases() as $width) {
            $config = $resolver->resolve(EmailConfigDefinition::create()->width($width));

            self::assertSame($width, $config->width());
        }
    }

    /**
     * @param array<mixed> $values
     */
    #[DataProvider('invalidConfiguration')]
    public function testInvalidConfigurationFailsExplicitly(array $values): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new EmailConfigResolver())->resolve(EmailConfigDefinition::fromArrayData($values));
    }

    /**
     * @return iterable<string, array{array<mixed>}>
     */
    public static function invalidConfiguration(): iterable
    {
        yield 'narrow' => [['width' => 319]];
        yield 'unsupported width' => [['width' => 1001]];
        yield 'string width' => [['width' => '600']];
        yield 'null width' => [['width' => null]];
        yield 'boolean width' => [['width' => true]];
        yield 'float width' => [['width' => 600.0]];
        yield 'unknown key' => [['widht' => 600]];
        yield 'numeric key' => [[0 => 600]];
        yield 'wrong color type' => [['accent_color' => 123]];
        yield 'wrong font type' => [['font_family' => 123]];
        yield 'unknown font' => [['font_family' => 'comic_sans']];
        yield 'color CSS injection' => [['accent_color' => '#ffffff;display:none']];
        yield 'color HTML injection' => [['text_color' => '"><script>']];
        yield 'invalid color length' => [['background_color' => '#ffff']];
    }
}
