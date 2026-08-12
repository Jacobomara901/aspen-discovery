<?php

require_once ROOT_DIR . '/sys/Utils/StringUtils.php';

class DatabaseUpdateLoader {
	private static ?array $_versionUpdates = null;

	public static function getVersionUpdates(): array {
		if (self::$_versionUpdates !== null) {
			return self::$_versionUpdates;
		}
		$versionUpdatesPath = ROOT_DIR . '/sys/DBMaintenance/version_updates';
		$versionUpdates = [];
		foreach (scandir($versionUpdatesPath, SCANDIR_SORT_ASCENDING) as $versionEntry) {
			$isVersionDirectory = $versionEntry != '.' && $versionEntry != '..' && is_dir("$versionUpdatesPath/$versionEntry");
			if ($isVersionDirectory) {
				$versionUpdates = array_merge($versionUpdates, self::getUpdatesFromVersionDirectory("$versionUpdatesPath/$versionEntry"));
				continue;
			}
			$isVersionUpdateFile = is_file("$versionUpdatesPath/$versionEntry") && StringUtils::endsWith($versionEntry, '.php');
			if (!$isVersionUpdateFile) {
				continue;
			}
			$versionUpdates = array_merge($versionUpdates, self::getUpdatesFromVersionFile($versionUpdatesPath, $versionEntry));
		}
		self::$_versionUpdates = $versionUpdates;
		return $versionUpdates;
	}

	public static function getUpdatesFromVersionDirectory(string $versionDirectoryPath): array {
		$updates = [];
		foreach (scandir($versionDirectoryPath, SCANDIR_SORT_ASCENDING) as $updateFile) {
			$isUpdateFile = is_file("$versionDirectoryPath/$updateFile") && StringUtils::endsWith($updateFile, '.php');
			if (!$isUpdateFile) {
				continue;
			}
			$updatesFromFile = include "$versionDirectoryPath/$updateFile";
			if (!is_array($updatesFromFile)) {
				continue;
			}
			foreach ($updatesFromFile as $updateKey => $update) {
				if (!is_array($update)) {
					continue;
				}
				$updates[$updateKey] = $update;
			}
		}
		return $updates;
	}

	private static function getUpdatesFromVersionFile(string $versionUpdatesPath, string $updateFile): array {
		include_once "$versionUpdatesPath/$updateFile";
		$version = substr($updateFile, 0, strrpos($updateFile, '.'));
		$updateFunction = 'getUpdates' . str_replace('.', '_', $version);
		return $updateFunction();
	}
}
