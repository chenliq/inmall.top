<?php

namespace app\logic;

interface BaseInterface
{
    public function getList(string $name = '');

    public function get(int|string $id = 0);

    public function save(array $data, string|int $id = 0, bool $isCreate = false): array|int;

    public function delete($id);

}