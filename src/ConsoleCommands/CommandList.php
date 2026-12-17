<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Console\ConsoleCommands;

use Medas\Console\{
    CommandRepository,
    Commands\Argument,
    Commands\BaseConsoleCommand,
    Commands\CommandInput,
    Commands\ConsoleCommandGroup,
    Formats\SafeColor,
    Printer,
    Table,
    Text
};
use Medas\Core\Attributes\Service;

/**
 * Console command `console:command-list`: prints every command with its aliases and description. With an argument, only
 * those that have that text in one of the three, in upper or lower case.
 */
#[Service]
readonly class CommandList extends BaseConsoleCommand
{
    public function __construct(
        /** Has the commands to list. */
        private CommandRepository $commandRepository,

        /** The `console` group this command is listed under. */
        private Group             $group,

        /** Prints the list. */
        private Printer           $printer,
    )
    {
    }

    public function group(): ConsoleCommandGroup
    {
        return $this->group;
    }

    public function name(): string
    {
        return 'command-list';
    }

    public function description(): string
    {
        return 'Prints a list of all available commands';
    }

    public function arguments(): array
    {
        return [new Argument('filter', false)];
    }

    public function process(CommandInput $input): void
    {
        $data = [];

        $filter = $input->hasArgument('filter')
            ? '/' . preg_quote($input->getArgument('filter'), '/') . '/i'
            : null;

        foreach ($this->commandRepository->getAllCommands() as $command) {
            if ($filter) {
                $fullText = $command->fullCommand()
                    . ' '
                    . implode(', ', $command->aliases())
                    . ' '
                    . $command->description();

                if (preg_match($filter, $fullText) === 0) {
                    continue;
                }
            }

            $data[] = [
                Text::create($command->fullCommand(), SafeColor::Green),
                Text::create(implode(', ', $command->aliases()), SafeColor::LightYellow),
                Text::create($command->description(), SafeColor::LightGray),
            ];
        }

        $this->printer
            ->printLine()
            ->printLine(Text::create('Available commands', SafeColor::White))
            ->printLine()
            ->printLine(Table::create(['Command', 'Aliases', 'Description'], $data));
    }
}
