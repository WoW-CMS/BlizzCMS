<?php
namespace Config;
use CodeIgniter\Database\Config;
class Database extends Config
{
    public string $filesPath = APPPATH . 'Database' . DIRECTORY_SEPARATOR;
    public string $defaultGroup = 'default';
    public array $default = [
        'DSN'=>'','hostname'=>'','username'=>'','password'=>'','database'=>'',
        'DBDriver'=>'MySQLi','DBPrefix'=>'','pConnect'=>false,'DBDebug'=>true,
        'charset'=>'utf8mb4','DBCollat'=>'utf8mb4_general_ci','swapPre'=>'',
        'encrypt'=>false,'compress'=>false,'strictOn'=>false,'failover'=>[],
        'port'=>3306,'numberNative'=>false,'foundRows'=>false,
        'dateFormat'=>['date'=>'Y-m-d','datetime'=>'Y-m-d H:i:s','time'=>'H:i:s'],
    ];
    public array $auth = [
        'DSN'=>'','hostname'=>'','username'=>'','password'=>'','database'=>'',
        'DBDriver'=>'MySQLi','DBPrefix'=>'','pConnect'=>false,'DBDebug'=>true,
        'charset'=>'utf8mb4','DBCollat'=>'utf8mb4_general_ci','swapPre'=>'',
        'encrypt'=>false,'compress'=>false,'strictOn'=>false,'failover'=>[],
        'port'=>3306,'numberNative'=>false,'foundRows'=>false,
        'dateFormat'=>['date'=>'Y-m-d','datetime'=>'Y-m-d H:i:s','time'=>'H:i:s'],
    ];
    public function __construct()
    {
        parent::__construct();
        foreach (['default','auth'] as $group) {
            $this->{$group}['hostname'] = (string) env("database.{$group}.hostname", '127.0.0.1');
            $this->{$group}['username'] = (string) env("database.{$group}.username", '');
            $this->{$group}['password'] = (string) env("database.{$group}.password", '');
            $this->{$group}['database'] = (string) env("database.{$group}.database", '');
            $this->{$group}['port'] = (int) env("database.{$group}.port", 3306);
            $this->{$group}['DBDebug'] = ENVIRONMENT !== 'production';
        }
    }
}
