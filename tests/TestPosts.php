<?php
use PHPUnitFrameworkTestCase;
use AppPosts;

class TestPosts extends TestCase
{
    public function testAddPost()
    {
        $posts = new Posts();
        $result = $posts->addPost('title', 'content');
        $this->assertTrue($result);
    }

    public function testGetPosts()
    {
        $posts = new Posts();
        $result = $posts->getPosts();
        $this->assertIsArray($result);
    }

    public function testGetPost()
    {
        $posts = new Posts();
        $result = $posts->getPost(1);
        $this->assertIsArray($result);
    }

    public function testUpdatePost()
    {
        $posts = new Posts();
        $result = $posts->updatePost(1, 'title', 'content');
        $this->assertTrue($result);
    }

    public function testDeletePost()
    {
        $posts = new Posts();
        $result = $posts->deletePost(1);
        $this->assertTrue($result);
    }
}