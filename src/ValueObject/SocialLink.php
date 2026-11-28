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

namespace Lemonade\EmailGenerator\ValueObject;

use Lemonade\EmailGenerator\Validation\InputValidator;

/**
 * A labeled absolute HTTP link to a social profile
 */
final readonly class SocialLink
{
    /**
     * Validates the visible label and profile URL
     */
    public function __construct(private string|Translation $label, private string $url)
    {
        InputValidator::text($label);
        InputValidator::url($url);
    }

    /**
     * Returns the literal or translated profile label
     */
    public function label(): string|Translation
    {
        return $this->label;
    }

    /**
     * Returns the validated profile URL
     */
    public function url(): string
    {
        return $this->url;
    }
}
