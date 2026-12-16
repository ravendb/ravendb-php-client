<?php

namespace RavenDB\Documents\Operations\Attachments;

use RavenDB\Type\TypedArray;

class AttachmentIteratorResultArray extends TypedArray
{
    public function __construct()
    {
        parent::__construct(AttachmentIteratorResult::class);
    }
}
