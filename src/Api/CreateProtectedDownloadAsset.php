<?php

namespace Sunnysideup\Download\Api;

use SilverStripe\Assets\File;
use SilverStripe\Assets\Folder;
use SilverStripe\Core\Config\Config;
use SilverStripe\Core\Config\Configurable;
use SilverStripe\Core\Extensible;
use SilverStripe\Core\Injector\Injectable;
use SilverStripe\Security\InheritedPermissions;
use SilverStripe\Security\Permission;
use SilverStripe\Versioned\Versioned;

class CreateProtectedDownloadAsset
{
    use Extensible;
    use Configurable;
    use Injectable;

    private static $assets_download_folder = '_protected_downloads';

    public static function get_protected_download_files_folder(): Folder
    {
        $folderName = Config::inst()->get(static::class, 'assets_download_folder');
        $folder = Folder::find_or_make($folderName);
        self::protect_file_or_folder_and_write($folder);

        return $folder;
    }

    /**
     * Saves the file at $fromPath as a protected asset. The file at $fromPath is deleted.
     */
    public static function register_download_asset_from_local_path(string $fromPath, string $fileNameToSave): File
    {
        try {
            return self::register_download_asset(
                $fileNameToSave,
                function (File $file) use ($fromPath): void {
                    $file->setFromLocalFile($fromPath, $file->generateFilename());
                }
            );
        } finally {
            if (file_exists($fromPath)) {
                unlink($fromPath);
            }
        }
    }

    public static function register_download_asset_from_string(string $string, string $fileNameToSave): File
    {
        return self::register_download_asset(
            $fileNameToSave,
            function (File $file) use ($string): void {
                $file->setFromString($string, $file->generateFilename());
            }
        );
    }

    /**
     * Returns the existing asset with this name, or creates it using $setContent.
     */
    protected static function register_download_asset(string $fileNameToSave, callable $setContent): File
    {
        $folder = self::get_protected_download_files_folder();
        $filter = [
            'Name' => $fileNameToSave,
            'ParentID' => $folder->ID,
        ];
        $file = File::get()->filter($filter)->first();
        if (! $file) {
            $file = File::create($filter);
        }

        // a record without its file gets the content again, rather than a second record
        if (! $file->exists()) {
            $setContent($file);
            // draft only: it is published below, once the permissions are set
            $file->writeToStage(Versioned::DRAFT);
        }

        self::protect_file_or_folder_and_write($file, $filter);

        return $file;
    }

    public static function get_file_from_file_name(string $name): ?File
    {
        $folder = self::get_protected_download_files_folder();

        return File::get()
            ->filter([
                'Name' => $name,
                'ParentID' => $folder->ID,
            ])
            ->first();
    }

    protected static function protect_file_or_folder_and_write($fileOrFolder, ?array $additionalValues = [])
    {

        $fileOrFolder->CanViewType = InheritedPermissions::ONLY_THESE_USERS;
        $fileOrFolder->ShowInSearch = false;
        $fileOrFolder->ViewerGroups()->add(Permission::get_groups_by_permission('ADMIN')->first());
        foreach ($additionalValues as $key => $value) {
            $fileOrFolder->{$key} = $value;
        }

        $fileOrFolder->writeToStage(Versioned::DRAFT);
        $fileOrFolder->publishRecursive();
        return $fileOrFolder;
    }
}
