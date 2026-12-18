<?php

// Turns a number into text: 1 -> "1 week", 6 -> "6 weeks"
function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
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
    fn($course) => $course["Title"] . " (" . formatDuration((int) $course["DurationWeeks"]) . ")",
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

// Checks the course form. Returns [cleaned values, list of error messages]
function validateCourse($input, $levelIds) {
  $v = [
    "Title"         => trim($input["title"] ?? ""),
    "Description"   => trim($input["description"] ?? ""),
    "Alt"           => trim($input["alt"] ?? ""),
    "LevelID"       => trim($input["level"] ?? ""),
    "DurationWeeks" => trim($input["weeks"] ?? ""),
    "Link"          => trim($input["link"] ?? ""),
    "LinkText"      => trim($input["link_text"] ?? "")
  ];
  $errors = [];

  if ($v["Title"] === "" || mb_strlen($v["Title"]) > 100) {
    $errors[] = "Title is required and must be 100 characters or fewer.";
  }
  if ($v["Description"] === "" || mb_strlen($v["Description"]) > 2000) {
    $errors[] = "Description is required and must be 2000 characters or fewer.";
  }
  if (mb_strlen($v["Alt"]) > 255) {
    $errors[] = "Image description must be 255 characters or fewer.";
  }
  $levelId = filter_var($v["LevelID"], FILTER_VALIDATE_INT);
  if ($levelId === false || !in_array($levelId, $levelIds, true)) {
    $errors[] = "Please choose a valid level.";
  }
  $weeks = filter_var($v["DurationWeeks"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 52]]);
  if ($weeks === false) {
    $errors[] = "Duration must be a whole number of weeks from 1 to 52.";
  }
  $isAnchor = preg_match('/^#[A-Za-z0-9_-]+$/', $v["Link"]) === 1;
  $isUrl = filter_var($v["Link"], FILTER_VALIDATE_URL) !== false
        && preg_match('/^https?:\/\//i', $v["Link"]) === 1;
  if (mb_strlen($v["Link"]) > 255 || (!$isAnchor && !$isUrl)) {
    $errors[] = "Link must start with http:// or https://, or be a page section like #materials.";
  }
  if ($v["LinkText"] === "" || mb_strlen($v["LinkText"]) > 100) {
    $errors[] = "Link text is required and must be 100 characters or fewer.";
  }

  return [$v, $errors];
}