<?php

namespace App\Http\Controllers;

class TestController extends Controller
{
    public function index()
    {
        echo "<h1>Тестовое задание №1</h1>";
        $this->task1();

        echo "<hr><h1>Тестовое задание №2</h1>";
        $this->task2();
    }

    private function task1()
    {

        $text = "яблоки 5 штук
                бананы 10 штук
                помидоры 1 штука
                огурцы 0 штук";

        echo "<h3>Исходный текст:</h3>";
        echo "<pre>" . htmlspecialchars($text) . "</pre>";

        $step1 = preg_replace('/^(.+?)\s+(\d+)\s+штук[аи]?$/m', '$1;$2', $text);

        echo "<h3>После первой регулярки (формат наименование;количество):</h3>";
        echo "<pre>" . htmlspecialchars($step1) . "</pre>";

        $result = preg_replace(['/^.+;(?!0$)\d+.*$/m', '/;0$/m'], ['', ''], $step1);

        echo "<h3>После второй регулярки (только закончившиеся товары):</h3>";
        echo "<pre>" . htmlspecialchars($result) . "</pre>";
    }

    private function task2()
    {

        $html = '<html>
<body>
<div class="main">
<div class="block delete">удалить этот блок <div>X</div></div><div class="block">оставить этот блок <div>V</div></div>

<div class="block delete">удалить этот блок</div>
<div class="block">оставить этот блок</div>

<div class="block delete">удалить <div>этот</div> блок </div><div class="block">оставить <div>этот</div> блок</div>
</div>
</body>
</html>';

        echo "<h3>Исходный HTML:</h3>";
        echo "<pre>" . htmlspecialchars($html) . "</pre>";

        $pattern = '#<div\s+class="block\s+delete"[^>]*>((?:[^<]++|<(?!/div>)|<div[^>]*>(?1)</div>)*)</div>#s';
        $result = preg_replace($pattern, '', $html);

        echo "<h3>После применения регулярки (удалены все div с классом 'block delete'):</h3>";
        echo "<pre>" . htmlspecialchars($result) . "</pre>";

        echo "<h3>Результат (HTML):</h3>";
        echo $result;
    }
}
