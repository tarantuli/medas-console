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
 * The differences between two texts, printed with a colour for added and removed lines.
 *
 * @assumes The text is in the unified diff format, with a `+`, `-`, `@` or space at the start of each line.
 * @notFor Comparing texts. It only takes the result of a comparison.
 */
readonly class Diff implements Printable
{
    public function __construct(
        /** The diff itself, in the unified format. */
        public string $output,
    )
    {
    }
}
