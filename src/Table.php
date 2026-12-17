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
 * A table with a header and rows.
 *
 * Cells can be any value. A `Text` is printed with its own formats, `null` as the null glyph of the printer, and
 * anything else as readable text. The keys of a row are ignored: its values belong to the columns in order.
 *
 * @assumes Every row has as many values as there are headers. This is only checked when the table is printed.
 * @example
 * ```php
 * Table::create(['Name', 'Status'], [
 *     ['report-2026-05', Text::create('OK', SafeColor::Green)],
 *     ['report-2026-04', Text::create('Missing', SafeColor::Red)],
 * ]);
 * ```
 * @see ColumnDef
 */
class Table implements Printable
{
    /**
     * @param list<string|Text|ColumnDef> $headers A `ColumnDef` sets the layout and colour of its column. Of a `Text`,
     *                                             only the text is used.
     * @param mixed[][]                   $data    The rows
     */
    public static function create(array $headers, array $data = []): self
    {
        return new self($headers, $data);
    }

    /**
     * @param list<string|Text|ColumnDef> $headers A `ColumnDef` sets the layout and colour of its column. Of a `Text`,
     *                                             only the text is used.
     * @param mixed[][]                   $data    The rows
     */
    public function __construct(
        public array $headers,
        public array $data = [],
    )
    {
    }
}
