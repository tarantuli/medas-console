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

class Blocks implements Printable
{
    /** @var Printable|null[] */
    public array $blocks;

    public function __construct(Printable|null ...$blocks)
    {
        $this->blocks = $blocks;
    }
}
