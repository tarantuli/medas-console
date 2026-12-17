<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Console\Exceptions;

use Medas\Core\Exceptions\BaseException;

/**
 * Thrown when a command asks its input for an argument that it doesn't declare, which is most likely a typo.
 */
class UndeclaredArgumentRequested extends BaseException
{
    /** @param string[] $declaredArguments */
    public function __construct(string $name, array $declaredArguments)
    {
        parent::__construct($name, implode(', ', $declaredArguments));
    }

    public function pattern(): string
    {
        return 'Argument "%s" was requested but is not declared by the command (declared: %s)';
    }
}
