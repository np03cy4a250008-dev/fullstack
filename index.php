<?php

require 'session_config.php';
require 'connect.php';
require_once 'auth_check.php';
require_once 'functions.php';
require 'blade.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.CourseTitle LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'c.LevelID = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$fromSql = ' FROM Courses c
             INNER JOIN Categories cat
             ON c.CategoryID = cat.CategoryID
             INNER JOIN Levels l
             ON c.LevelID = l.LevelID';

$count = $pdo->prepare(
    'SELECT COUNT(*)' . $fromSql . $whereSql
);

$count->execute($params);

$totalRecords = (int) $count->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $perPage));

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

$sql = 'SELECT
            c.CourseID,
            c.CourseTitle AS title,
            c.Description AS description,
            c.Image AS image,
            c.AltText AS alt,
            c.DurationWeeks AS Length,
            cat.CategoryName AS category,
            l.LevelName AS level'
        . $fromSql . $whereSql
        . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$resources = $stmt->fetchAll();

$beginnerCourses = getCoursesByLevel($resources, "Beginner");

$courseSummaries = getCourseSummaries($resources);

$totalWeeks = getTotalWeeks($resources);

echo $blade->run('index', [
    'resources' => $resources,
    'beginnerCourses' => $beginnerCourses,
    'courseSummaries' => $courseSummaries,
    'totalWeeks' => $totalWeeks,
    'search' => $search,
    'filter' => $filter,
    'totalPages' => $totalPages
]);


