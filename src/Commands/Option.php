<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Console\Commands;

/**
 * A named option of a `ConsoleCommand`, such as `--format=csv` or `-f=csv`. It can be given anywhere after the command.
 *
 * The three named constructors say whether it takes a value:
 *
 * - `noValue()`: never, like `--verbose`
 * - `valueAllowed()`: it may, like `--format` or `--format=csv`
 * - `valueRequired()`: always, like `--format=csv`
 *
 * The value always follows an equals sign. In `--format csv`, the `csv` is an argument and not the value of the option.
 *
 * @see Argument
 * @see ConsoleCommand
 */
class Option
{
    /**
     * An option that may have a value, such as `--format` or `--format=csv`.
     */
    public static function valueAllowed(
        string      $longCode,
        string|null $shortCode = null,
        string|null $description = null
    ): static
    {
        return new static($longCode, $shortCode, true, description: $description);
    }

    /**
     * An option that can't be given without a value, such as `--format=csv`. The option itself can be left out.
     */
    public static function valueRequired(
        string      $longCode,
        string|null $shortCode = null,
        string|null $description = null
    ): static
    {
        return new static($longCode, $shortCode, true, true, description: $description);
    }

    /**
     * A flag, such as `--verbose` or `-v`. When it's given, its value is `true`.
     */
    public static function noValue(
        string      $longCode,
        string|null $shortCode = null,
        string|null $description = null
    ): static
    {
        return new static($longCode, $shortCode, description: $description);
    }

    public function __construct(
        /**
         * The full name, without the dashes: `'format'` for `--format`. `CommandInput` knows the option by this name.
         */
        public string      $longCode,

        /**
         * One character to use instead of the long code, without the dash: `'f'` for `-f`.
         */
        public string|null $shortCode = null,

        /**
         * Whether this option may have a value.
         */
        public bool        $valueAllowed = false,

        /**
         * Whether this option can't be given without a value. This needs `$valueAllowed` too.
         */
        public bool        $valueRequired = false,

        /**
         * A short description for the help of the command.
         */
        public string|null $description = null,
    )
    {
    }
}
