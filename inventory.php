<?php

require_once 'InventoryRepository.php';
require_once 'InventoryService.php';

/**
 * Controller Layer - User Interface and Input/Output
 * Handles all user interaction, input collection, and output formatting.
 * Delegates business logic to Service layer.
 * 
 * Architecture: MVC-inspired pattern adapted for CLI
 * - Controller: Handles I/O and user flow
 * - Service: Business logic and validation
 * - Repository: Data persistence
 */
class InventoryController {
    private $service;

    public function __construct(InventoryService $service) {
        $this->service = $service;
    }

    public function addProduct(): void {
        $name = '';
        while (true) {
            echo "Enter product name: ";
            $name = trim(fgets(STDIN));

            $validation = $this->service->validateProductName($name);
            if (!$validation['valid']) {
                echo $validation['message'] . "\n";
                continue;
            }

            break;
        }

        $quantity = null;
        while (true) {
            echo "Enter quantity: ";
            $quantityInput = trim(fgets(STDIN));

            $validation = $this->service->validateQuantity($quantityInput);
            if (!$validation['valid']) {
                echo $validation['message'] . "\n";
                continue;
            }

            $quantity = $validation['value'];
            break;
        }

        $result = $this->service->addProduct($name, $quantity);
        echo $result['message'] . "\n";
    }

    public function viewProducts(): void {
        $products = $this->service->getAllProducts();

        if (empty($products)) {
            echo "No products found.\n";
            return;
        }

        echo "\n" . str_repeat("=", 60) . "\n";
        echo sprintf("%-15s | %-25s | %-10s\n", "Product ID", "Product Name", "Quantity");
        echo str_repeat("-", 60) . "\n";

        foreach ($products as $product) {
            echo sprintf("%-15s | %-25s | %-10s\n", 
                $product['id'], 
                $product['name'], 
                $product['quantity']
            );
        }

        echo str_repeat("=", 60) . "\n";
        echo "Total products: " . count($products) . "\n";
    }

    public function updateProductQuantity(): void {
        $id = '';
        while (true) {
            echo "Enter product ID: ";
            $id = trim(fgets(STDIN));

            $validation = $this->service->validateProductId($id);
            if (!$validation['valid']) {
                echo $validation['message'] . "\n";
                continue;
            }

            break;
        }

        $quantity = null;
        while (true) {
            echo "Enter new quantity: ";
            $quantityInput = trim(fgets(STDIN));

            $validation = $this->service->validateQuantity($quantityInput);
            if (!$validation['valid']) {
                echo $validation['message'] . "\n";
                continue;
            }

            $quantity = $validation['value'];
            break;
        }

        $result = $this->service->updateProductQuantity($id, $quantity);
        echo $result['message'] . "\n";
    }

    public function run(): void {
        while (true) {
            echo "\nInventory Management System\n";
            echo "1. Add Product\n";
            echo "2. View Products\n";
            echo "3. Update Product Quantity\n";
            echo "4. Exit\n";
            echo "Choose an option: ";

            $choice = trim(fgets(STDIN));

            switch ($choice) {
                case '1':
                    $this->addProduct();
                    break;
                case '2':
                    $this->viewProducts();
                    break;
                case '3':
                    $this->updateProductQuantity();
                    break;
                case '4':
                    exit("Goodbye!\n");
                default:
                    echo "Invalid option.\n";
            }
        }
    }
}

$repository = new InventoryRepository();
$service = new InventoryService($repository);
$controller = new InventoryController($service);
$controller->run();
