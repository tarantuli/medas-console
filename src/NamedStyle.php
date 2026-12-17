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
 * Implemented by application-defined enums that expose a fixed palette of named, reusable styles
 * — e.g. `enum AppStyle implements NamedStyle { case Success; case Error; ... }` with a `style()`
 * method matching each case to a {@see Style}. Mirrors how {@see Formats\SafeColor} is a fixed,
 * enum-declared palette of colors, one level up: a fixed, enum-declared palette of whole styles.
 */
interface NamedStyle
{
    public function style(): Style;
}
