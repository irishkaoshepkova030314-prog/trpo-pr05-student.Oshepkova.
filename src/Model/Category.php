<?php
// src/Model/Category.php

final class Category
{
    public function __construct(
        private int $id,
        private string $name
    ) {
        if ($id <= 0 || trim($name) === '') {
            throw new InvalidArgumentException("Некорректные данные категории.");
        }
    }

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
}