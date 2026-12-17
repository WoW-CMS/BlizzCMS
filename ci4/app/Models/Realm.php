<?php

namespace App\Models;

use CodeIgniter\Model;

class Realm extends Model
{
    protected $table = 'realms';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $allowedFields = [
        'realm_name', 'realm_capacity', 'char_hostname', 'char_username',
        'char_password', 'char_database', 'char_port', 'console_hostname',
        'console_username', 'console_password', 'console_port', 'realm_hostname',
        'realm_port',
    ];
    protected $useTimestamps = false;

    public function isOnline(object $realm, float $timeout = 1.0): bool
    {
        $host = (string) ($realm->realm_hostname ?? '');
        $port = (int) ($realm->realm_port ?? 0);
        if ($host === '' || $port < 1 || $port > 65535) return false;

        $socket = @fsockopen($host, $port, $errno, $error, $timeout);
        if (! is_resource($socket)) return false;
        fclose($socket);
        return true;
    }
}
