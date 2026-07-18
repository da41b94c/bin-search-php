# Binary Search for PHP

Небольшая типизированная реализация бинарного поиска для PHP 8.1+.

- поиск за `O(log n)`;
- результат `?int`: индекс найденного элемента или `null`;
- поиск первого и последнего совпадения среди дубликатов;
- пользовательский компаратор для объектов, массивов и обратной сортировки;
- совместимость со старой функцией `binSearch()`;
- PHPUnit-тесты и GitHub Actions для PHP 8.1–8.4.

## Установка

Пока пакет не опубликован в Packagist, его можно подключить как VCS-репозиторий:

```json
{
  "repositories": [
    {
      "type": "vcs",
      "url": "https://github.com/da41b94c/bin-search-php"
    }
  ]
}
```

```bash
composer require da41b94c/bin-search-php:dev-main
```

Для разработки:

```bash
git clone https://github.com/da41b94c/bin-search-php.git
cd bin-search-php
composer install
composer test
```

## Обычный поиск

```php
<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use NoviKey\BinarySearch\BinarySearch;

$values = [4, 8, 15, 16, 23, 42];

$index = BinarySearch::find($values, 23);

var_dump($index); // int(4)
var_dump(BinarySearch::find($values, 50)); // null
var_dump(BinarySearch::contains($values, 15)); // true
```

## Дубликаты

Обычный `find()` возвращает любое найденное совпадение. Для точной границы используйте:

```php
$values = [1, 2, 2, 2, 3];

BinarySearch::findFirst($values, 2); // 1
BinarySearch::findLast($values, 2);  // 3
```

## Пользовательский компаратор

Компаратор получает текущий элемент массива и искомое значение. Он должен вернуть число меньше нуля, ноль или число больше нуля.

```php
$users = [
  ['id' => 2, 'name' => 'Alice'],
  ['id' => 7, 'name' => 'Bob'],
  ['id' => 11, 'name' => 'Carol'],
];

$index = BinarySearch::find(
  $users,
  7,
  static fn(array $user, int $id): int => $user['id'] <=> $id,
);

var_dump($index); // int(1)
```

Для массива по убыванию порядок задаётся компаратором:

```php
$values = [42, 23, 16, 15, 8, 4];

$index = BinarySearch::find(
  $values,
  8,
  static fn(int $left, int $right): int => $right <=> $left,
);
```

## Контракт

1. Массив должен быть списком с индексами `0..n-1`.
2. Массив должен быть заранее отсортирован в соответствии с компаратором.
3. Сортировка намеренно не проверяется: полная проверка потребовала бы `O(n)` и уничтожила бы преимущество бинарного поиска.
4. Встроенное сравнение поддерживает числа, строки, логические значения и `null` совместимых типов. Для структурированных или смешанных данных передавайте компаратор.

## Старый API

Файл `bin_search.php` сохраняет прежнее поведение:

```php
require __DIR__ . '/bin_search.php';

binSearch([4, 8, 15, 16, 23, 42], 23); // 4
binSearch([4, 8, 15, 16, 23, 42], 50); // 'не найдено'
```

Для нового кода рекомендуется `BinarySearch::find()`, возвращающий `null`, а не строковый маркер.

## Лицензия

MIT.
