<?php

class Person
{
    private array $data = [];
    private string $label;

    public function __construct(string $name, string $login)
    {
        $this->data = ['name' => $name, 'login' => $login];
        $this->updateLabel();
    }

    public function __get(string $key): string
    {
        if (!isset($this->data[$key])) {
            throw new InvalidArgumentException('Неизвестное свойство');
        }

        return $this->data[$key];
    }

    public function __set(string $key, string $value): void
    {
        if (!isset($this->data[$key])) {
            throw new InvalidArgumentException('Неизвестное свойство');
        }

        $this->data[$key] = $value;
        $this->updateLabel();
    }

    private function updateLabel(): void
    {
        $this->label = "{$this->name} ({$this->login})";
    }

    public function __sleep(): array
    {
        return ['data'];
    }

    public function __wakeup(): void
    {
        $this->updateLabel();
    }

    public function __toString(): string
    {
        return $this->label;
    }
}
