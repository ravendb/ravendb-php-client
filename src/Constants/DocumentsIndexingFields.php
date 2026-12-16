<?php

namespace RavenDB\Constants;

class DocumentsIndexingFields
{
    public const DOCUMENT_ID_FIELD_NAME = "id()";
    public const SOURCE_DOCUMENT_ID_FIELD_NAME = "sourceDocId()";
    public const REDUCE_KEY_HASH_FIELD_NAME = "hash(key())";
    public const REDUCE_KEY_KEY_VALUE_FIELD_NAME = "key()";
    public const VALUE_FIELD_NAME = "value()";
    public const ALL_FIELDS = "__all_fields";
    public const SPATIAL_SHAPE_FIELD_NAME = "spatial(shape)";
    public const COUNT_FIELD_NAME = "Count";
    public const DOCUMENT_ID_METHOD_NAME = "id";
    public const REDUCE_KEY_VALUE_FIELD_NAME = "key()";
    public const ALL_STORED_FIELDS = "__all_stored_fields";
    public const RANGE_FIELD_SUFFIX_LONG = "_L_Range";
    public const RANGE_FIELD_SUFFIX_DOUBLE = "_D_Range";
    public const NULL_VALUE = "NULL_VALUE";
    public const EMPTY_STRING = "EMPTY_STRING";
}
