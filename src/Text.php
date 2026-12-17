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
 * A text with the formats it's printed in. This is what most output consists of.
 *
 * @see Formats\Format
 * @see Style
 */
class Text implements Printable
{
    /**
     * @param Formats\Format|null ...$format Combined when there's more than one, such as a colour and a decoration.
     *                                       `null` is ignored.
     */
    public static function create(string|\Stringable $text, ...$format): self
    {
        return new self($text, ...$format);
    }

    public string $text;

    /** @var Formats\Format[] */
    public array $format;

    /**
     * @param Formats\Format|null ...$format Combined when there's more than one, such as a colour and a decoration.
     *                                       `null` is ignored.
     */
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
