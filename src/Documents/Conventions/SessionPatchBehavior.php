<?php

namespace RavenDB\Documents\Conventions;

enum SessionPatchBehavior
{
    case JsonPatch;
    case JavaScript;
}
