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

namespace Lemonade\EmailGenerator\Component;

use Lemonade\EmailGenerator\Contract\ComponentInterface;
use Lemonade\EmailGenerator\Enum\ButtonVariant;
use Lemonade\EmailGenerator\Validation\InputValidator;
use Lemonade\EmailGenerator\ValueObject\Translation;

/**
 * A validated link presented as an email call-to-action button
 */
final readonly class Button implements ComponentInterface
{
    /**
     * Validates the button label and absolute HTTP link
     */
    public function __construct(
        private string|Translation $label,
        private string $url,
        private ButtonVariant $variant = ButtonVariant::Primary,
    ) {
        InputValidator::text($label);
        InputValidator::url($url);
    }

    /**
     * Returns the literal or translated button label
     */
    public function label(): string|Translation
    {
        return $this->label;
    }

    /**
     * Returns the validated link destination
     */
    public function url(): string
    {
        return $this->url;
    }

    /**
     * Returns the predefined visual emphasis
     */
    public function variant(): ButtonVariant
    {
        return $this->variant;
    }
}
