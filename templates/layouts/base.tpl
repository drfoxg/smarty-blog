<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$meta_title|default:'Простой блог'}</title>
    <meta name="description" content="{$meta_description|default:'Блог на PHP с Smarty и MySQL'}">
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
{include file="layouts/header.tpl"}

<main class="main-content">
    {block name="content"}{/block}
</main>

<footer class="footer">
    <div class="container">
        <p>&copy; {$smarty.now|date_format:"%Y"} Простой блог</p>
    </div>
</footer>
</body>
</html>
