<?php

namespace RavenDB\Documents\Operations\Etl\Sql;

use RavenDB\Type\ValueObjectInterface;

class SqlProvider implements ValueObjectInterface
{
    private const SQL_CLIENT = 'SqlClient';
    private const NPGSQL = 'Npgsql';
    private const OLE_DB = 'OleDb';
    private const ORACLE_CLIENT = 'OracleClient';
    private const MY_SQL_CLIENT = 'MySqlClient';
    private const MY_SQL_CONNECTOR_FACTORY = 'MySqlConnectorFactory';

    private string $value;

    public function __construct(string $value)
    {
        $this->setValue($value);
    }

    public function __toString(): string
    {
        return $this->getValue();
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function setValue(string $value): void
    {
        $this->value = $value;
    }

    public function isSqlClient(): bool
    {
        return $this->value == self::SQL_CLIENT;
    }

    public static function sqlClient(): SqlProvider
    {
        return new SqlProvider(self::SQL_CLIENT);
    }

    public function isNpgsql(): bool
    {
        return $this->value == self::NPGSQL;
    }

    public static function npgsql(): SqlProvider
    {
        return new SqlProvider(self::NPGSQL);
    }

    public function isOleDb(): bool
    {
        return $this->value == self::OLE_DB;
    }

    public static function oleDb(): SqlProvider
    {
        return new SqlProvider(self::OLE_DB);
    }

    public function isOracleClient(): bool
    {
        return $this->value == self::ORACLE_CLIENT;
    }

    public static function oracleClient(): SqlProvider
    {
        return new SqlProvider(self::ORACLE_CLIENT);
    }

    public function isMySqlClient(): bool
    {
        return $this->value == self::MY_SQL_CLIENT;
    }

    public static function mySqlClient(): SqlProvider
    {
        return new SqlProvider(self::MY_SQL_CLIENT);
    }

    public function isMySqlConnectorFactory(): bool
    {
        return $this->value == self::MY_SQL_CONNECTOR_FACTORY;
    }

    public static function mySqlConnectorFactory(): SqlProvider
    {
        return new SqlProvider(self::MY_SQL_CONNECTOR_FACTORY);
    }
}
