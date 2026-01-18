<?php

define('DATA_FILE', 'inventory.json');

if (!file_exists(DATA_FILE)) {
    file_put_contents(DATA_FILE, json_encode([]));
}

function loadInventory() {
    return json_decode(file_get_contents(DATA_FILE), true);
}

function saveInventory($products) {
    file_put_contents(DATA_FILE, json_encode($products, JSON_PRETTY_PRINT));
}

function generateId() {
    return uniqid("SKU");
}

function addProduct() {
    $products = loadInventory();

    echo "Enter product name: ";
    $name = trim(fgets(STDIN));

    echo "Enter quantity: ";
    $quantity = trim(fgets(STDIN));

    if (!is_numeric($quantity) || $quantity < 0) {
        echo "Invalid quantity.\n";
        return;
    }

    $products[] = [
        'id' => generateId(),
        'name' => $name,
        'quantity' => (int)$quantity
    ];

    saveInventory($products);
    echo "Product added successfully.\n";
}
function viewProducts() {
    $products = loadInventory();

    if (empty($products)) {
        echo "No products found.\n";
        return;
    }

    foreach ($products as $product) {
        echo "{$product['id']} | {$product['name']} | Qty: {$product['quantity']}\n";
    }
}
function updateProductQuantity() {
    $products = loadInventory();

    echo "Enter product ID: ";
    $id = trim(fgets(STDIN));

    foreach ($products as &$product) {
        if ($product['id'] === $id) {
            echo "Enter new quantity: ";
            $quantity = trim(fgets(STDIN));

            if (!is_numeric($quantity) || $quantity < 0) {
                echo "Invalid quantity.\n";
                return;
            }

            $product['quantity'] = (int)$quantity;
            saveInventory($products);
            echo "Quantity updated successfully.\n";
            return;
        }
    }

    echo "Product not found.\n";
}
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
            addProduct();
            break;
        case '2':
            viewProducts();
            break;
        case '3':
            updateProductQuantity();
            break;
        case '4':
            exit("Goodbye!\n");
        default:
            echo "Invalid option.\n";
    }
}