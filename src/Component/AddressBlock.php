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
use Lemonade\EmailGenerator\ValueObject\Address;

/**
 * Internationally neutral postal and contact address
 */
final readonly class AddressBlock implements ComponentInterface
{
    /**
     * Creates a presentation from validated address data
     */
    public function __construct(private Address $address) {}

    /**
     * Returns the address data used by this composition
     */
    public function address(): Address
    {
        return $this->address;
    }
}
