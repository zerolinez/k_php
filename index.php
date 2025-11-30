<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Форма контактов</title>
</head>
<body>
<h2>Форма контактов</h2>

<div id="message" style="margin-bottom: 15px; color: red;"></div>

<form id="contactForm">
    <label for="name">Имя:</label><br>
    <input type="text" id="name" name="name" required><br><br>

    <label for="email">Email:</label><br>
    <input type="email" id="email" name="email" required><br><br>

    <label for="phone">Телефон:</label><br>
    <input type="tel" id="phone" name="phone" pattern="[0-9]{10,15}" placeholder="+79991234567" required><br><br>

    <button type="submit">Отправить</button>
</form>

    <p id="result"></p>

    <script>
const form = document.getElementById('contactForm');
const message = document.getElementById('message');

form.addEventListener('submit', function(e) {
    e.preventDefault(); 
    message.textContent = ''; 
    message.style.color = 'red';

    const formData = new FormData(form);

    fetch('submit.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                message.style.color = 'green'; 
                message.textContent = data.message;

                form.style.display = 'none';
            } else {
                message.textContent = data.message;
            }
        })
        .catch(error => {
            message.textContent = 'Ошибка при отправке данных';
            console.error(error);
        });
});
    </script>
</body>
</html>
