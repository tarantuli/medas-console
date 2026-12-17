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
 * A group of console commands, which gives them the part before the last colon: `services` in `services:clear-caches`.
 * A group can be in another group.
 *
 * Any service that implements this is found automatically. Extend `BaseConsoleCommandGroup` to only write its name and
 * parent.
 *
 * @see BaseConsoleCommandGroup
 */
interface ConsoleCommandGroup
{
    /**
     * Returns the group this one is in, or `null` when it's at the top. It must be the group service itself, since
     * groups are looked up by comparing the objects.
     */
    public function parent(): ConsoleCommandGroup|null;

    /**
     * Returns the name of this group by itself, without those of its parents.
     */
    public function name(): string;

    /**
     * Returns the names of the parents and of this group, joined by colons.
     */
    public function path(): string;
}
