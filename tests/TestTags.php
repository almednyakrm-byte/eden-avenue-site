<?php
use PHPUnitFrameworkTestCase;
use AppTags;

class TestTags extends TestCase
{
    public function testAddTag()
    {
        $tags = new Tags();
        $result = $tags->addTag('name');
        $this->assertTrue($result);
    }

    public function testGetTags()
    {
        $tags = new Tags();
        $result = $tags->getTags();
        $this->assertIsArray($result);
    }

    public function testGetTag()
    {
        $tags = new Tags();
        $result = $tags->getTag(1);
        $this->assertIsArray($result);
    }

    public function testUpdateTag()
    {
        $tags = new Tags();
        $result = $tags->updateTag(1, 'name');
        $this->assertTrue($result);
    }

    public function testDeleteTag()
    {
        $tags = new Tags();
        $result = $tags->deleteTag(1);
        $this->assertTrue($result);
    }
}