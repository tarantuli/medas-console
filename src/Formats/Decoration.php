<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Console\Formats;

/**
 * What a text can have besides a colour. A terminal that doesn't support one of these ignores it.
 */
enum Decoration implements Format
{
    case Bold;
    case Dim;
    case Underlined;
}
