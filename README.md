# Inventory Management CLI

## Overview
A simple PHP command-line inventory management system that supports adding products, viewing products, and updating stock quantities.

## Data Structure
Each product is represented as an associative array with an ID, name, and quantity. Products are stored in an array.

## Data Storage
Inventory data is persisted in a local JSON file which is read on startup and written after any change.

## User Interaction
Users interact with the system via a command-line menu.

## Error Handling
The application validates user input and provides clear feedback for invalid actions.

## Technology Choice
PHP was chosen for its simplicity, CLI support, and alignment with the existing technology stack.

## How to Run
```bash
php inventory.php
