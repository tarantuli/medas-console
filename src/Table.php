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

class Table implements Printable
{
    /**
     * @param  (string|Printable|ColumnDef)[]  $headers  A plain string behaves as before
     *         (auto-sized, uncolored); a {@see ColumnDef} declares width/alignment/truncation/
     *         color for that column once, instead of per row.
     * @param  Printable[][]                    $data
     */
    public static function create(array $headers, array $data = []): self
    {
        return new self($headers, $data);
    }

    /**
     * @param  (string|Printable|ColumnDef)[]  $headers
     * @param  Printable[][]                    $data
     */
    public function __construct(
        public array $headers,
        public array $data = [],
    )
    {
    }
}
