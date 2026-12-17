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

interface ConsoleCommand
{
    public function group(): ConsoleCommandGroup;

    public function name(): string;

    public function fullCommand(): string;

    /**
     * This should return an array of alias words.
     *
     * Each word can be used as a direct alias to this command, bypassing both the group name and the command name
     * when invoking. Each alias should consist of lowercase letters, numbers, dots, and dashes only and must be
     * at least two characters long.
     *
     * Commands that create something should start with "c.", e.g. "c.entity"
     */
    public function aliases(): array;

    /**
     * This should start with a capital and not end in a period.
     */
    public function description(): string;

    /**
     * This should return an array of Option objects. If an option is passed that is not defined here,
     * it will throw an exception.
     *
     * @return Option[]
     */
    public function options(): array;

    /**
     * This should return an array of Argument objects. If an argument is passed that is not defined here,
     * it will throw an exception.
     *
     * Required arguments should be listed before optional ones. At most one argument may be variadic,
     * and it must be the last one in the array.
     *
     * @return Argument[]
     */
    public function arguments(): array;

    public function process(CommandInput $input): void;
}
