<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class App extends BaseConfig
{
    public string $baseURL = 'http://localhost:8080/';
    public array $allowedHostnames = [];
    public string $indexPage = '';
    public string $uriProtocol = 'REQUEST_URI';
    public string $defaultLocale = 'es';
    public bool $negotiateLocale = true;
    public array $supportedLocales = ['es', 'en'];
    public string $appTimezone = 'UTC';
    public string $charset = 'UTF-8';
    public bool $forceGlobalSecureRequests = false;
    public array $proxyIPs = [];
    public bool $CSPEnabled = false;

    public function __construct()
    {
        parent::__construct();
        $this->baseURL = rtrim((string) env('app.baseURL', $this->baseURL), '/') . '/';
        $this->indexPage = (string) env('app.indexPage', '');
        $this->appTimezone = (string) env('app.appTimezone', 'UTC');
    }
}
