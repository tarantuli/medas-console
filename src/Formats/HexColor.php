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

class HexColor implements Format
{
    public static function create(string $color): static
    {
        return new static($color);
    }

    public function __construct(
        private string $color,
    )
    {
        $this->color = strtolower($this->color);

        if (!preg_match('/^#[0-9a-f]{6}$/', $this->color)) {
            throw new InvalidHexColor($this->color);
        }
    }

    public function color(): string
    {
        return $this->color;
    }
}
