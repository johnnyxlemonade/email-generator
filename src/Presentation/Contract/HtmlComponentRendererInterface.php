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

namespace Lemonade\EmailGenerator\Presentation\Contract;

use Lemonade\EmailGenerator\Contract\ComponentInterface;
use Lemonade\EmailGenerator\Presentation\ComponentRenderer;
use Lemonade\EmailGenerator\Presentation\RenderContext;
use Lemonade\EmailGenerator\Presentation\RenderedComponent;

/**
 * Renders one component's content separately from shared layout rows
 *
 * @template T of ComponentInterface
 *
 * @internal
 */
interface HtmlComponentRendererInterface
{
    /**
     * Returns content and row sizing, or null to omit an invisible component
     *
     * Nested content uses the supplied dispatcher with its reduced available width
     *
     * @param T $component
     */
    public function render(
        ComponentInterface $component,
        RenderContext $context,
        ComponentRenderer $dispatcher,
        int $contentWidth,
    ): ?RenderedComponent;
}
