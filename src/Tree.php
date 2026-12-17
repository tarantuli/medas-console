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
 * A tree that consists of nodes with labels and children
 */
class Tree implements Printable
{
    public function __construct(
        public mixed    $rootNode,

        /** @param Closure(mixed): Printable|string $label */
        public \Closure $label,

        /** @param Closure(mixed): iterable&\Countable $children */
        public \Closure $children,
    )
    {
    }
}
