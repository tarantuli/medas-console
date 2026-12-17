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
 * A column of a `Table` with its width, alignment, truncation and colour declared once, instead of in every row.
 *
 * It takes the place of a plain string header. A `Table` can mix both: a column with a plain header is as wide as its
 * content, has its numbers aligned to the right and is never truncated.
 *
 * The style only supplies the colour and decoration of the cells. The width, alignment, truncation and padding of a
 * `Style` are ignored here, because the first three belong to the column as a whole. It isn't used for cells that are
 * `null` or a `Text`: a `Text` keeps its own formats.
 *
 * @example
 * ```php
 * Table::create(
 *     headers: [
 *         ColumnDef::create('Artist', width: 30, style: SafeColor::LightYellow),
 *         ColumnDef::create('Title', width: 50, style: fn(mixed $value, array $row) => $this->titleStyle($row)),
 *         'Status',
 *     ],
 *     data: $rows,
 * );
 * ```
 * @see Table
 */
readonly class ColumnDef
{
    /**
     * @param int|null            $width    In terminal columns. `null` makes the column as wide as its content.
     * @param bool                $truncate Whether text that's too wide is cut off, with a `…`. Otherwise it runs past
     *                                      the column. Only matters with a fixed width.
     * @param Style|\Closure|null $style    One style for every cell, or a closure that decides per cell. It gets the
     *                                      value and the whole row, which has its values by position and not by key.
     */
    public static function create(
        string              $header,
        int|null            $width = null,
        Align               $align = Align::Left,
        bool                $truncate = true,
        Style|\Closure|null $style = null,
    ): self
    {
        return new self($header, $width, $align, $truncate, $style);
    }

    public function __construct(
        public string              $header,
        public int|null            $width = null,
        public Align               $align = Align::Left,
        public bool                $truncate = true,
        public Style|\Closure|null $style = null,
    )
    {
    }

    /**
     * Returns the style for the colour and decoration of one cell.
     *
     * @param array $row All values of the row the cell is in, by position
     */
    public function resolveStyle(mixed $value, array $row): Style|null
    {
        if ($this->style instanceof \Closure) {
            return ($this->style)($value, $row);
        }

        return $this->style;
    }
}
