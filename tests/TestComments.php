<?php
use PHPUnitFrameworkTestCase;
use AppComments;

class TestComments extends TestCase
{
    public function testAddComment()
    {
        $comments = new Comments();
        $result = $comments->addComment('content');
        $this->assertTrue($result);
    }

    public function testGetComments()
    {
        $comments = new Comments();
        $result = $comments->getComments();
        $this->assertIsArray($result);
    }

    public function testGetComment()
    {
        $comments = new Comments();
        $result = $comments->getComment(1);
        $this->assertIsArray($result);
    }

    public function testUpdateComment()
    {
        $comments = new Comments();
        $result = $comments->updateComment(1, 'content');
        $this->assertTrue($result);
    }

    public function testDeleteComment()
    {
        $comments = new Comments();
        $result = $comments->deleteComment(1);
        $this->assertTrue($result);
    }
}