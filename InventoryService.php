<?php

require_once 'InventoryRepository.php';

/**
 * Service Layer - Business Logic and Validation
 * Contains all business rules, validation logic, and orchestrates data operations.
 * This layer is independent of data storage mechanism and user interface.
 * 
 * Architecture: Following Repository Pattern + Service Layer pattern
 * - Repository handles data persistence
 * - Service handles business logic
 * - Controller handles user interaction
 */
class InventoryService {
    private $repository;

    public function __construct(InventoryRepository $repository) {
        $this->repository = $repository;
    }

    /**
     * Validate product name
     * @param string $name
     * @return array ['valid' => bool, 'message' => string]
     */
    public function validateProductName(string $name): array {
        $name = trim($name);
        if (empty($name)) {
            return ['valid' => false, 'message' => 'Product name cannot be empty.'];
        }
        return ['valid' => true, 'message' => ''];
    }

    /**
     * Validate quantity
     * @param mixed $quantity
     * @return array ['valid' => bool, 'message' => string, 'value' => int|null]
     */
    public function validateQuantity($quantity): array {
        if (!is_numeric($quantity)) {
            return ['valid' => false, 'message' => 'Invalid quantity. Please enter a number.', 'value' => null];
        }

        $quantityInt = (int)$quantity;
        if ($quantityInt < 0) {
            return ['valid' => false, 'message' => 'Invalid quantity. Please enter a non-negative number.', 'value' => null];
        }

        return ['valid' => true, 'message' => '', 'value' => $quantityInt];
    }

    /**
     * Validate product ID exists
     * @param string $id
     * @return array ['valid' => bool, 'message' => string]
     */
    public function validateProductId(string $id): array {
        $id = trim($id);
        if (empty($id)) {
            return ['valid' => false, 'message' => 'Product ID cannot be empty.'];
        }

        $products = $this->repository->loadAll();
        foreach ($products as $product) {
            if ($product['id'] === $id) {
                return ['valid' => true, 'message' => ''];
            }
        }

        return ['valid' => false, 'message' => 'Product not found.'];
    }

    public function addProduct(string $name, int $quantity): array {
        $nameValidation = $this->validateProductName($name);
        if (!$nameValidation['valid']) {
            return ['success' => false, 'message' => $nameValidation['message']];
        }

        $quantityValidation = $this->validateQuantity($quantity);
        if (!$quantityValidation['valid']) {
            return ['success' => false, 'message' => $quantityValidation['message']];
        }

        $products = $this->repository->loadAll();
        $products[] = [
            'id' => strtoupper(uniqid("SKU")),
            'name' => trim($name),
            'quantity' => $quantity
        ];

        if (!$this->repository->saveAll($products)) {
            return ['success' => false, 'message' => 'Error: Failed to save inventory data.'];
        }

        return ['success' => true, 'message' => 'Product added successfully.'];
    }

    public function getAllProducts(): array {
        return $this->repository->loadAll();
    }

    public function updateProductQuantity(string $id, int $quantity): array {
        $idValidation = $this->validateProductId($id);
        if (!$idValidation['valid']) {
            return ['success' => false, 'message' => $idValidation['message']];
        }

        $quantityValidation = $this->validateQuantity($quantity);
        if (!$quantityValidation['valid']) {
            return ['success' => false, 'message' => $quantityValidation['message']];
        }

        $products = $this->repository->loadAll();

        foreach ($products as &$product) {
            if ($product['id'] === trim($id)) {
                $product['quantity'] = $quantity;
                if (!$this->repository->saveAll($products)) {
                    return ['success' => false, 'message' => 'Error: Failed to save inventory data.'];
                }
                return ['success' => true, 'message' => 'Quantity updated successfully.'];
            }
        }

        return ['success' => false, 'message' => 'Product not found.'];
    }
}

