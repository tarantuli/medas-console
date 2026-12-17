<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Console\Formats;

use Medas\Console\Exceptions\InvalidHexColor;

/**
 * A text colour given as a hexadecimal code, such as `#ff8700`.
 *
 * @assumes The colour is one of the 256 that terminals support. This class only checks how the code is written, so any
 *          other colour fails when it's printed.
 * @see SafeColor
 */
class HexColor implements Format
{
    /**
     * @throws InvalidHexColor When `$color` isn't a `#` with six hexadecimal digits.
     */
    public static function create(string $color): static
    {
        return new static($color);
    }

    /**
     * @throws InvalidHexColor When `$color` isn't a `#` with six hexadecimal digits.
     */
    public function __construct(
        private string $color,
    )
    {
        $this->color = strtolower($this->color);

        if (!preg_match('/^#[0-9a-f]{6}$/', $this->color)) {
            throw new InvalidHexColor($this->color);
        }
    }

    /**
     * Returns the code in lower case, with the `#`.
     */
    public function color(): string
    {
        return $this->color;
    }
}
