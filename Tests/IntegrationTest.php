<?php

declare(strict_types=1);

namespace LeonAero\TwigLambda\Tests;

use LeonAero\TwigLambda\LambdaExtension;
use Twig\Test\IntegrationTestCase;

class IntegrationTest extends IntegrationTestCase
{

    public function getExtensions(): array
	{
        return [
            new LambdaExtension(),
        ];
    }

	protected static function getFixturesDirectory(): string
	{
        return __DIR__ .'/Fixtures/';
    }
}
