<?php

namespace Dasher\WebmanDocs;

class Install
{
    const WEBMAN_PLUGIN = true;

    /**
     * @var array
     */
    protected static $configPath = [
        'config/plugin/dasher/webman-docs',
    ];

    /**
     * Install
     * @return void
     */
    public static function install()
    {
        // Copy config files
        static::installByCopy();
    }

    /**
     * Uninstall
     * @return void
     */
    public static function uninstall()
    {
        self::uninstallByCopy();
    }

    /**
     * Install by copy
     * @return void
     */
    public static function installByCopy()
    {
        foreach (static::$configPath as $source) {
            $dest = base_path() . '/' . $source;
            if (is_dir($dest)) {
                continue;
            }
            static::copyDir(__DIR__ . '/../' . $source, $dest);
        }
    }

    /**
     * Uninstall by copy
     * @return void
     */
    public static function uninstallByCopy()
    {
        foreach (static::$configPath as $source) {
            $dest = base_path() . '/' . $source;
            if (!is_dir($dest)) {
                continue;
            }
            static::removeDir($dest);
        }
    }

    /**
     * Copy directory
     * @param string $source
     * @param string $dest
     * @return void
     */
    protected static function copyDir(string $source, string $dest)
    {
        if (!is_dir($dest)) {
            mkdir($dest, 0755, true);
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($source, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $item) {
            $destPath = $dest . DIRECTORY_SEPARATOR . $iterator->getSubPathName();

            if ($item->isDir()) {
                if (!is_dir($destPath)) {
                    mkdir($destPath, 0755, true);
                }
            } else {
                copy($item->getPathname(), $destPath);
            }
        }
    }

    /**
     * Remove directory
     * @param string $dir
     * @return void
     */
    protected static function removeDir(string $dir)
    {
        if (!is_dir($dir)) {
            return;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($iterator as $item) {
            if ($item->isDir()) {
                rmdir($item->getPathname());
            } else {
                unlink($item->getPathname());
            }
        }

        rmdir($dir);
    }
}
