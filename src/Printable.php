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
 * Something a `Printer` can print. It's a marker, without methods of its own: the printer knows how to print each of
 * the printables in this package.
 *
 * @notFor Adding kinds of output in an application, since the printer doesn't know those. Build them from existing
 *         ones, with `Blocks`.
 * @see Blocks
 * @see Printer
 */
interface Printable
{
}
