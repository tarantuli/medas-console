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
 * The base of most console commands: one without aliases, options or arguments, until a subclass overrides those
 * methods.
 */
readonly abstract class BaseConsoleCommand implements ConsoleCommand
{
    public function fullCommand(): string
    {
        return $this->group()->path() . ':' . $this->name();
    }

    public function aliases(): array
    {
        return [];
    }

    public function options(): array
    {
        return [];
    }

    public function arguments(): array
    {
        return [];
    }
}
