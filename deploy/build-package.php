<?php

/*
|--------------------------------------------------------------------------
| DENTALLY: build an upload-ready copy for InfinityFree
|--------------------------------------------------------------------------
|
| Run from the project folder (after "npm run build"):
|
|     php deploy/build-package.php
|
| It creates ../dentally-infinityfree next to this project with:
|   - the Laravel app without dev-only files (.git, node_modules, tests, logs, caches)
|   - vendor/ re-installed with "composer install --no-dev" (no dev packages)
|   - a root .htaccess that sends every request into public/
|   - a ready .env (fresh APP_KEY); you only fill in the database + site URL
|
| Upload the CONTENTS of that folder into InfinityFree's htdocs folder.
| Options:  --skip-composer   copy vendor/ as it is (no composer run)
|
*/

$root = dirname(__DIR__);
$target = dirname($root).DIRECTORY_SEPARATOR.'dentally-infinityfree';
$skipComposer = in_array('--skip-composer', $argv, true);

function say(string $text): void
{
    echo $text.PHP_EOL;
}

function fail(string $text): never
{
    fwrite(STDERR, 'ERROR: '.$text.PHP_EOL);
    exit(1);
}

function removeDir(string $dir): void
{
    if (! is_dir($dir)) {
        return;
    }
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($items as $item) {
        $path = $item->getPathname();
        if ($item->isDir() && ! $item->isLink()) {
            rmdir($path);
        } else {
            @chmod($path, 0666);
            unlink($path);
        }
    }
    rmdir($dir);
}

/* ---------- 1. Checks ---------- */

if (! is_file($root.'/public/build/manifest.json')) {
    fail('public/build is missing. Run "npm run build" first.');
}
if (is_file($root.'/public/hot')) {
    fail('public/hot exists (the Vite dev server is running). Stop "npm run dev", delete public/hot, then try again.');
}
if (! is_dir($root.'/vendor')) {
    fail('vendor/ is missing. Run "composer install" first.');
}

/* ---------- 2. Copy the project ---------- */

// Paths (relative, with forward slashes) that are never uploaded.
$skip = [
    '.git', '.github', '.idea', '.vscode', '.codex', '.cursor', '.zed', 'node_modules', 'tests', 'deploy',
    '.env', '.env.backup', '.env.production', '.phpunit.result.cache', '.phpunit.cache',
    'database/database.sqlite', 'public/hot', 'public/storage',
    'CLAUDE.md', 'AGENTS.md', 'phpunit.xml', 'cleanup-unused-files.php',
];
// Folders whose files are temporary: keep the folder (and its .gitignore), drop the rest.
$emptyFolders = [
    'storage/logs', 'storage/framework/cache/data', 'storage/framework/sessions',
    'storage/framework/views', 'storage/framework/testing', 'storage/app/private', 'bootstrap/cache',
];

if (is_dir($target)) {
    say('Removing the old package folder...');
    removeDir($target);
}
mkdir($target, 0755, true);

say('Copying files to '.$target.' ...');
$count = 0;
$items = new RecursiveIteratorIterator(
    new RecursiveCallbackFilterIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
        function (SplFileInfo $file) use ($root, $skip) {
            $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));

            return ! in_array($relative, $skip, true);
        }
    ),
    RecursiveIteratorIterator::SELF_FIRST
);

foreach ($items as $item) {
    $relative = str_replace('\\', '/', substr($item->getPathname(), strlen($root) + 1));
    $dest = $target.'/'.$relative;

    if ($item->isDir()) {
        is_dir($dest) || mkdir($dest, 0755, true);
        continue;
    }

    $folder = str_replace('\\', '/', dirname($relative));
    if (in_array($folder, $emptyFolders, true) && $item->getFilename() !== '.gitignore') {
        continue;
    }

    copy($item->getPathname(), $dest) || fail("Could not copy {$relative}");
    $count++;
}
say("Copied {$count} files.");

foreach ($emptyFolders as $folder) {
    is_dir($target.'/'.$folder) || mkdir($target.'/'.$folder, 0755, true);
}

/* ---------- 3. Production dependencies only ---------- */

if ($skipComposer) {
    say('Skipping composer (vendor/ copied as it is).');
} else {
    say('Running composer install --no-dev (removes development-only packages)...');
    $cmd = 'composer install --no-dev --optimize-autoloader --no-interaction --no-scripts --no-progress';
    $cd = PHP_OS_FAMILY === 'Windows' ? 'cd /d ' : 'cd ';
    passthru($cd.escapeshellarg($target).' && '.$cmd, $exit);
    if ($exit !== 0) {
        fail('composer install failed. Check that Composer is installed and try again.');
    }
}

// Laravel rebuilds its package list on the first request; an old one could list dev packages.
foreach (glob($target.'/bootstrap/cache/*.php') ?: [] as $file) {
    unlink($file);
}

/* ---------- 4. Server files ---------- */

copy($root.'/deploy/htaccess-root', $target.'/.htaccess') || fail('Could not write .htaccess');

$env = file_get_contents($root.'/deploy/env.infinityfree');
$env = str_replace('__APP_KEY__', 'base64:'.base64_encode(random_bytes(32)), $env);
file_put_contents($target.'/.env', $env) || fail('Could not write .env');

/* ---------- Done ---------- */

say('');
say('Done! Next steps:');
say('  1. Open '.$target.DIRECTORY_SEPARATOR.'.env and replace the 5 CHANGE-ME values (APP_URL and the 4 DB_ values).');
say('  2. Upload EVERYTHING inside that folder (including .htaccess and .env) into htdocs on InfinityFree.');
say('  3. Import your database .sql file in InfinityFree phpMyAdmin.');
say('See README.md, section "Deploying to InfinityFree", for details.');
