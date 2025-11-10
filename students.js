document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("addStudentForm");
  const display = document.getElementById("studentsDisplay");

  form.addEventListener("submit", (e) => {
    e.preventDefault();
    const formData = new FormData(form);

    fetch("../includes/add_student.php", {
      method: "POST",
      body: formData
    })
    .then(res => res.text())
    .then(data => {
      display.innerHTML = data; // update table
      form.reset();
      const modal = bootstrap.Modal.getInstance(document.getElementById('addStudentModal'));
      modal.hide();
    });
  });
});
