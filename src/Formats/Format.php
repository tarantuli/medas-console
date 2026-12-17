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

use Medas\Console\Style;

/**
 * Something that changes how a text looks, such as a colour. It's a marker, without methods of its own: the printer
 * knows how to print each of the formats in this package.
 *
 * @notFor Adding formats in an application, since the printer doesn't know those. Combine existing ones in a `Style`.
 * @see Style
 */
interface Format
{
}
