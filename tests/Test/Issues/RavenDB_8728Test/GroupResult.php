<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8728Test;

class GroupResult
{
    private int $count = 0;
    private int $linesLength = 0;
    private int $postsCount = 0;
    private int $commentsCount = 0;
    private int $commentsLength = 0;

    public function getCount(): int
    {
        return $this->count;
    }

    public function setCount(int $count): void
    {
        $this->count = $count;
    }

    public function getLinesLength(): int
    {
        return $this->linesLength;
    }

    public function setLinesLength(int $linesLength): void
    {
        $this->linesLength = $linesLength;
    }

    public function getPostsCount(): int
    {
        return $this->postsCount;
    }

    public function setPostsCount(int $postsCount): void
    {
        $this->postsCount = $postsCount;
    }

    public function getCommentsCount(): int
    {
        return $this->commentsCount;
    }

    public function setCommentsCount(int $commentsCount): void
    {
        $this->commentsCount = $commentsCount;
    }

    public function getCommentsLength(): int
    {
        return $this->commentsLength;
    }

    public function setCommentsLength(int $commentsLength): void
    {
        $this->commentsLength = $commentsLength;
    }
}
