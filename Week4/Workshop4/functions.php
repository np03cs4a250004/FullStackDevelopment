<?php

// Escapes a value before printing it
function e($value) {
  return htmlspecialchars((string) $value);
}

// Turns a number into text: 1 -> "1 week", 6 -> "6 weeks"
function formatDuration($weeks) {
  return (int) $weeks === 1 ? "1 week" : (int) $weeks . " weeks";
}

// Keeps only the courses at one level
function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["LevelName"] === $level
  );
}

// Builds a list of "Title (Length)" lines
function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["Title"] . " (" . formatDuration($course["DurationWeeks"]) . ")",
    $courses
  );
}

// Adds up all the course lengths
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["DurationWeeks"],
    0
  );
}

// Week 2 pictures are stored as "images/...", new uploads as a plain filename
function imageSrc($image) {
  if (str_starts_with($image, 'images/')) {
    return 'images/' . rawurlencode(basename($image));
  }
  return 'uploads/' . rawurlencode($image);
}

// All levels from the Level table
function getLevels($pdo) {
  return $pdo->query('SELECT LevelID, LevelName FROM Level ORDER BY LevelID')->fetchAll();
}

// Reads the typed values from the form
function readCourseForm() {
  $data = [];
  foreach (['Title', 'Description', 'LevelID', 'DurationWeeks', 'Alt', 'Link', 'LinkText'] as $field) {
    $data[$field] = trim($_POST[$field] ?? '');
  }
  return $data;
}

// Checks the form fields and returns a list of error messages
function validateCourse($data, $levels) {
  $errors = [];
  $limits = ['Title' => 100, 'Description' => 1000, 'Alt' => 255, 'Link' => 255, 'LinkText' => 100];
  foreach ($limits as $field => $max) {
    if ($data[$field] === '' || mb_strlen($data[$field]) > $max) {
      $errors[] = "$field is required (maximum $max characters).";
    }
  }
  if (!in_array((int) $data['LevelID'], array_map('intval', array_column($levels, 'LevelID')), true)) {
    $errors[] = 'Choose a level from the list.';
  }
  if (filter_var($data['DurationWeeks'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 52]]) === false) {
    $errors[] = 'Duration must be a whole number from 1 to 52.';
  }
  if ($data['Link'] !== '' && !preg_match('~^(https?://|#)~i', $data['Link'])) {
    $errors[] = 'Link must start with http://, https:// or #.';
  }
  return $errors;
}
