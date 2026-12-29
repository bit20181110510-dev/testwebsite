<?php
/**
 * Header Template
 * Includes meta tags, stylesheets, and opening HTML structure
 */

if (!defined('APP_URL')) {
    die('Direct access not allowed');
}

$lang = $lang ?? 'ar';
$isArabic = $isArabic ?? ($lang === 'ar');
$dir = $isArabic ? 'rtl' : 'ltr';
$pageTitle = $pageTitle ?? ($isArabic ? 'منصة براءات الاختراع' : 'Patent Platform');
$pageDescription = $pageDescription ?? ($isArabic 
    ? 'منصة رقمية متخصصة في توثيق براءات الاختراع وإبراز الأنتاجات الإبداعية لمنتسبي الجامعة التقنية الجنوبية'
    : 'A dedicated digital platform for documenting patents and showcasing the scientific achievements of Southern Technical University');

?><!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>" dir="<?= htmlspecialchars($dir, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | <?= $isArabic ? 'الجامعة التقنية الجنوبية' : 'Southern Technical University' ?></title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer">
    
    <!-- Base Styles -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Cairo', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f5f5;
        }
        
        html[lang="ar"] body {
            direction: rtl;
            text-align: right;
        }
        
        html[lang="en"] body {
            direction: ltr;
            text-align: left;
        }
    </style>
    
    <!-- Vercel Speed Insights -->
    <script type="module">
        import { injectSpeedInsights } from 'https://cdn.jsdelivr.net/npm/@vercel/speed-insights@1/dist/index.mjs';
        injectSpeedInsights();
    </script>
</head>
<body>
<div>
