<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConsoleTest;

use Medas\Console\{Align, Style};
use PHPUnit\Framework\TestCase;

class StyleTest extends TestCase
{
    public function testTruncatesToTheWidth(): void
    {
        $style = Style::create(width: 7, truncate: true);

        self::assertSame('hello …', $style->applyLayout('hello world'));
        self::assertSame('hello  ', $style->applyLayout('hello'));
    }

    public function testWideCharactersStayWithinTheWidth(): void
    {
        $style = Style::create(width: 6, align: Align::Right, truncate: true);

        // These characters take two columns each, so two of them and the suffix leave one column empty
        self::assertSame(' 日本…', $style->applyLayout('日本語テキスト'));
    }
}
