<?php

declare(strict_types=1);

use App\Core\Database;
use App\Core\EntityFactory;
use App\Services\ConsoleLogger;
use App\Services\EntityService;
use App\Tasks\Exam;
use App\Tasks\FinalExam;
use App\Tasks\Group;
use App\Tasks\Student as TaskStudent;
use App\Tasks\Test;
use App\Tasks\Triangle;
use Faker\Factory;

require_once 'vendor/autoload.php';

$faker = Factory::create();

$grades = [];

for ($i = 0; $i < 10; $i++) {
    $grades[] = $faker->numberBetween(0, 100);
}
$minThreshold = 60;

$filteredGrades = array_filter(
    $grades,
    function (int $grade) use ($minThreshold): bool {
        return $grade >= $minThreshold;
    }
);

echo '<h2>Усі оцінки студентів</h2>';
echo implode(', ', $grades);

echo '<h2>Оцінки від 60 балів</h2>';
echo implode(', ', $filteredGrades);

require_once 'app/Services/EntityService.php';

echo '<h2>Обробка винятків</h2>';

try {
    $price = applyDiscount(1000, 150);
    echo 'Ціна зі знижкою: '.$price;
} catch (Exception $e) {
    echo 'Помилка: '.$e->getMessage();
} finally {
    echo '<p>Завершення спроби розрахунку.</p>';
}

require_once 'app/Services/DataProcessor.php';

echo '<h2>Завдання 5. Варіант 16</h2>';

$numbers = [10, 5, 8, 3, 7];
$result1 = findGreaterThanRight($numbers);

echo '<h3>1. Порівняння сусідніх елементів</h3>';
echo 'Початковий масив: '.implode(', ', $numbers).'<br>';
echo 'Індекси: '.implode(', ', $result1['indices']).'<br>';
echo 'Кількість: '.$result1['count'];

$text = 'кіт так море дім';
$result2 = findMatchingWords($text);

echo '<h3>2. Пошук слів</h3>';
echo 'Початковий текст: '.$text.'<br>';
echo 'Знайдені слова: '.implode(', ', $result2);

$text2 = 'Ми вивчаємо програмування сьогодні';
$result3 = shuffleMiddleWords($text2);

echo '<h3>3. Перемішування символів</h3>';
echo 'Початковий текст: '.$text2.'<br>';
echo 'Результат: '.$result3;

echo '<h1>Лабораторна робота 4</h1>';

echo '<h2>1. Singleton</h2>';

$database = Database::getInstance();

echo '<h2>2. Factory</h2>';

$student = EntityFactory::createEntity('student', [
    'id' => '1',
    'createdAt' => '2026-11-30',
    'name' => 'Олена',
]);

$teacher = EntityFactory::createEntity('teacher', [
    'id' => '2',
    'createdAt' => '2026-11-30',
    'name' => 'Іван',
]);

echo $student->getDetails().'<br>';
echo $teacher->getDetails().'<br>';

echo '<h2>3. Експорт у JSON</h2>';

echo $student->exportToJson().'<br>';

echo '<h2>4. Dependency Injection</h2>';

$logger = new ConsoleLogger;
$service = new EntityService($logger);

$service->processEntity($student);
echo '<br>';
$service->processEntity($teacher);

echo '<h1>Завдання 6. Варіант 16</h1>';

echo '<h2>6.1. Композиція класів</h2>';

$group = new Group(42, 'КН-42');

$student1 = new TaskStudent(
    1, 'Олена', 'Шевченко', '2005-03-15'
);

$student2 = new TaskStudent(
    2, 'Іван', 'Коваленко', '2004-07-20'
);

$group->addStudent($student1);
$group->addStudent($student2);

echo 'До групи додано двох студентів.<br>';

$foundStudents = $group->searchStudent('Олена');

echo 'Результат пошуку:<br>';

foreach ($foundStudents as $foundStudent) {
    echo $foundStudent->name.' '.
        $foundStudent->surname.'<br>';
}

$group->removeStudent(2);

echo 'Студента з ID 2 видалено.<br>';

if ($group->searchStudent('Іван') === []) {
    echo 'Івана більше немає у групі.';
}
echo '<h2>6.2. Ієрархія класів</h2>';

$test = new Test;
$exam = new Exam;
$finalExam = new FinalExam;

echo 'Тест: '.$test->getPassingScore().' балів<br>';
echo 'Іспит: '.$exam->getPassingScore().' балів<br>';
echo 'Випускний іспит: '.$finalExam->getPassingScore().' балів<br>';

echo '<h2>6.3. Інкапсуляція алгоритмів</h2>';

$triangle = new Triangle(3, 4, 5);

echo 'Сторони трикутника: 3, 4, 5<br>';

echo 'Периметр: '.
    $triangle->calculatePerimeter().'<br>';

echo 'Площа: '.
    $triangle->calculateArea().'<br>';
