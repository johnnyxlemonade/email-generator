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

namespace Lemonade\EmailGenerator\Exception;

use LogicException;

/**
 * Reports unsupported rendering or invalid composition structure with a stable error code
 */
final class CompositionException extends LogicException
{
    /**
     * Associates a composition error code with its human-readable message
     */
    public function __construct(private readonly ErrorCode $errorCode, string $message)
    {
        parent::__construct($message);
    }

    /**
     * Returns the stable composition error code
     */
    public function errorCode(): ErrorCode
    {
        return $this->errorCode;
    }
}
