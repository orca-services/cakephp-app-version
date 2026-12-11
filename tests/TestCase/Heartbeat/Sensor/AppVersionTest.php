<?php
declare(strict_types=1);

namespace AppVersion\Test\TestCase\Heartbeat\Sensor;

use AppVersion\Heartbeat\Sensor\AppVersion;
use Cake\Chronos\Chronos;
use Cake\Core\Configure;
use Cake\TestSuite\TestCase;
use OrcaServices\Heartbeat\Heartbeat\Sensor;
use OrcaServices\Heartbeat\Heartbeat\Sensor\Config;
use OrcaServices\Heartbeat\Heartbeat\Sensor\Severity;

/**
 * Sensor Test
 *
 * @coversDefaultClass \AppVersion\Heartbeat\Sensor\AppVersion
 */
class AppVersionTest extends TestCase
{
    /**
     * Tests the constructor
     *
     * @return void
     * @covers ::getStatus
     */
    public function testGetStatus(): void
    {
        $version = 'v.2025-11';
        Chronos::setTestNow('2025-11-03 11:30:00');
        Configure::write('App.version', $version);

        $sensorName = 'App version';
        $sensorConfig = [
            'enabled' => true,
            'severity' => Severity::NONCRITICAL,
            'class' => AppVersion::class,
        ];
        $sensorConfig = new Config($sensorName, $sensorConfig);
        $sensorClassName = $sensorConfig->getClass();

        /** @var Sensor $sensor */
        $sensor = new $sensorClassName($sensorConfig);
        $status = $sensor->getSensorStatus();
        static::assertEquals('App version', $status->name);
        static::assertTrue($status->status);
        static::assertEquals($version, $status->message);
        static::assertEquals(0, $status->duration);
        static::assertEquals('2025-11-03 11:30:00', $status->lastExecuted);
        static::assertEquals(Severity::NONCRITICAL, $status->severity);
    }
}
