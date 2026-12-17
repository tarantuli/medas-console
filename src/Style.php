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
 * A reusable combination of formats with an optional layout: a width, alignment, truncation and padding. Use it in a
 * `Text` like any other format, or in a `ColumnDef` for the cells of a table.
 *
 * A table only uses the colour and decoration of a style, because the column has its own layout.
 *
 * @assumes The background is a `BgColor` or `HexBgColor`. Any other colour is accepted, but colours the text instead.
 * @example
 * ```php
 * Text::create('Done', Style::create(SafeColor::LightGreen, bold: true, width: 20));
 * ```
 * @see ColumnDef
 * @see NamedStyle
 */
readonly class Style implements Formats\Format
{
    /**
     * @param int|null $width            In terminal columns, without the padding. `null` keeps the width of the text.
     * @param Align    $align            Where the text goes when it's narrower than `$width`
     * @param bool     $truncate         Whether a text that's wider than `$width` is cut off
     * @param string   $truncationSuffix Put at the end of a text that's cut off. It counts towards the width.
     */
    public static function create(
        Formats\Format|null $foreground = null,
        Formats\Format|null $background = null,
        bool                $bold = false,
        bool                $dim = false,
        bool                $underlined = false,
        int|null            $width = null,
        Align               $align = Align::Left,
        bool                $truncate = false,
        string              $truncationSuffix = '…',
        int                 $paddingLeft = 0,
        int                 $paddingRight = 0,
    ): self
    {
        return new self(
            $foreground,
            $background,
            $bold,
            $dim,
            $underlined,
            $width,
            $align,
            $truncate,
            $truncationSuffix,
            $paddingLeft,
            $paddingRight,
        );
    }

    public function __construct(
        public Formats\Format|null $foreground = null,
        public Formats\Format|null $background = null,
        public bool                $bold = false,
        public bool                $dim = false,
        public bool                $underlined = false,
        public int|null            $width = null,
        public Align               $align = Align::Left,
        public bool                $truncate = false,
        public string              $truncationSuffix = '…',
        public int                 $paddingLeft = 0,
        public int                 $paddingRight = 0,
    )
    {
    }

    /**
     * Returns the separate formats this style stands for: its colours and decorations. This is for the printer, which
     * prints those as if they had been given one by one.
     *
     * @return Formats\Format[]
     */
    public function colorFormats(): array
    {
        $formats = [];

        if ($this->foreground) {
            $formats[] = $this->foreground;
        }

        if ($this->background) {
            $formats[] = $this->background;
        }

        if ($this->bold) {
            $formats[] = Formats\Decoration::Bold;
        }

        if ($this->dim) {
            $formats[] = Formats\Decoration::Dim;
        }

        if ($this->underlined) {
            $formats[] = Formats\Decoration::Underlined;
        }

        return $formats;
    }

    /**
     * Whether this style does anything to the text itself. Alignment and truncation only do with a width.
     */
    public function hasLayout(): bool
    {
        return $this->width !== null || $this->paddingLeft > 0 || $this->paddingRight > 0;
    }

    /**
     * Returns the text with the width, alignment, truncation and padding of this style.
     *
     * @assumes The text has no colour codes in it yet, since those would count towards its width.
     */
    public function applyLayout(string $text): string
    {
        if ($this->width !== null) {
            if ($this->truncate && mb_strwidth($text) > $this->width) {
                $text = mb_strimwidth($text, 0, $this->width, $this->truncationSuffix);
            }

            $padLength = $this->width - mb_strwidth($text);

            if ($padLength > 0) {
                $text = match ($this->align) {
                    Align::Left => $text . str_repeat(' ', $padLength),
                    Align::Right => str_repeat(' ', $padLength) . $text,

                    Align::Center
                        => str_repeat(' ', intdiv($padLength, 2))
                            . $text
                            . str_repeat(' ', $padLength - intdiv($padLength, 2)),
                };
            }
        }

        return str_repeat(' ', $this->paddingLeft) . $text . str_repeat(' ', $this->paddingRight);
    }
}
