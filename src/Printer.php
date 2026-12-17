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

interface Printer
{
    /** Prints the given blocks inline */
    public function print(Printable ...$blocks): self;

    /** Prints the given blocks inline and ends with a newline */
    public function printLine(Printable ...$blocks): self;

    /** Prints the given text as an inline block */
    public function printText(string|\Stringable $text, mixed $format = null): self;

    /** Prints a newline */
    public function printEol(): self;
}
