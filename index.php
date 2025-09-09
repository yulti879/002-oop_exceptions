<?php
declare(strict_types=1);

class IntException extends Exception {}
class FloatException extends Exception {}
class StringException extends Exception {}
class BoolException extends Exception {}
class ArrayException extends Exception {}
class NullException extends Exception {}

function calculate($variable): void {
    $type = gettype($variable);
    
    switch ($type) {
        case 'integer':
            throw new IntException("Переменная является целым числом ($type)");
        case 'double':
            throw new FloatException("Переменная является числом с плавающей точкой (float)");
        case 'string':
            throw new StringException("Переменная является строкой ($type)");
        case 'boolean':
            throw new BoolException("Переменная является булевым значением ($type)");
        case 'array':
            throw new ArrayException("Переменная является массивом ($type)");
        case 'NULL':
            throw new NullException("Переменная является объектом ($type)");
        default:
            throw new Exception("Неизвестный тип переменной: $type");
    }
}

$testValues = [42, 3.14, "test", false, [1, 2], null];

foreach ($testValues as $value) {
    try {
        calculate($value);
    } catch (IntException | FloatException | StringException | 
             BoolException | ArrayException | NullException $e) {
        echo "Поймано исключение. " . $e->getMessage() . "\n";
    } catch (Exception $e) {
        echo $e->getMessage() . "\n";
    }
}