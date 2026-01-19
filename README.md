# Inventory Management System

Simple CLI inventory management system built in PHP. Supports adding products, viewing inventory, and updating quantities.

## How to Run

### Prerequisites
- PHP 7.0 or higher (PHP 8.0+ recommended - PHP 7.x is end-of-life)

### Quick Start

1. Check if PHP is installed:
   ```bash
   php -v
   ```

2. Run the application:
   ```bash
   php inventory.php
   ```

### Installing PHP (if needed)

- **Windows**: `winget install PHP.PHP` (using PowerShell) - automatically adds PHP to PATH
- **macOS**: `brew install php` (using Homebrew)
- **Linux**: `sudo apt install php` (Ubuntu/Debian) or `sudo yum install php` (CentOS/RHEL)

## Design Notes

### Data Structure

Products are stored as associative arrays with `id`, `name`, and `quantity` fields. The inventory is a simple array of products.

I considered using a hash map keyed by ID for faster lookups, but for an MVP with expected small datasets, the simplicity of an array is fine. Linear search is acceptable here.

### Data Storage

Data is saved to a local JSON file (`inventory.json`). This keeps things simple - no database setup needed, easy to inspect/debug, and PHP handles JSON natively.

I thought about CSV (more compact) or SQLite (better queries), but JSON hits the right balance for this scope. The trade-off is no concurrent access handling, but that's fine for a single-user CLI tool.

### User Interaction

Simple menu-driven CLI interface. I went with a menu instead of command-line arguments because it's more user-friendly for interactive use.

### Error Handling

The system validates inputs and handles a few common cases:
- Invalid quantities (non-numeric or negative) - shows error message
- Updating non-existent products - returns "Product not found"
- Empty product names - rejected with clear message
- Missing data file - auto-creates empty inventory

Could add more validation (duplicate names, file I/O errors), but keeping it minimal for MVP.

### Technology Choice

PHP because:
- Good CLI support (`STDIN`/`STDOUT`)
- Built-in JSON handling
- Simple file operations
- Fits the existing tech stack

Considered Python (great for CLI) and Go (fast), but PHP keeps it simple and aligns with the stack.

### Code Organization

Split into three files:
- `InventoryRepository.php` - handles file I/O
- `InventoryService.php` - business logic and validation
- `inventory.php` - user interface and menu

Could have done everything in one file, but separating concerns makes it easier to test and maintain. If we need to swap JSON for a database later, we only change the repository layer.

## File Structure

```
inventory.php           # Main entry point
InventoryService.php    # CRUD operations
InventoryRepository.php # File I/O
inventory.json          # Data file (auto-created)
```
