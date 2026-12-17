<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Console;

/**
 * For an enum in an application that names its styles, so the same kind of text looks the same everywhere. It does for
 * whole styles what `SafeColor` does for colours.
 *
 * @example
 * ```php
 * enum AppStyle implements NamedStyle
 * {
 *     case Success;
 *     case Error;
 *
 *     public function style(): Style
 *     {
 *         return match ($this) {
 *             self::Success => Style::create(SafeColor::Green),
 *             self::Error => Style::create(SafeColor::Red, bold: true),
 *         };
 *     }
 * }
 *
 * Text::create('Done', AppStyle::Success->style());
 * ```
 * @see Style
 */
interface NamedStyle
{
    /** Returns the style that goes with this name. */
    public function style(): Style;
}
