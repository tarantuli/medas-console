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

use Medas\Console\Exceptions\UndeclaredArgumentRequested;

/**
 * What was given on the command line to one run of a command: the values of its arguments and options.
 *
 * The input has been checked against the declarations of the command before it gets here: every required argument has a
 * value, and there are no unknown options.
 *
 * @see Argument
 * @see Option
 */
readonly class CommandInput
{
    public function __construct(
        /**
         * The value of every declared argument, by the name of the `Argument`. Those that weren't given have their
         * default.
         */
        private array $arguments = [],

        /**
         * The options that were given, by their long code. An option without a value has `true`.
         */
        private array $options = [],
    )
    {
    }

    /**
     * Whether the argument has a value. A default counts as one too, unless it's `null`. A name that the command
     * doesn't declare gives `false`.
     */
    public function hasArgument(string $name): bool
    {
        return array_key_exists($name, $this->arguments) && $this->arguments[$name] !== null;
    }

    /**
     * Returns the value of an argument: a string, an array of strings for a variadic argument, or the default when it
     * wasn't given.
     *
     * @throws UndeclaredArgumentRequested When the command doesn't declare an argument with this name.
     */
    public function getArgument(string $name): mixed
    {
        if (!array_key_exists($name, $this->arguments)) {
            throw new UndeclaredArgumentRequested($name, array_keys($this->arguments));
        }

        return $this->arguments[$name];
    }

    /**
     * Whether the option was given, with or without a value.
     *
     * @param string $name The long code of the option, also when its short code was used
     */
    public function hasOption(string $name): bool
    {
        return array_key_exists($name, $this->options);
    }

    /**
     * Returns the value of an option: a string, `true` when it was given without a value, or `null` when it wasn't
     * given. An option that the command doesn't declare gives `null` too, so a typo in the name goes unnoticed.
     *
     * @param string $name The long code of the option, also when its short code was used
     */
    public function getOption(string $name): mixed
    {
        return $this->options[$name] ?? null;
    }
}
