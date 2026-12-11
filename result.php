<?php
// Лабораторная работа №10. 
function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}


function lowerText(string $text): string
{
    if (function_exists('mb_strtolower')) {
        return mb_strtolower($text, 'UTF-8');
    }

    $upper = preg_split('//u', 'АБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯ', -1, PREG_SPLIT_NO_EMPTY);
    $lower = preg_split('//u', 'абвгдеёжзийклмнопрстуфхцчшщъыьэюя', -1, PREG_SPLIT_NO_EMPTY);
    $map = array_combine($upper, $lower);
    return strtr(strtolower($text), $map);
}

function showCharacter(string $char): string
{
    if ($char === ' ') return 'Пробел';
    if ($char === "\n") return 'Перенос строки';
    if ($char === "\t") return 'Табуляция';
    if ($char === "\r") return 'Возврат каретки';
    return $char;
}

// «ё» размещаем после «е».
function alphabetKey(string $text): string
{
    return str_replace('ё', 'е~', lowerText($text));
}

function analyzeText(string $text): array
{
    

    $text = str_replace(["\r\n", "\r"], "\n", $text);
    $characters = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY); //разделяем текст 
    if ($characters === false) {
        return [];
    }

    $letters = 0;  //все буквы
    $lowercase = 0;  //строчные буквы
    $uppercase = 0;  //заглавные буквы
    $punctuation = 0;  //знаки препинания
    $digits = 0;  //цифры
    $charactersCount = [];  //кол-во повторр символов

    foreach ($characters as $char) {
        if (preg_match('/^\p{L}$/u', $char)) $letters++;
        if (preg_match('/^\p{Ll}$/u', $char)) $lowercase++;
        if (preg_match('/^\p{Lu}$/u', $char)) $uppercase++;
        if (preg_match('/^\p{P}$/u', $char)) $punctuation++;
        if (preg_match('/^\p{Nd}$/u', $char)) $digits++;

        $key = lowerText($char);
        if (!isset($charactersCount[$key])) {
            $charactersCount[$key] = 0;
        }
        $charactersCount[$key]++;
    }

    // Слово 
    preg_match_all('/\p{L}+(?:[\'’\-]\p{L}+)*/u', $text, $matches);
    $wordCounts = [];
    foreach ($matches[0] as $word) {
        $key = lowerText($word);  
        if (!isset($wordCounts[$key])) {
            $wordCounts[$key] = 0;
        }
        $wordCounts[$key]++;
    }
 //сортировка по ключам сравнение
    uksort($wordCounts, function (string $a, string $b): int {
        return strcmp(alphabetKey($a), alphabetKey($b));
    });
    //сортировка по ключам символов
    uksort($charactersCount, function (string $a, string $b): int {
        return strcmp(alphabetKey($a), alphabetKey($b));
    });

    return [
        'source' => $text,
        'characters' => count($characters), //кол-во элементов
        'letters' => $letters,
        'lowercase' => $lowercase,
        'uppercase' => $uppercase,
        'punctuation' => $punctuation,
        'digits' => $digits,
        'words' => count($matches[0]), 
        'charactersCount' => $charactersCount,  //потвор символов
        'wordCounts' => $wordCounts,
    ];
}

$source = isset($_POST['data']) && is_string($_POST['data']) ? $_POST['data'] : '';
$hasText = trim($source) !== ''; //удаление пробелов
$analysis = $hasText ? analyzeText($source) : [];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Результат анализа текста в PHP">
  <title>Результаты анализа · Биябева Анастасия · 251-361 · Лабораторная №10</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <div class="brand">
        <img src="https://commons.wikimedia.org/wiki/Special:FilePath/LogoMospolytech.jpg" alt="Логотип Московского Политеха" width="46" height="46">
        <span>Московский Политех</span>
      </div>
      <div class="header-details">
        <strong>Биябева Анастасия Алексеевна</strong>
        <span>Группа 251-361 · Лабораторная работа №10</span>
      </div>
    </div>
  </header>

  <main class="main-content">
    <div class="content-width">
      <div class="page-heading">
        <span class="eyebrow">PHP · СТРОКИ И КОДИРОВКИ</span>
        <h1>Результаты анализа</h1>
        <p>Подсчёт символов, слов и частоты их появления в тексте.</p>
      </div>

      <section class="panel" aria-labelledby="source-title">
        <h2 id="source-title">Исходный текст</h2>
        <?php if (!$hasText || !$analysis): ?>
          <p class="empty-state">Нет текста для анализа</p>
        <?php else: ?>
          <div class="source-text"><?= escapeHtml($analysis['source']) ?></div>
        <?php endif; ?>
      </section>

      <?php if ($hasText && $analysis): ?>
        <section class="panel" aria-labelledby="stats-title">
          <h2 id="stats-title">Информация о тексте</h2>
          <div class="table-scroll">
            <table class="results-table">
              <thead><tr><th scope="col">Показатель</th><th scope="col">Количество</th></tr></thead>
              <tbody>
                <tr><td>Символов, включая пробелы</td><td><?= $analysis['characters'] ?></td></tr>
                <tr><td>Букв</td><td><?= $analysis['letters'] ?></td></tr>
                <tr><td>Строчных букв</td><td><?= $analysis['lowercase'] ?></td></tr>
                <tr><td>Заглавных букв</td><td><?= $analysis['uppercase'] ?></td></tr>
                <tr><td>Знаков препинания</td><td><?= $analysis['punctuation'] ?></td></tr>
                <tr><td>Цифр</td><td><?= $analysis['digits'] ?></td></tr>
                <tr><td>Слов (всего)</td><td><?= $analysis['words'] ?></td></tr>
              </tbody>
            </table>
          </div>
        </section>

        <section class="panel" aria-labelledby="characters-title">
          <div class="section-top">
            <h2 id="characters-title">Повторения символов</h2>
            <span class="count-pill"><?= count($analysis['charactersCount']) ?> различных</span>
          </div>
          <div class="table-scroll">
            <table class="results-table">
              <thead><tr><th scope="col">Символ</th><th scope="col">Количество</th></tr></thead>
              <tbody>
                <?php foreach ($analysis['charactersCount'] as $char => $count): ?>
                  <tr><td><?= escapeHtml(showCharacter((string) $char)) ?></td><td><?= $count ?></td></tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <p class="hint">Заглавные и строчные буквы считаются одним символом. Пробелы и переносы строк также учтены.</p>
        </section>

        <section class="panel" aria-labelledby="words-title">
          <div class="section-top">
            <h2 id="words-title">Список слов по алфавиту</h2>
            <span class="count-pill"><?= count($analysis['wordCounts']) ?> различных</span>
          </div>
          <div class="table-scroll">
            <table class="results-table">
              <thead><tr><th scope="col">Слово</th><th scope="col">Количество вхождений</th></tr></thead>
              <tbody>
                <?php foreach ($analysis['wordCounts'] as $word => $count): ?>
                  <tr><td><?= escapeHtml((string) $word) ?></td><td><?= $count ?></td></tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </section>
      <?php endif; ?>

      <a class="submit-button link-button" href="index.html">Другой анализ</a>
    </div>
  </main>
  <footer class="site-footer">
    <div class="footer-inner"><span>Лабораторная работа №10</span><span>Анализ текста · UTF-8 · PHP</span></div>
  </footer>
</body>
</html>
