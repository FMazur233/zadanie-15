<?php
$filename = 'notes.txt';

function showMessage($text, $type = 'info') {
    echo "<p style='padding: 10px; border: 1px solid #ccc; background: #f9f9f9;'><strong>[$type]</strong> $text</p>";
}

echo "<h1>System Notatek PHP</h1>";
echo "<ul>
        <li><a href='?action=add_form'>1. Dodaj nową notatkę</a></li>
        <li><a href='?action=show'>2. Wyświetl wszystkie notatki</a></li>
        <li><a href='?action=delete_all'>3. Usuń wszystkie notatki</a></li>
        <li><a href='index.php'>4. Odśwież / Zakończ</a></li>
      </ul>";
echo "<hr>";

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'add_form':
        echo '<form method="POST" action="?action=save">
                <textarea name="content" rows="4" cols="50" placeholder="Wpisz treść notatki..." required></textarea><br>
                <button type="submit">Zapisz notatkę</button>
              </form>';
        break;

    case 'save':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['content'])) {
            $date = date('Y-m-d H:i:s');
            $content = htmlspecialchars($_POST['content']);
            $entry = "[$date] $content" . PHP_EOL;

            $file = @fopen($filename, 'a');
            if ($file) {
                fwrite($file, $entry);
                fclose($file);
                showMessage("Notatka została zapisana pomyślnie!", "SUKCES");
            } else {
                showMessage("Błąd: Brak uprawnień do zapisu pliku.", "BŁĄD");
            }
        }
        break;

    case 'show':
        if (!file_exists($filename) || filesize($filename) == 0) {
            showMessage("Brak notatek do wyświetlenia (plik jest pusty lub nie istnieje).");
        } else {
            $notes = file($filename, FILE_IGNORE_NEW_LINES);
            echo "<h3>Twoje notatki:</h3><ol>";
            foreach ($notes as $index => $note) {
                echo "<li>" . htmlspecialchars($note) . "</li>";
            }
            echo "</ol>";
        }
        break;

    case 'delete_all':
        if (file_exists($filename)) {
            if (@unlink($filename)) {
                showMessage("Wszystkie notatki zostały usunięte.", "INFO");
            } else {
                showMessage("Wystąpił błąd podczas próby usunięcia pliku.", "BŁĄD");
            }
        } else {
            showMessage("Plik już jest pusty lub nie istnieje.");
        }
        break;
}
?>