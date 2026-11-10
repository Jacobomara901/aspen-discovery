<?php /** @noinspection PhpMissingFieldTypeInspection */
require_once ROOT_DIR . '/sys/Omeka/OmekaScope.php';

abstract class OmekaScopeLink extends DataObject {
	public $id;
	public $omekaScopeId;

	public function insert(string $context = '') : int|bool {
		$ret = parent::insert();
		if ($ret !== FALSE) {
			OmekaScope::markSettingsForFullUpdate($this->omekaScopeId);
		}
		return $ret;
	}

	public function update(string $context = '') : int|bool {
		$previousScopeId = $this->getStoredScopeId();
		$ret = parent::update();
		if ($ret === FALSE) {
			return $ret;
		}
		OmekaScope::markSettingsForFullUpdate($this->omekaScopeId);
		$scopeChanged = $previousScopeId !== null && $previousScopeId != $this->omekaScopeId;
		if ($scopeChanged) {
			OmekaScope::markSettingsForFullUpdate($previousScopeId);
		}
		return $ret;
	}

	public function delete(bool $useWhere = false, bool $hardDelete = false) : bool|int {
		$ret = parent::delete($useWhere, $hardDelete);
		if ($ret !== FALSE) {
			OmekaScope::markSettingsForFullUpdate($this->omekaScopeId);
		}
		return $ret;
	}

	private function getStoredScopeId() : ?int {
		$linkClass = get_class($this);
		$storedLink = new $linkClass();
		$storedLink->id = $this->id;
		if (!$storedLink->find(true)) {
			return null;
		}
		return (int)$storedLink->omekaScopeId;
	}
}
