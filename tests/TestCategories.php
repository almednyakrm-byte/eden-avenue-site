<?php
use PHPUnitFrameworkTestCase;
use AppCategories;

class TestCategories extends TestCase
{
    public function testAddCategory()
    {
        $categories = new Categories();
        $result = $categories->addCategory('name');
        $this->assertTrue($result);
    }

    public function testGetCategories()
    {
        $categories = new Categories();
        $result = $categories->getCategories();
        $this->assertIsArray($result);
    }

    public function testGetCategory()
    {
        $categories = new Categories();
        $result = $categories->getCategory(1);
        $this->assertIsArray($result);
    }

    public function testUpdateCategory()
    {
        $categories = new Categories();
        $result = $categories->updateCategory(1, 'name');
        $this->assertTrue($result);
    }

    public function testDeleteCategory()
    {
        $categories = new Categories();
        $result = $categories->deleteCategory(1);
        $this->assertTrue($result);
    }
}