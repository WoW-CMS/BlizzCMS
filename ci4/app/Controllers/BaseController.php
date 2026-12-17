<?php

namespace App\Controllers;

use App\Models\RememberTokenService;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Base controller for the BlizzCMS CodeIgniter 4 application.
 * CI3 loaders, session behavior and template behavior will be ported
 * explicitly so authentication and permissions are not silently weakened.
 */
abstract class BaseController extends Controller
{
    protected $helpers = ['url', 'form', 'html'];

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        (new RememberTokenService())->restore();
    }
}
