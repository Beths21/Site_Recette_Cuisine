<?php
// Project-level constants (no namespace so they are globally available)

// Path to storage directory for writable data (users, etc.)
define('STORAGE_PATH', __DIR__ . '/Storage');

// Path where recipe data may live (we'll create data/ later if migrating from hardcoded recipes)
define('RECIPES_DATA_PATH', __DIR__ . '/../data/recettes.json');
