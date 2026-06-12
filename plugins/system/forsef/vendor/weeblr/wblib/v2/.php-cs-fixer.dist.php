<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;
use PhpCsFixer\Runner\Parallel\ParallelConfigFactory;


$foldersToProcess = [
	__DIR__ . '/packages/ai',
	__DIR__ . '/packages/api',
	__DIR__ . '/packages/base',
	__DIR__ . '/packages/customerror',
	__DIR__ . '/packages/db',
	__DIR__ . '/packages/fs',
	__DIR__ . '/packages/html',
	__DIR__ . '/packages/integrations',
	__DIR__ . '/packages/messages',
	__DIR__ . '/packages/mvc',
	__DIR__ . '/packages/notifications',
	__DIR__ . '/packages/platform',
	__DIR__ . '/packages/seo',
	__DIR__ . '/packages/system',
];

$vendorPathsToForce = [
	__DIR__ . '/packages/integrations/googleapis/vendor',
	__DIR__ . '/vendor/bopoda/robots-txt-parser/vendor/bopoda/robots-txt-parser/src',
	__DIR__ . '/vendor/joomla',
	__DIR__ . '/vendor/matomo',
];

$finder = Finder::create()
				->in($foldersToProcess)
				->exclude([])
				->notPath([])
				->ignoreDotFiles(true)
				->ignoreVCS(true);

foreach ($vendorPathsToForce as $path)
{
	if (is_dir($path))
	{
		// We create a mini-finder for each path and append it to the main one
		$finder->append(
			Finder::create()
				  ->in($path)
				  ->files()
				  ->exclude([])
		);
	}
}


return (new Config())
	->setParallelConfig(
		ParallelConfigFactory::detect()
	)
	->setRiskyAllowed(false)
	->setIndent("\t")
	->setRules(
		[
			// Formatting
			'braces_position'                                  => [
				'control_structures_opening_brace'  => 'next_line_unless_newline_at_signature_end',
				'functions_opening_brace'           => 'next_line_unless_newline_at_signature_end',
				'classes_opening_brace'             => 'next_line_unless_newline_at_signature_end',
				'anonymous_functions_opening_brace' => 'next_line_unless_newline_at_signature_end',
				'anonymous_classes_opening_brace'   => 'next_line_unless_newline_at_signature_end',
			],
			'indentation_type'                                 => true,
			'no_break_comment'                                 => false,
			'native_function_casing'                           => true,
			// Code
			'void_return'                                      => false, // risky
			'no_alias_language_construct_call'                 => false, // Too many changes
			'nullable_type_declaration_for_default_null_value' => true,
			'visibility_required'                              => true,
			'short_scalar_cast'                                => true,
			'lowercase_cast'                                   => true,
			'cast_spaces'                                      => true,
			'lowercase_keywords'                               => true,
			'lowercase_static_reference'                       => true,
		]
	)
	->setFinder($finder);