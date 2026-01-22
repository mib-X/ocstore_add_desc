<?php
class ModelModuleAdescription extends Model {
	public function alterAddDesc() {
		$this->db->query("ALTER TABLE  " . DB_PREFIX . "category_description ADD COLUMN add_description text NOT NULL AFTER description" );
	}
    public function alterAddDescDelete() {
        $this->db->query("ALTER TABLE  " . DB_PREFIX . "category_description DROP COLUMN add_description" );
    }
}