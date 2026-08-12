<?php

require_once ROOT_DIR . '/sys/Utils/StringUtils.php';

class DatabaseUpdateLoader {
	private static ?array $_versionUpdates = null;

	public static function getFeatureUpdates(): array {
		$updateFileNames = [
			'library_location_updates',
			'summon_updates',
			'cloud_library_updates',
			'grapes_web_builder_updates',
			'community_engagement_updates',
			'talpa_updates',
			'heycentric_updates',
			'hoopla_version2_updates',
			'pay360_updates',
			'gale_updates',
			'aspen_event_registration_updates',
			'aspen_event_waiting_list_updates',
			'aspen_event_notification_updates',
			'daily_usage_updates',
		];
		$updates = [];
		foreach ($updateFileNames as $updateFileName) {
			require_once ROOT_DIR . "/sys/DBMaintenance/$updateFileName.php";
			$updateFunction = 'get' . str_replace('_', '', ucwords($updateFileName, '_'));
			$updates = array_merge($updates, $updateFunction());
		}
		return $updates;
	}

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
		global $logger;
		$updates = [];
		foreach (scandir($versionDirectoryPath, SCANDIR_SORT_ASCENDING) as $updateFile) {
			$isUpdateFile = is_file("$versionDirectoryPath/$updateFile") && StringUtils::endsWith($updateFile, '.php');
			if (!$isUpdateFile) {
				continue;
			}
			$updatesFromFile = include "$versionDirectoryPath/$updateFile";
			if (!is_array($updatesFromFile)) {
				$logger->log("Version update file $versionDirectoryPath/$updateFile did not return an array of updates", Logger::LOG_ERROR);
				continue;
			}
			foreach ($updatesFromFile as $updateKey => $update) {
				if (!is_array($update)) {
					$logger->log("Update $updateKey in $versionDirectoryPath/$updateFile is not an update definition array", Logger::LOG_ERROR);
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
