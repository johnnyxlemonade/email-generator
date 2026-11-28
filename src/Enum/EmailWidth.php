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

namespace Lemonade\EmailGenerator\Enum;

/**
 * Supported maximum email widths in pixels
 */
enum EmailWidth: int
{
    case Compact = 480;
    case Standard = 600;
    case Wide = 800;
    case Desktop = 1200;
}
