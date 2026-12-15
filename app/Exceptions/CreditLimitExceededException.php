<?php

namespace App\Exceptions;

use RuntimeException;

// [CRITICAL] Thrown server-side when outstanding + total > credit_limit
// (invariant §6.2). Must abort the whole operation — callers wrap everything
// in a transaction.
class CreditLimitExceededException extends RuntimeException
{
}
