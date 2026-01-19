<?php

/**
 * Repository Pattern Implementation
 * Handles all data persistence operations, abstracting file I/O from business logic.
 * This separation allows easy swapping of storage mechanisms (JSON -> Database) without changing service layer.
 */
class InventoryRepository {
    private const DATA_FILE = 'inventory.json';

    public function __construct() {
        if (!file_exists(self::DATA_FILE)) {
            file_put_contents(self::DATA_FILE, json_encode([]));
        }
    }

    /**
     * Load all products from storage
     * @return array Array of products, empty array on error or if file is corrupted
     */
    public function loadAll(): array {
        $data = file_get_contents(self::DATA_FILE);
        if ($data === false) {
            return [];
        }
        
        $products = json_decode($data, true);
        
        // Check if JSON is valid
        if (json_last_error() !== JSON_ERROR_NONE) {
            return [];
        }
        
        return $products ?? [];
    }

    /**
     * Save all products to storage
     * @param array $products Array of products to save
     * @return bool True on success, false on failure
     */
    public function saveAll(array $products): bool {
        return file_put_contents(self::DATA_FILE, json_encode($products, JSON_PRETTY_PRINT)) !== false;
    }
}

