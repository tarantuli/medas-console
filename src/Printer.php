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
 * Prints to the console. Commands use this instead of `echo`, so they only have to say what to print and not how.
 *
 * This package has no implementation of it. The default one is in `medas-console-printer`.
 *
 * @see Printable
 */
interface Printer
{
    /** Prints the blocks right after each other, without a line break at the end. */
    public function print(Printable ...$blocks): self;

    /** Prints the blocks right after each other, and then a line break. Without blocks, it prints an empty line. */
    public function printLine(Printable ...$blocks): self;

    /**
     * Prints a text, without a line break at the end.
     *
     * @param Formats\Format|null $format
     */
    public function printText(string|\Stringable $text, mixed $format = null): self;

    /** Prints a line break. */
    public function printEol(): self;
}
