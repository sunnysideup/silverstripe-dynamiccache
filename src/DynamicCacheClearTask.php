<?php

declare(strict_types=1);

namespace TractorCow\DynamicCache;

use Symfony\Component\Console\Input\InputInterface;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Command\Command;
use SilverStripe\Dev\BuildTask;

/**
 * Clears the cache
 *
 * @author Jake Bentvelzen
 * @package dynamiccache
 */
class DynamicCacheClearTask extends BuildTask
{
    protected string $title = "DynamicCache Clear Task";
    
    protected static string $description = "This task clears the entire DynamicCache";
    
    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        DynamicCache::inst()->clear();
        $output->writeln('DynamicCache has been cleared.');
        return Command::SUCCESS;
    }
}
