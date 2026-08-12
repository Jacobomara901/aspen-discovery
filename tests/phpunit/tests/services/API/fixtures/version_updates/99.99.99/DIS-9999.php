<?php
return [
	'example_update' => [
		'title' => 'Example Update',
		'description' => 'Example directory-based update for tests.',
		'continueOnError' => false,
		'sql' => [
			'SELECT 1',
		],
	],
	'second_example_update' => [
		'title' => 'Second Example Update',
		'description' => 'Second update from the same ticket file.',
		'continueOnError' => false,
		'sql' => [
			'SELECT 2',
		],
	],
	'malformed_update' => 'not an update definition',
];
