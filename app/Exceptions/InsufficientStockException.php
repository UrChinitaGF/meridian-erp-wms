<?php

namespace App\Exceptions;

use RuntimeException;

// [CRITICAL] Thrown server-side when qty > live ERP stock (invariant §6.2).
// Must abort the whole operation — callers wrap everything in a transaction.
class InsufficientStockException extends RuntimeException
{
}
