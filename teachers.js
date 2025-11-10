document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("addTeacherForm");
  const display = document.getElementById("teachersDisplay");

  form.addEventListener("submit", (e) => {
    e.preventDefault();
    const formData = new FormData(form);

    fetch("../includes/add_teacher.php", {
      method: "POST",
      body: formData
    })
      .then(res => res.text())
      .then(data => {
        display.innerHTML = data; // Refresh display
        form.reset();
        const modal = bootstrap.Modal.getInstance(document.getElementById('addTeacherModal'));
        modal.hide();
      });
  });
});
