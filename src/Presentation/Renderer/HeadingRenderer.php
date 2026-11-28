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

namespace Lemonade\EmailGenerator\Presentation\Renderer;

use Lemonade\EmailGenerator\Component\Heading;
use Lemonade\EmailGenerator\Contract\ComponentInterface;
use Lemonade\EmailGenerator\Enum\HorizontalAlignment;
use Lemonade\EmailGenerator\Presentation\ComponentRenderer;
use Lemonade\EmailGenerator\Presentation\Contract\HtmlComponentRendererInterface;
use Lemonade\EmailGenerator\Presentation\RenderContext;
use Lemonade\EmailGenerator\Presentation\RenderedComponent;

/**
 * Renders Heading content without its outer layout row
 *
 * @implements HtmlComponentRendererInterface<Heading>
 *
 * @internal
 */
final readonly class HeadingRenderer implements HtmlComponentRendererInterface
{
    /**
     * Renders safe inline content with the element and font size for its heading level
     *
     * @param Heading $component
     */
    public function render(
        ComponentInterface $component,
        RenderContext $context,
        ComponentRenderer $dispatcher,
        int $contentWidth,
    ): RenderedComponent {
        $size = [1 => 28, 2 => 22, 3 => 18, 4 => 16, 5 => 14, 6 => 13][$component->level()];
        $alignment = $component->alignment();
        $attribute = $alignment === HorizontalAlignment::Left ? '' : ' align="' . $alignment->value . '"';
        $style = $alignment === HorizontalAlignment::Left ? '' : 'text-align:' . $alignment->value . ';';

        return new RenderedComponent('<h' . $component->level() . $attribute . ' style="margin:0;' . $style
            . 'font-family:' . $context->config()->fontFamily()->css() . ';font-size:'
            . $size . 'px;line-height:' . ($size + 8) . 'px;font-weight:bold;">'
            . RichTextRenderer::render($component->content(), $context) . '</h' . $component->level() . '>', spacingAfter: 12);
    }
}
