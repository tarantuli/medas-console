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
 * Gives access to every console command of the application and its packages.
 *
 * @see Commands\ConsoleCommand
 */
interface CommandRepository
{
    /**
     * Returns every command, in the order in which they should be listed.
     *
     * @return Commands\ConsoleCommand[]
     */
    public function getAllCommands(): array;
}
