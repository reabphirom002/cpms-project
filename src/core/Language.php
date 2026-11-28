<?php
class Language
{
    private static $db; // Changed from $pdo to $db for consistency
    private static $strings = [];
    private static $currentLang = 'en';

    public static function init()
    {
        // Instantiate our new Database wrapper class
        self::$db = new Database();
        self::$currentLang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en';

        try {
            // Prepare the query using our wrapper's query method
            self::$db->query("SELECT key_name, text_kh, text_en FROM language_strings");

            // Execute and fetch all results into an array
            $results = self::$db->resultSet();

            // Loop through the results array
            foreach ($results as $row) {
                self::$strings[$row['key_name']] = [
                    'kh' => $row['text_kh'],
                    'en' => $row['text_en']
                ];
            }
        } catch (PDOException $e) {
            die("Error loading language strings: " . $e->getMessage());
        }
    }

    public static function get($key)
    {
        return self::$strings[$key][self::$currentLang] ?? $key; // Fallback to the key name if not found
    }

    public static function getCurrentLang()
    {
        return self::$currentLang;
    }

    public static function setLang($lang)
    {
        if (in_array($lang, ['kh', 'en'])) {
            $_SESSION['lang'] = $lang;
        }
    }
}

// Initialize the language helper
Language::init();
