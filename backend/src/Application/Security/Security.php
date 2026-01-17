<?php


namespace App\Application\Security;

use Attribute;

#[Attribute]
class Security
{
    const NONE = 'none';
    const LIMITED_READ = 'limited_read';
    const READ = 'read';
    const CREATE = 'create';
    const WRITE = 'write';
    const FULL = 'full';

    const MODULE_PROJECT = 'project';
    const MODULE_TASK = 'task';
    const MODULE_USER = 'user';
    const MODULE_DOCUMENTATION = 'documentation';


    public static array $order = [
        self::NONE => 0,
        self::READ => 100,
        self::CREATE => 200,
        self::WRITE => 300,
        self::FULL => 400,
//        self::ADMIN_ROOT => 500,
    ];

    public string $module;

    public string $permission;

    /**
     * Security constructor.
     * @param string $module
     * @param string $permission
     */
    public function __construct(string $module, string $permission)
    {
        $this->module = $module;
        $this->permission = $permission;
    }

}
