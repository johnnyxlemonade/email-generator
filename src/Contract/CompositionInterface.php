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

namespace Lemonade\EmailGenerator\Contract;

/**
 * Expands custom content into built-in components or further logical compositions
 */
interface CompositionInterface extends ComponentInterface
{
    /**
     * Returns child components in expansion order for snapshotting into a document
     *
     * @return iterable<ComponentInterface>
     */
    public function components(): iterable;
}
