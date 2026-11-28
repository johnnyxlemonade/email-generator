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

/**
 * Stable machine-readable codes independent of human-readable exception messages
 */
enum ErrorCode: string
{
    case ColorInvalid = 'color.invalid';
    case UrlInvalid = 'url.invalid';
    case TextInvalid = 'text.invalid';
    case TextListInvalid = 'text_list.invalid';
    case ValueOutOfRange = 'value.out_of_range';
    case LocaleInvalid = 'locale.invalid';
    case TranslationKeyInvalid = 'translation.key_invalid';
    case TranslationReplacementsInvalid = 'translation.replacements_invalid';
    case GroupChildrenInvalid = 'group.children_invalid';
    case GroupWidthInvalid = 'group.width_invalid';
    case ColumnsChildrenInvalid = 'columns.children_invalid';
    case ColumnsWidthInvalid = 'columns.width_invalid';
    case ButtonGroupButtonsInvalid = 'button_group.buttons_invalid';
    case StepsInvalid = 'steps.invalid';
    case StepsCurrentInvalid = 'steps.current_invalid';
    case StepsWidthInvalid = 'steps.width_invalid';
    case SocialLinksInvalid = 'social_links.invalid';
    case AttachmentListInvalid = 'attachment_list.invalid';
    case AttachmentFilenameInvalid = 'attachment.filename_invalid';
    case TableInvalid = 'table.invalid';
    case ComponentUnsupported = 'component.unsupported';
    case ConfigurationUnknownOption = 'config.unknown_option';
    case ConfigurationInvalidType = 'config.invalid_type';
    case WidthInvalid = 'width.invalid';
    case FontFamilyInvalid = 'font_family.invalid';
    case CompositionCycle = 'composition.cycle';
    case CompositionDepthExceeded = 'composition.depth_exceeded';
    case CompositionSizeExceeded = 'composition.size_exceeded';
}
