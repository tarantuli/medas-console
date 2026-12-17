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
 * The base of most command groups. It builds the path of the group from its own name and those of its parents.
 */
readonly abstract class BaseConsoleCommandGroup implements ConsoleCommandGroup
{
    public function path(): string
    {
        return ($this->parent() ? $this->parent()->path() . ':' : '') . $this->name();
    }
}
