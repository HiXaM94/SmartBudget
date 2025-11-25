<?php
// Script to add missing category translations to language files

// Category translations to add
$categoryKeys = [
    'category_salary' => [
        'en' => 'Salary',
        'fr' => 'Salaire',
        'ar' => 'راتب'
    ],
    'category_bonus' => [
        'en' => 'Bonus',
        'fr' => 'Prime',
        'ar' => 'مكافأة'
    ],
    'category_investments' => [
        'en' => 'Investments',
        'fr' => 'Investissements',
        'ar' => 'استثمارات'
    ],
    'category_other_income' => [
        'en' => 'Other Income',
        'fr' => 'Autre revenu',
        'ar' => 'دخل آخر'
    ],
    'category_food' => [
        'en' => 'Food',
        'fr' => 'Alimentation',
        'ar' => 'طعام'
    ],
    'category_housing' => [
        'en' => 'Housing',
        'fr' => 'Logement',
        'ar' => 'سكن'
    ],
    'category_transport' => [
        'en' => 'Transport',
        'fr' => 'Transport',
        'ar' => 'نقل'
    ],
    'category_leisure' => [
        'en' => 'Leisure',
        'fr' => 'Loisirs',
        'ar' => 'ترفيه'
    ],
    'category_health' => [
        'en' => 'Health',
        'fr' => 'Santé',
        'ar' => 'صحة'
    ],
    'category_education' => [
        'en' => 'Education',
        'fr' => 'Éducation',
        'ar' => 'تعليم'
    ],
    'category_other_expense' => [
        'en' => 'Other Expense',
        'fr' => 'Autre dépense',
        'ar' => 'مصروف آخر'
    ],
    'select_account' => [
        'en' => 'Select an account',
        'fr' => 'Sélectionnez un compte',
        'ar' => 'اختر حساب'
    ],
    'transaction_description_placeholder' => [
        'en' => 'Describe this transaction...',
        'fr' => 'Décrivez cette transaction...',
        'ar' => 'صف هذه المعاملة...'
    ],
    'amount_received_placeholder' => [
        'en' => 'Amount received...',
        'fr' => 'Montant reçu...',
        'ar' => 'المبلغ المستلم...'
    ],
    'amount_spent_placeholder' => [
        'en' => 'Amount spent...',
        'fr' => 'Montant dépensé...',
        'ar' => 'المبلغ المنفق...'
    ]
];

$languages = ['en', 'fr', 'ar'];

foreach ($languages as $lang) {
    $file = __DIR__ . "/lang/{$lang}.php";
    
    if (!file_exists($file)) {
        echo "File not found: $file\n";
        continue;
    }
    
    // Load the current translations
    $translations = require $file;
    
    // Add missing keys
    $added = 0;
    foreach ($categoryKeys as $key => $values) {
        if (!isset($translations[$key])) {
            $translations[$key] = $values[$lang];
            $added++;
        }
    }
    
    if ($added > 0) {
        // Write back to file
        $content = "<?php\nreturn [\n";
        foreach ($translations as $key => $value) {
            $escapedValue = str_replace("'", "\\'", $value);
            $content .= "    '{$key}' => '{$escapedValue}',\n";
        }
        $content .= "];\n";
        
        file_put_contents($file, $content);
        echo "Added $added keys to $lang.php\n";
    } else {
        echo "No keys added to $lang.php (all exist)\n";
    }
}

echo "\nDone! Please refresh your browser.\n";
?>
