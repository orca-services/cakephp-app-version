<?php
declare(strict_types=1);

namespace AppVersion\Heartbeat\Sensor;

use Cake\Core\Configure;
use OrcaServices\Heartbeat\Heartbeat\Sensor;
use function Cake\I18n\__d;

/**
 * App Version Sensor
 */
class AppVersion extends Sensor
{
    /**
     * @inheritDoc
     */
    protected function getStatus(): bool
    {
        return (bool)Configure::read('App.version');
    }

    /**
     * @inheritDoc
     */
    protected function getStatusMessage(bool $status): string
    {
        return $status ? (string)Configure::read('App.version') : __d('Heartbeat', 'NOT AVAILABLE');
    }
}
