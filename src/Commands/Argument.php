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

use Medas\Core\Interfaces\Validator;

/**
 * A positional argument of a `ConsoleCommand`: a value that's recognised by its place on the command line, unlike an
 * `Option`. The command gets the value by name, from `CommandInput::getArgument()`.
 *
 * @assumes Required arguments are listed before optional ones, and a variadic argument is the last one, in what
 *          `ConsoleCommand::arguments()` returns.
 * @see ConsoleCommand
 * @see Option
 */
class Argument
{
    /**
     * An argument that must be given. The command isn't run without it, so `$default` is never used.
     */
    public static function required(
        string         $name,
        Validator|null $validator = null,
        string|null    $description = null,
        mixed          $default = null,
    ): static
    {
        return new static($name, true, false, $validator, $description, $default);
    }

    /**
     * An argument that may be left out. The command then gets `$default`.
     */
    public static function optional(
        string         $name,
        Validator|null $validator = null,
        string|null    $description = null,
        mixed          $default = null,
    ): static
    {
        return new static($name, false, false, $validator, $description, $default);
    }

    /**
     * An argument that gathers all remaining values in an array. It must be the last one. When no values are given, the
     * command gets `$default` as it is, so `null` and not an empty array.
     */
    public static function variadic(
        string         $name,
        bool           $required = false,
        Validator|null $validator = null,
        string|null    $description = null,
        mixed          $default = null,
    ): static
    {
        return new static($name, $required, true, $validator, $description, $default);
    }

    public function __construct(
        /**
         * The name that `CommandInput::getArgument()` takes. It's also shown in the help of the command.
         */
        public string         $name,

        /**
         * Whether the command needs a value for this argument. Without one, it gets the default.
         */
        public bool           $required = true,

        /**
         * Whether this argument gathers all remaining values in an array, instead of taking one value. Only the last
         * argument of a command can do that.
         */
        public bool           $isVariadic = false,

        /**
         * Checks each given value, which is always a string. The default isn't checked.
         */
        public Validator|null $validator = null,

        /**
         * A short description for the help of the command.
         */
        public string|null    $description = null,

        /**
         * What the command gets when no value is given for an optional argument.
         */
        public mixed          $default = null,
    )
    {
    }
}
