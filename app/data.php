<?php
//data.php used by files to get data from JSON file and return data

function getCurrencies() {
    $filePath = "../data/json/currencies.json";
    return json_decode(file_get_contents($filePath), true);
}

function getUsers() {
    $filePath = "../data/json/users.json";
    return json_decode(file_get_contents($filePath), true);
}

function saveUsers($users) {
    $filePath = "../data/json/users.json";
    file_put_contents($filePath, json_encode($users));
}

function getCategories() {
    $filePath = "../data/json/categories.json";
    return json_decode(file_get_contents($filePath), true);
}

function getTransactions() {
    $filePath = "../data/json/transactions.json";
    return json_decode(file_get_contents($filePath), true);
}

//Gets transactions specific to user
function getUserTransactions($userId) {
    $transactions = getTransactions();
    $result = [];
    foreach ($transactions as $transaction) {
        if ($transaction['userId'] == $userId) {
            $result[] = $transaction;
        }
    }
    return $result;
}

function saveTransactions($transactions) {
    $filePath = "../data/json/transactions.json";
    file_put_contents($filePath, json_encode($transactions));
}

function saveCategories($categories) {
    $filePath = "../data/json/categories.json";
    file_put_contents($filePath, json_encode($categories));
}

?>