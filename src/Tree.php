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
 * Anything with a hierarchy, printed as an indented tree. The nodes can be of any type, since two closures say what the
 * label and the children of a node are.
 *
 * @assumes The children of a node are a list, with keys that count up from `0`. With other keys, the lines of the tree
 *          are drawn wrongly.
 * @assumes No node is below itself, or printing never ends.
 * @performance `$children` is called twice for every node, so it shouldn't do the work again each time.
 * @example
 * ```php
 * new Tree(
 *     rootNode: $category,
 *     label: fn(Category $category) => Text::create($category->name, SafeColor::LightYellow),
 *     children: fn(Category $category) => $category->children,
 * );
 * ```
 */
class Tree implements Printable
{
    public function __construct(
        /** The node at the top, which is printed too. */
        public mixed    $rootNode,

        /** @param Closure(mixed): Printable|string $label */
        public \Closure $label,

        /** @param Closure(mixed): iterable&\Countable $children */
        public \Closure $children,
    )
    {
    }
}
