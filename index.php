<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <title>Управление изображениями</title>
  <link rel="stylesheet" href="./assets/css/style.css">
</head>

<body>
  <h1>Загрузка картинки</h1>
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

  <script>
  function sendForm(formId, url, loaderId) {
    const form = document.getElementById(formId);
    const loader = document.getElementById(loaderId);
    const result = document.getElementById('result');

    form.addEventListener('submit', function(e) {
      e.preventDefault();
      const formData = new FormData(form);

      loader.style.display = 'block';
      result.textContent = 'Загрузка...';

      fetch(url, {
          method: "POST",
          body: formData
        })
        .then(res => res.json())
        .then(json => {
          loader.style.display = 'none';

          if (json.url) {
            result.innerHTML =
              `✅ <strong>Готово!</strong>\nСсылка: <a href="${json.url}" target="_blank">${json.url}</a>`;
          } else {
            result.textContent = json.message || 'Готово.';
          }
        })
        .catch(err => {
          loader.style.display = 'none';
          result.textContent = 'Ошибка: ' + err.message;
        });
    });
  }

  sendForm('uploadForm', 'upload.php', 'loader-upload');
  sendForm('deleteForm', 'delete.php', 'loader-delete');
  sendForm('updateForm', 'update.php', 'loader-update');
  </script>
  <img width="500" src="https://s3.ru1.storage.beget.cloud/92e71c41c537-prestizh/promo.jpg" alt="promo.jpg"
    onerror="this.onerror=null; this.src='./assets/img/default.jpg';" alt="Изображение">
  <br>
  <hr>
  <img width="500" src="https://cdn.ardasheva-school.ru/92e71c41c537-prestizh/687f388755224_promo.jpg" alt="promo.jpg"
    onerror="this.onerror=null; this.src='./assets/img/default.jpg';" alt="Изображение">
  <br>
  <hr>
  <img width="500" src="https://s3.ru1.storage.beget.cloud/92e71c41c537-prestizh/687f388755224_promo.jpg"
    alt="promo.jpg" onerror="this.onerror=null; this.src='./assets/img/default.jpg';" alt="Изображение">
  <img width="500" src="https://cdn.ardasheva-school.ru/92e71c41c537-prestizh/687f3deb6804d_image-2.jpg" alt="promo.jpg"
    onerror="this.onerror=null; this.src='./assets/img/default.jpg';" alt="Изображение">
</body>

</html>