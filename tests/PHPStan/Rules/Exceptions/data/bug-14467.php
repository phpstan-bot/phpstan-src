<?php // lint >= 8.3

declare(strict_types = 1);

namespace Bug14467;

class FooException extends \Exception {}

class Foo {
	/** @throws FooException */
	public function modify(string $string): void {}

	/** @throws FooException */
	public static function createFromDateString(string $string): void {}
}

function test(\DateTime|Foo $object, string $string): void {
	try {
		$object->modify($string);
	} catch (\DateMalformedStringException) {

	} catch (FooException) {

	}
}

function test2(Foo|\DateTime $object, string $string): void {
	try {
		$object->modify($string);
	} catch (\DateMalformedStringException) {

	} catch (FooException) {

	}
}

function testStatic(\DateInterval|Foo $object, string $string): void {
	try {
		$object::createFromDateString($string);
	} catch (\DateMalformedIntervalStringException) {

	} catch (FooException) {

	}
}

function testStatic2(Foo|\DateInterval $object, string $string): void {
	try {
		$object::createFromDateString($string);
	} catch (\DateMalformedIntervalStringException) {

	} catch (FooException) {

	}
}

function testNoThrow(\DateTime|Foo $object): void {
	try {
		$object->modify('+1 day');
	} catch (\DateMalformedStringException) {

	} catch (FooException) {

	}
}

function testNoThrow2(Foo|\DateTime $object): void {
	try {
		$object->modify('+1 day');
	} catch (\DateMalformedStringException) {

	} catch (FooException) {

	}
}

function testBothHandled(\DateTime|\DateTimeImmutable $object): void {
	try {
		$object->modify('+1 day');
	} catch (\DateMalformedStringException) {

	}
}

function testBothHandled2(\DateTimeImmutable|\DateTime $object, string $string): void {
	try {
		$object->modify($string);
	} catch (\DateMalformedStringException) {

	}
}
