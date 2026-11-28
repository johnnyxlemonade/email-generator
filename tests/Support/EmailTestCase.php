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

namespace Lemonade\EmailGenerator\Tests\Support;

use DOMDocument;
use DOMXPath;
use Lemonade\EmailGenerator\EmailGenerator;
use Lemonade\EmailGenerator\EmailServiceProvider;
use Lemonade\EmailGenerator\Presentation\HtmlRenderer;
use Lemonade\Framework\Core\Context\ApplicationContext;
use Lemonade\Framework\Core\Context\DebugMode;
use Lemonade\Framework\Core\Context\Environment;
use Lemonade\Framework\Core\Context\Path;
use Lemonade\Framework\Localization\Config\LocalizationConfigDefinition;
use Lemonade\Framework\Localization\Config\LocalizationConfigResolver;
use Lemonade\Framework\Localization\FileTranslator;
use Lemonade\Framework\Localization\TranslationResourceRegistry;
use PHPUnit\Framework\TestCase;

/**
 * Provides fixture localization, email generation and HTML queries for package tests
 */
abstract class EmailTestCase extends TestCase
{
    private ?FileTranslator $translator = null;
    private ?EmailGenerator $emails = null;

    /**
     * Creates a testing application context rooted in the fixture directory
     */
    public static function context(): ApplicationContext
    {
        return new ApplicationContext(Environment::Testing, new Path(__DIR__ . '/../Fixtures', __DIR__ . '/../Fixtures/public'), new DebugMode(false));
    }

    protected function translator(): FileTranslator
    {
        $this->initializeFixtures();

        return $this->translator ?? throw new \LogicException('Email test translator was not initialized.');
    }

    protected function emails(): EmailGenerator
    {
        $this->initializeFixtures();

        return $this->emails ?? throw new \LogicException('Email generator was not initialized.');
    }

    /**
     * Initializes fixture translations and an email generator on first use
     */
    private function initializeFixtures(): void
    {
        if ($this->translator !== null && $this->emails !== null) {
            return;
        }

        $config = (new LocalizationConfigResolver())->resolve(
            LocalizationConfigDefinition::create()->defaultLocale('cs')->fallbackLocale('en')->supportedLocales(['cs', 'en']),
        );
        $resources = new TranslationResourceRegistry();
        $resources->register(dirname(__DIR__, 2) . '/resources/Language', EmailServiceProvider::class);
        $this->translator = new FileTranslator(self::context(), $config, $resources);
        $this->emails = new EmailGenerator(new HtmlRenderer($this->translator), $config->defaultLocale);
    }

    /**
     * Parses generated HTML for structural assertions while restoring libxml error handling
     */
    protected function xpath(string $html): DOMXPath
    {
        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);

        try {
            self::assertTrue($document->loadHTML($html));
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }

        return new DOMXPath($document);
    }
}
