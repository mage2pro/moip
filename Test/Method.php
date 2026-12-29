<?php
# 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk
namespace Dfe\Moip\Test;
use Closure as Cl;
use Df\Core\TestCase as _P;
use Dfe\Moip\Method as M;
use Magento\Framework\App\Area;
use Magento\Framework\App\Config\ScopeConfigInterface as IConfig;
use Magento\Framework\App\ObjectManager as OM;
use Magento\Framework\App\Request\Http as RequestHttp;
use Magento\Framework\App\RequestInterface as IRequest;
use Magento\Framework\App\State;
use Magento\Framework\ObjectManager\ConfigInterface as IOMConfig;
use Magento\Framework\ObjectManagerInterface as IOM;
use Magento\Payment\Model\InfoInterface as II;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Stub;
use ReflectionClass as RC;
/**
 * 2026-12-29
 * "Avoid querying payment info in Dfe\Moip\Method::titleF() when unbound":
 * https://github.com/mage2pro/moip/issues/30
 */
final class Method extends _P {
	/**
	 * 2026-12-29
	 * "Avoid querying payment info in Dfe\Moip\Method::titleF() when unbound":
	 * https://github.com/mage2pro/moip/issues/30
	 * @test
	 */
	#[Test]
	function t00():void {self::assertTrue(class_exists(M::class));}

	/**
	 * 2026-12-29
	 * "Avoid querying payment info in Dfe\Moip\Method::titleF() when unbound":
	 * https://github.com/mage2pro/moip/issues/30
	 * @test
	 */
	#[Test]
	function t01():void {
		$m = $this->newMethod();
		self::assertSame('Moip Default', $m->getTitle());
	}

	/**
	 * 2026-12-29
	 * "Avoid querying payment info in Dfe\Moip\Method::titleF() when unbound":
	 * https://github.com/mage2pro/moip/issues/30
	 * @test
	 */
	#[Test]
	function t02():void {
		$m = $this->newMethod();
		self::assertSame('Moip Default', $m->getTitle());
		$ii = self::createStub(II::class); /** @var II&Stub $ii */
		$ii->method('getAdditionalInformation')->willReturn(['option' => 'boleto']);
		$m->setInfoInstance($ii);
		self::assertSame('Boleto bancário', $m->getTitle());
	}

	/**
	 * 2026-12-29
	 * "Avoid querying payment info in Dfe\Moip\Method::titleF() when unbound":
	 * https://github.com/mage2pro/moip/issues/30
	 * @test
	 */
	#[Test]
	function t03():void {
		$m = $this->newMethod();
		$ii = self::createStub(II::class); /** @var II&Stub $ii */
		$ii->method('getAdditionalInformation')->willReturn([]);
		$m->setInfoInstance($ii);
		self::assertSame('Moip Default', $m->getTitle());
	}

	/**
	 * 2026-12-29
	 * "Avoid querying payment info in Dfe\Moip\Method::titleF() when unbound":
	 * https://github.com/mage2pro/moip/issues/30
	 * @override
	 * @see _P::setUp()
	 * @used-by \PHPUnit\Framework\TestCase::runBare()
	 */
	protected function setUp():void {
		$this->_prevOm = self::readOm();
		$cfg = self::createStub(IConfig::class); /** @var IConfig&Stub $cfg */
		$cfg->method('getValue')->willReturnCallback(function(string $k) {return
			'df_payment/moip/boleto/title' === $k ? 'Boleto bancário' : (
				'df_payment/moip/title' === $k ? 'Moip Default' : null
			)
		;});
		$st = self::createStub(State::class); /** @var State&Stub $st */
		$st->method('getAreaCode')->willReturn(Area::AREA_FRONTEND);
		$req = self::createStub(RequestHttp::class); /** @var RequestHttp&Stub $req */
		$req->method('isXmlHttpRequest')->willReturn(false);
		$omCfg = self::createStub(IOMConfig::class); /** @var IOMConfig&Stub $omCfg */
		$omCfg->method('getInstanceType')->willReturnArgument(0);
		$omCfg->method('getPreference')->willReturnArgument(0);
		$om = self::createStub(IOM::class); /** @var IOM&Stub $om */
		$om->method('get')->willReturnMap([
			[IConfig::class, $cfg]
			,[IOMConfig::class, $omCfg]
			,[IRequest::class, $req]
			,[State::class, $st]
		]);
		OM::setInstance($om);
		df_ram()->reset();
	}

	/**
	 * 2026-12-29
	 * "Avoid querying payment info in Dfe\Moip\Method::titleF() when unbound":
	 * https://github.com/mage2pro/moip/issues/30
	 * @override
	 * @see \PHPUnit\Framework\TestCase::tearDown()
	 * @used-by \PHPUnit\Framework\TestCase::runBare()
	 */
	protected function tearDown():void {
		df_ram()->reset();
		if (null !== $this->_prevOm) {
			OM::setInstance($this->_prevOm);
		}
		else {
			self::clearOm();
		}
	}

	/**
	 * 2026-12-29
	 * "Avoid querying payment info in Dfe\Moip\Method::titleF() when unbound":
	 * https://github.com/mage2pro/moip/issues/30
	 * @used-by self::t01()
	 * @used-by self::t02()
	 * @used-by self::t03()
	 */
	private function newMethod():M {return (new RC(M::class))->newInstanceWithoutConstructor();}

	/**
	 * 2026-12-29
	 * "Avoid querying payment info in Dfe\Moip\Method::titleF() when unbound":
	 * https://github.com/mage2pro/moip/issues/30
	 * @used-by self::tearDown()
	 */
	private static function clearOm():void {Cl::bind(function():void {OM::$_instance = null;}, null, OM::class)();}

	/**
	 * 2026-12-29
	 * "Avoid querying payment info in Dfe\Moip\Method::titleF() when unbound":
	 * https://github.com/mage2pro/moip/issues/30
	 * @used-by self::setUp()
	 * @return IOM|null
	 */
	private static function readOm() {return Cl::bind(function() {return OM::$_instance;}, null, OM::class)();}

	/**
	 * 2026-12-29
	 * "Avoid querying payment info in Dfe\Moip\Method::titleF() when unbound":
	 * https://github.com/mage2pro/moip/issues/30
	 * @used-by self::setUp()
	 * @used-by self::tearDown()
	 * @var IOM|null
	 */
	private $_prevOm;

	/**
	 * 2026-12-29
	 * "Avoid querying payment info in Dfe\Moip\Method::titleF() when unbound":
	 * https://github.com/mage2pro/moip/issues/30
	 * @override
	 * @see \PHPUnit\Framework\TestCase::setUpBeforeClass()
	 * @used-by \PHPUnit\Framework\TestCase::run()
	 */
	static function setUpBeforeClass():void {
		class_exists(M::class);
		class_exists(OM::class);
		class_exists(RequestHttp::class);
		class_exists(State::class);
		interface_exists(IConfig::class);
		interface_exists(II::class);
		interface_exists(IOM::class);
		interface_exists(IOMConfig::class);
		interface_exists(IRequest::class);
	}
}