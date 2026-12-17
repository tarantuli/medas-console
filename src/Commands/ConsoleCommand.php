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
 * A command that can be run from the command line, as `group:name`.
 *
 * Any service that implements this is found automatically. Extend `BaseConsoleCommand` to only write the methods a
 * command needs.
 *
 * @see BaseConsoleCommand
 * @see CommandFailed
 */
interface ConsoleCommand
{
    /**
     * Returns the group the command is in. It must be the group service itself, since commands are looked up by
     * comparing the objects.
     */
    public function group(): ConsoleCommandGroup;

    /**
     * Returns the name of the command within its group, such as `clear-caches`.
     */
    public function name(): string;

    /**
     * Returns what to type to run the command: the path of its group and its name, such as `services:clear-caches`.
     */
    public function fullCommand(): string;

    /**
     * Returns words that run this command by themselves, without its group.
     *
     * An alias consists of lowercase letters, digits, dots and dashes, starts and ends with a letter or digit, and has
     * at least two characters. No two commands can have the same one. The alias of a command that creates something
     * starts with `c.`, such as `c.entity`.
     *
     * @return string[]
     * @cache The aliases of all commands are cached, so clear the caches after changing one.
     */
    public function aliases(): array;

    /**
     * Returns what the command does, for the command list and its help. It starts with a capital and has no period at
     * the end.
     */
    public function description(): string;

    /**
     * Returns the options the command takes. Giving it any other option is an error.
     *
     * `--help`, `-?` and `--debug` work for every command, so a command can't use those itself.
     *
     * @return Option[]
     */
    public function options(): array;

    /**
     * Returns the arguments the command takes, in the order in which they're given. Giving it more than these is an
     * error.
     *
     * Required arguments come before optional ones. Only the last one can be variadic.
     *
     * @return Argument[]
     */
    public function arguments(): array;

    /**
     * Runs the command.
     *
     * Returning means that it succeeded, so don't print an error and return: a script that runs the command would take
     * that for a success.
     *
     * @throws CommandFailed When the command can't do what was asked.
     */
    public function process(CommandInput $input): void;
}
