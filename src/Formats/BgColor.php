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

/**
 * The basic background colours of a terminal. The colour scheme of the terminal decides what they look like exactly.
 *
 * @see HexBgColor
 * @see SafeColor
 */
enum BgColor implements Format
{
    /** The normal background of the terminal. */
    case Default;
    case Black;
    case Red;
    case Green;
    case Yellow;
    case Blue;
    case Magenta;
    case Cyan;
    case LightGray;
    case Gray;
    case LightRed;
    case LightGreen;
    case LightYellow;
    case LightBlue;
    case LightMagenta;
    case LightCyan;
    case White;
}
