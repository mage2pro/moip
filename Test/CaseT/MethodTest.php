<?php
# 2026-12-27 Dmitrii Fediuk https://github.com/dmitrii-fediuk
namespace Dfe\Moip\Test\CaseT;
use Dfe\Moip\Method as M;
use Magento\Payment\Model\InfoInterface as II;
# 2026-12-27 "Prevent TypeError when Dfe\Moip\Method::option() returns null": https://github.com/mage2pro/moip/issues/29
final class MethodTest extends \Df\Core\TestCase {
	/** 2026-12-27 "Prevent TypeError when Dfe\Moip\Method::option() returns null": https://github.com/mage2pro/moip/issues/29 */
	function testOptionReturnsEmptyStringWhenUnset():void {
		$m = $this->methodWithInfo([]); /** @var M $m */
		$this->assertSame('', $m->option());
	}
	/** 2026-12-27 "Prevent TypeError when Dfe\Moip\Method::option() returns null": https://github.com/mage2pro/moip/issues/29 */
	function testOptionReturnsStoredValue():void {
		$m = $this->methodWithInfo(['option' => 'card']); /** @var M $m */
		$this->assertSame('card', $m->option());
	}
	/**
	 * 2026-12-27 "Prevent TypeError when Dfe\Moip\Method::option() returns null": https://github.com/mage2pro/moip/issues/29
	 * @used-by self::testOptionReturnsEmptyStringWhenUnset()
	 * @used-by self::testOptionReturnsStoredValue()
	 * @param array(string => mixed) $info
	 */
	private function methodWithInfo(array $info):M {
		$rc = new \ReflectionClass(M::class); /** @var \ReflectionClass $rc */
		$r = $rc->newInstanceWithoutConstructor(); /** @var M $r */
		$ii = $this->createStub(II::class); /** @var II $ii */
		$ii->method('getAdditionalInformation')->willReturn($info);
		$p = new \ReflectionProperty(\Df\Payment\Method::class, '_ii'); /** @var \ReflectionProperty $p */
		$p->setAccessible(true);
		$p->setValue($r, $ii);
		return $r;
	}
}