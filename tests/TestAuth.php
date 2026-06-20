<?php
use PHPUnitFrameworkTestCase;
use AppAuth;

class TestAuth extends TestCase
{
    public function testLogin()
    {
        // اتصال بقاعدة بيانات اختبارية
        $auth = new Auth();
        $result = $auth->login('username', 'password');
        $this->assertTrue($result);
    }

    public function testRegister()
    {
        $auth = new Auth();
        $result = $auth->register('username', 'email', 'password');
        $this->assertTrue($result);
    }

    public function testGetUser()
    {
        $auth = new Auth();
        $result = $auth->getUser('username');
        $this->assertIsArray($result);
    }
}