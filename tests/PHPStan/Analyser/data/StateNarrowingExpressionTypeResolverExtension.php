<?php

namespace ExpressionTypeResolverExtension;

use PhpParser\Node\Expr;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\VarLikeIdentifier;
use PHPStan\Analyser\Scope;
use PHPStan\Type\ExpressionTypeResolverExtension;
use PHPStan\Type\NullType;
use PHPStan\Type\StringType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;

/** Types `$x->file`, `X::$staticFile`, `$x['dimFile']` and `$x->methodFile()` as string|null, unless the scope already narrowed them. */
final class StateNarrowingExpressionTypeResolverExtension implements ExpressionTypeResolverExtension
{

	public function getType(Expr $expr, Scope $scope): ?Type
	{
		if (!$this->isSupported($expr) || $scope->hasExpressionType($expr)->yes()) {
			return null;
		}

		return TypeCombinator::union(new StringType(), new NullType());
	}

	private function isSupported(Expr $expr): bool
	{
		if (
			($expr instanceof Expr\PropertyFetch || $expr instanceof Expr\NullsafePropertyFetch)
			&& $expr->name instanceof Identifier
		) {
			return $expr->name->name === 'file';
		}

		if ($expr instanceof Expr\StaticPropertyFetch && $expr->name instanceof VarLikeIdentifier) {
			return $expr->name->name === 'staticFile';
		}

		if ($expr instanceof Expr\ArrayDimFetch && $expr->dim instanceof String_) {
			return $expr->dim->value === 'dimFile';
		}

		if ($expr instanceof Expr\MethodCall && $expr->name instanceof Identifier) {
			return $expr->name->name === 'methodFile';
		}

		return false;
	}

}
