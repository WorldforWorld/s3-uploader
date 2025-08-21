function sendForm(formId, url, loaderId) {
  const form = document.getElementById(formId);
  const loader = document.getElementById(loaderId);
  const result = document.getElementById("result");
  const imageList = document.querySelector(".image");

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    const formData = new FormData(form);

    loader.style.display = "block";
    result.textContent = "Загрузка...";

    fetch(url, {
      method: "POST",
      body: formData,
    })
      .then((res) => res.json())
      .then((json) => {
        loader.style.display = "none";

        if (json.url) {
          result.innerHTML = JSON.stringify(json, null, 2);

          const imageHtml = `<img width="500" src="${json.url}">`;

          imageList.insertAdjacentHTML("beforeend", imageHtml);
        } else if (json.success) {
          result.textContent = "✅ Успешно удалено.";
        } else {
          result.textContent = json.message || json.error || "Готово.";
        }
      })
      .catch((err) => {
        loader.style.display = "none";
        result.textContent = "Ошибка: " + err.message;
      });
  });
}
window.addEventListener("DOMContentLoaded", function () {
  sendForm("uploadForm", "api/upload.php", "loader-upload");
  sendForm("deleteForm", "api/delete.php", "loader-delete");
  sendForm("updateForm", "api/update.php", "loader-update");
});
