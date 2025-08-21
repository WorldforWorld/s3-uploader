<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon" href="./assets/img/favicon.png">
  <title>Управление изображениями</title>
  <link rel="stylesheet" href="./assets/css/style.css">
</head>

<body>
  <h2>Загрузить картинки</h2>
  <form id="uploadForm" enctype="multipart/form-data">
    <input type="file" name="file" required>
    <button type="submit">Загрузить</button>
    <div class="loader" id="loader-upload"></div>
  </form>

  <h2>Удалить картинку</h2>
  <form id="deleteForm">
    <input type="text" name="filename" placeholder="Имя файла" required>
    <button type="submit">Удалить</button>
    <div class="loader" id="loader-delete"></div>
  </form>

  <h2>Обновить картинку</h2>
  <form id="updateForm" enctype="multipart/form-data">
    <input type="text" name="filename" placeholder="Имя файла" required>
    <input type="file" name="file" required>
    <button type="submit">Обновить</button>
    <div class="loader" id="loader-update"></div>
  </form>

  <pre id="result">Здесь будет результат...</pre>

  <div class="image">
    <h2>Здесь будут отображаться изображения</h2>
  </div>

  <script src="./assets/js/app.js"></script>
</body>

</html>