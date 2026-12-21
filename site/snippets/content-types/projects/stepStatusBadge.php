<?php

/**
 * Badge for a project step's status.
 *
 * A step can carry a start state, an end state, or both. With two different
 * states it is a change: two pills with an arrow between them. The same state
 * twice is no change and renders as one pill.
 *
 * @var string $from
 * @var string $to
 * @var string|null $size regular (default) or large
 */

$from = trim((string) $from);
$to = trim((string) $to);
$size ??= 'regular';

if ($from === '' && $to === '') {
    return;
}

if ($from === '' || $to === '' || mb_strtolower($from) === mb_strtolower($to)) {
    snippet('content-types/projects/statusBadge', ['status' => $from ?: $to, 'size' => $size]);

    return;
}

$theme = fn (string $status) => 'project-' . getProjectStatusColor($status);

snippet('utilities/badge', [
    'label' => esc($from),
    'to' => esc($to),
    'theme' => $theme($from),
    'themeTo' => $theme($to),
    'size' => $size,
]);
