<?php

require_once __DIR__ . '/Authentication.php';
require_once __DIR__ . '/Person.php';
require_once __DIR__ . '/PeopleList.php';

$user = new User();
$user->login('ivan', 'demo1');
$user->login('anna', 'demo2');
$user->login('ivan', 'demo2');

$person = new Person('Иван', 'ivan');
$person->name = 'Иван Орлов';
$serialized = serialize($person);
echo $serialized, PHP_EOL;

// Заменяем вместе с длиной строки, чтобы новый логин мог быть длиннее.
$changed = str_replace(serialize($person->login), serialize('ivan_orlov'), $serialized);
$restored = unserialize($changed, ['allowed_classes' => [Person::class]]);
echo 'Имя: ', $restored->name, ', логин: ', $restored->login, PHP_EOL;

$list = new PeopleList();
$list->add($restored);
$list->add(new Person('Анна Петрова', 'anna'));
$list->add(new Person('Максим Волков', 'max'));

foreach ($list as $person) {
    echo $person, PHP_EOL;
}
