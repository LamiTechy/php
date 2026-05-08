<?php

function db_query(string $sql, array $params = [])
{
    global $conn;
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function db_fetch(PDOStatement $stmt): array|false
{
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function db_fetch_all(PDOStatement $stmt): array
{
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function db_last_insert_id(): string
{
    global $conn;
    return $conn->lastInsertId();
}

function db_quote(string $value): string
{
    global $conn;
    return $conn->quote($value);
}
