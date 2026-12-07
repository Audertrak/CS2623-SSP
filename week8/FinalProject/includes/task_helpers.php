<?php
declare(strict_types=1);

function read_task_form(array $category_ids, DateTimeZone $timezone): array
{
    $values = [
        'title' => trim(post_value('title')),
        'description' => trim(post_value('description')),
        'category_id' => post_value('category_id'),
        'priority' => post_value('priority'),
        'status' => post_value('status'),
        'due_date' => post_value('due_date'),
    ];
    $errors = [];

    $title_length = strlen($values['title']);
    if ($title_length < 1 || $title_length > 200) {
        $errors[] = 'Task title must contain 1 to 200 characters.';
    }

    $category_id = null;
    if ($values['category_id'] !== '') {
        $validated_category_id = filter_var($values['category_id'], FILTER_VALIDATE_INT);
        if (
            !is_int($validated_category_id)
            || $validated_category_id < 1
            || !in_array($validated_category_id, $category_ids, true)
        ) {
            $errors[] = 'Choose a valid category.';
        } else {
            $category_id = $validated_category_id;
        }
    }

    $valid_priorities = ['low', 'medium', 'high'];
    if (!in_array($values['priority'], $valid_priorities, true)) {
        $errors[] = 'Choose a valid priority.';
    }

    $valid_statuses = ['pending', 'in_progress', 'done'];
    if (!in_array($values['status'], $valid_statuses, true)) {
        $errors[] = 'Choose a valid status.';
    }

    $due_date = null;
    if ($values['due_date'] !== '') {
        $parsed_date = DateTime::createFromFormat('!Y-m-d', $values['due_date'], $timezone);
        $date_errors = DateTime::getLastErrors();
        if (
            $parsed_date === false
            || $parsed_date->format('Y-m-d') !== $values['due_date']
            || $date_errors !== false
                && ($date_errors['warning_count'] > 0 || $date_errors['error_count'] > 0)
        ) {
            $errors[] = 'Enter a valid due date.';
        } else {
            $due_date = $parsed_date->format('Y-m-d');
        }
    }

    return [
        'values' => $values,
        'clean' => [
            'title' => $values['title'],
            'description' => $values['description'] !== '' ? $values['description'] : null,
            'category_id' => $category_id,
            'priority' => $values['priority'],
            'status' => $values['status'],
            'due_date' => $due_date,
        ],
        'errors' => $errors,
    ];
}
