<?php
// tu możecie dodatkowe pytania dodawać jakby wam coś róbcie według wzoru jak poniżej
$qa = array(
    "bezpieczeństwo" => "Podstawowe zasady bezpieczeństwa to: zawsze traktuj broń jako załadowaną, nigdy nie celuj w osobę, którą nie chcesz zranić, trzymaj palec z dala od spustu, aż będziesz gotowy do strzału, itp.",
    "ranny" => "W przypadku rannego należy niezwłocznie wezwać pomoc medyczną, zabezpieczyć miejsce zdarzenia i zapewnić pierwszą pomoc, jeśli jesteś przeszkolony w udzielaniu pomocy.",
    "wystrzał" => "W przypadku wystrzału przypadkowego należy zachować spokój, ustawić broń w bezpiecznym kierunku, zabezpieczyć miejsce zdarzenia, poinformować instruktora lub odpowiednie służby.",
    "adres" => "adres można tu wpisać"
);

// Funkcja przywitania
function greeting() {
    return "Witaj! Jestem botem. Jak mogę Ci dzisiaj pomóc? Jeśli masz jakieś pytania dotyczące strzelectwa, śmiało je zadaj.";
}

// Sprawdzanie czy dobrze pytanie przeszło
if(isset($_POST['question'])) {
    $question = $_POST['question'];

    // Sprawdź, czy pytanie składa się z jednego słowa
    if(str_word_count($question) == 1) {
        $keywords = explode(" ", $question);

        // Sprawdź, czy klucz istnieje w tablicy pytań i odpowiedzi
        foreach($keywords as $keyword) {
            if(array_key_exists($keyword, $qa)) {
                echo $qa[$keyword];
                exit; // Zakończ po znalezieniu odpowiedzi
            }
        }
    }

    // sprawdzanie istnienia pytania
    if(array_key_exists($question, $qa)) {
        echo $qa[$question];
    } else {
        echo "Przepraszam, nie mam na to odpowiedzi. Oto dostępne opcje:<br>";
        foreach ($qa as $key => $value) {
            echo "- ".$key."<br>";
        }
    }
} else {
    // zwraca przywitanie
    echo greeting();
}
?>
