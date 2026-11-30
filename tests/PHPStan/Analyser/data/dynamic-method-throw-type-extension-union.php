<?php // lint >= 8.0

namespace DynamicMethodThrowTypeExtensionUnion;

use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\StaticCall;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\MethodReflection;
use PHPStan\TrinaryLogic;
use PHPStan\Type\DynamicMethodThrowTypeExtension;
use PHPStan\Type\DynamicStaticMethodThrowTypeExtension;
use PHPStan\Type\Type;
use function PHPStan\Testing\assertVariableCertainty;

class MethodThrowTypeExtension implements DynamicMethodThrowTypeExtension
{

	public function isMethodSupported(MethodReflection $methodReflection): bool
	{
		return $methodReflection->getDeclaringClass()->getName() === NeverThrows::class;
	}

	public function getThrowTypeFromMethodCall(MethodReflection $methodReflection, MethodCall $methodCall, Scope $scope): ?Type
	{
		return null;
	}

}

class StaticMethodThrowTypeExtension implements DynamicStaticMethodThrowTypeExtension
{

	public function isStaticMethodSupported(MethodReflection $methodReflection): bool
	{
		return $methodReflection->getDeclaringClass()->getName() === NeverThrows::class;
	}

	public function getThrowTypeFromStaticMethodCall(MethodReflection $methodReflection, StaticCall $methodCall, Scope $scope): ?Type
	{
		return null;
	}

}

/** @implements \ArrayAccess<string, int> */
class NeverThrows implements \ArrayAccess
{

	/** @throws \Exception */
	public function doFoo(): int
	{
		return 1;
	}

	/** @throws \Exception */
	public static function doStaticFoo(): int
	{
		return 1;
	}

	/** @throws \Exception */
	public function __toString(): string
	{
		return '';
	}

	/** @throws \Exception */
	public function offsetExists($offset): bool
	{
		return true;
	}

	/** @throws \Exception */
	public function offsetGet($offset): int
	{
		return 1;
	}

	/** @throws \Exception */
	public function offsetSet($offset, $value): void
	{
	}

	/** @throws \Exception */
	public function offsetUnset($offset): void
	{
	}

}

/** @implements \ArrayAccess<string, int> */
class MayThrow implements \ArrayAccess
{

	/** @throws \Exception */
	public function doFoo(): int
	{
		return 1;
	}

	/** @throws \Exception */
	public static function doStaticFoo(): int
	{
		return 1;
	}

	/** @throws \Exception */
	public function __toString(): string
	{
		return '';
	}

	/** @throws \Exception */
	public function offsetExists($offset): bool
	{
		return true;
	}

	/** @throws \Exception */
	public function offsetGet($offset): int
	{
		return 1;
	}

	/** @throws \Exception */
	public function offsetSet($offset, $value): void
	{
	}

	/** @throws \Exception */
	public function offsetUnset($offset): void
	{
	}

}

class Test
{

	public function methodCall(NeverThrows $a, NeverThrows|MayThrow $b, MayThrow|NeverThrows $c): void
	{
		try {
			$result = $a->doFoo();
		} finally {
			assertVariableCertainty(TrinaryLogic::createYes(), $result);
		}

		try {
			$result2 = $b->doFoo();
		} finally {
			assertVariableCertainty(TrinaryLogic::createMaybe(), $result2);
		}

		try {
			$result3 = $c->doFoo();
		} finally {
			assertVariableCertainty(TrinaryLogic::createMaybe(), $result3);
		}
	}

	public function staticCall(NeverThrows $a, NeverThrows|MayThrow $b, MayThrow|NeverThrows $c): void
	{
		try {
			$result = $a::doStaticFoo();
		} finally {
			assertVariableCertainty(TrinaryLogic::createYes(), $result);
		}

		try {
			$result2 = $b::doStaticFoo();
		} finally {
			assertVariableCertainty(TrinaryLogic::createMaybe(), $result2);
		}

		try {
			$result3 = $c::doStaticFoo();
		} finally {
			assertVariableCertainty(TrinaryLogic::createMaybe(), $result3);
		}
	}

	public function toStringCall(NeverThrows $a, NeverThrows|MayThrow $b, MayThrow|NeverThrows $c): void
	{
		try {
			$result = (string) $a;
		} finally {
			assertVariableCertainty(TrinaryLogic::createYes(), $result);
		}

		try {
			$result2 = (string) $b;
		} finally {
			assertVariableCertainty(TrinaryLogic::createMaybe(), $result2);
		}

		try {
			$result3 = (string) $c;
		} finally {
			assertVariableCertainty(TrinaryLogic::createMaybe(), $result3);
		}
	}

	public function offsetGetCall(NeverThrows $a, NeverThrows|MayThrow $b, MayThrow|NeverThrows $c): void
	{
		try {
			$result = $a['foo'];
		} finally {
			assertVariableCertainty(TrinaryLogic::createYes(), $result);
		}

		try {
			$result2 = $b['foo'];
		} finally {
			assertVariableCertainty(TrinaryLogic::createMaybe(), $result2);
		}

		try {
			$result3 = $c['foo'];
		} finally {
			assertVariableCertainty(TrinaryLogic::createMaybe(), $result3);
		}
	}

	public function offsetSetCall(NeverThrows $a, NeverThrows|MayThrow $b, MayThrow|NeverThrows $c): void
	{
		try {
			$a['foo'] = 1;
			$result = 1;
		} finally {
			assertVariableCertainty(TrinaryLogic::createYes(), $result);
		}

		try {
			$b['foo'] = 1;
			$result2 = 1;
		} finally {
			assertVariableCertainty(TrinaryLogic::createMaybe(), $result2);
		}

		try {
			$c['foo'] = 1;
			$result3 = 1;
		} finally {
			assertVariableCertainty(TrinaryLogic::createMaybe(), $result3);
		}
	}

}
