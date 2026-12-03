<?php // lint >= 8.0

declare(strict_types = 1);

namespace Bug15931;

use function PHPStan\Testing\assertType;

/** @property-read mixed $file */
class Order
{
	/** @var mixed */
	public static $staticFile;

	public function __get(string $name): mixed
	{
		return null;
	}

	/** @return mixed */
	public function methodFile()
	{
		return null;
	}
}

class Unknown
{
}

function check(Order $order): void
{
	assertType('string|null', $order->file);

	if (is_string($order->file)) {
		assertType('string', $order->file);
	}

	if ($order->file !== null) {
		assertType('string', $order->file);
	}

	if ($order->file) {
		assertType('non-falsy-string', $order->file);
	}

	if (!$order->file) {
		assertType('\'\'|\'0\'|null', $order->file);
	}
}

function checkUnknown(Unknown $u): void
{
	assertType('string|null', $u->file);

	if ($u->file !== null) {
		assertType('string', $u->file);
	}
}

function checkNullsafe(?Order $order): void
{
	if ($order?->file !== null) {
		assertType('string', $order?->file);
	}
}

function checkStatic(): void
{
	assertType('string|null', Order::$staticFile);

	if (Order::$staticFile !== null) {
		assertType('string', Order::$staticFile);
	}
}

/** @param array<string, mixed> $a */
function checkDim(array $a): void
{
	assertType('string|null', $a['dimFile']);

	if ($a['dimFile'] !== null) {
		assertType('string', $a['dimFile']);
	}
}

function checkMethod(Order $order): void
{
	assertType('string|null', $order->methodFile());

	if ($order->methodFile() !== null) {
		assertType('string', $order->methodFile());
	}
}
