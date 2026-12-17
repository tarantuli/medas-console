<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Console\Commands;

/**
 * Thrown by a command that cannot do what was asked, such as changing a user that does not exist. The message is for
 * the person who ran the command: it is printed without a stack trace, and the process ends with exit code 1.
 *
 * @notFor Errors in the code or its surroundings. Let those exceptions through, so they are logged with their trace.
 */
class CommandFailed extends \RuntimeException
{
}
