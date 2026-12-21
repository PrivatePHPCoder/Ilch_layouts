<?php
namespace Layouts\Vicecity\Config;

class Config extends \Ilch\Config\Install
{
    public $config = [
        'name' => 'Vice City Portal',
        'version' => '1.0.0',
        'author' => 'RTX2070',
        'link' => 'https://deine-seite.de',
        'desc' => 'GTA-6-inspiriertes Community-Layout für Ilch 2.0',

        'settings' => [
            'footerText' => [
                'type' => 'text',
                'default' => 'POWERED BY ILCH CMS // VICE CITY EDITION',
                'description' => 'footerTextDesc',
            ],
        ],
        'ilchCore' => '2.2.23',
    ];

    public function getLayoutAdvSettings()
    {
        return $this->config['settings'];
    }
}