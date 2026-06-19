function sendMessage() {
    var userMessage = document.getElementById("user-input").value;
    document.getElementById("chat-box").innerHTML += "<strong>Użytkownik:</strong> " + userMessage + "<br>";

    // Logika chatbota (tu możesz wstawić kod chatbota)
    var botResponse = getBotResponse(userMessage);
    document.getElementById("chat-box").innerHTML += "<strong>Chatbot:</strong> " + botResponse + "<br>";

    // Wyczyść pole tekstowe po wysłaniu wiadomości
    document.getElementById("user-input").value = "";
}

function getBotResponse(message) {
    // Logika chatbota (tutaj wpisz logikę swojego chatbota)
    if (message.includes("witaj")) {
        return "Witaj! Jak mogę Ci pomóc?";
    } else if (message.includes("strzelanie")) {
        return "Cześć! W czym mogę Ci pomóc związane z instrukcjami strzelectwa?";
    } else {
        return "Przepraszam, nie mogę zrozumieć Twojego pytania. Możesz spróbować zadać inne pytanie.";
    }
}