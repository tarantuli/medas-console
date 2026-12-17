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

class Text implements Printable
{
    /** @param Formats\Format|Formats\Format[] $format */
    public static function create(string|\Stringable $text, ...$format): self
    {
        return new self($text, ...$format);
    }

    public string $text;

    /** @var Formats\Format[] */
    public array $format;

    /** @param Formats\Format[] $format */
    public function __construct(
        string|\Stringable  $text,
        Formats\Format|null ...$format,
    )
    {
        $this->text = (string) $text;
        $this->format = $format;
    }

    public function __toString(): string
    {
        return $this->text;
    }
}
