// Upload
document.getElementById("photoForm").addEventListener("submit", function (e) {
  e.preventDefault();
  let formData = new FormData(this);

  fetch("../php/upload.php", {
    method: "POST",
    body: formData,
  })
  .then((res) => res.json())
  .then((data) => {
    alert(data.message);
    if (data.status === "success") {
      loadGallery();
      document.getElementById("photoForm").reset();
    }
  });
});

// Load gallery
function loadGallery() {
  fetch("../php/fetch.php")
    .then((res) => res.json())
    .then((data) => {
      const gallery = document.getElementById("gallery");
      gallery.innerHTML = "";
      data.forEach((photo) => {
        gallery.innerHTML += `
          <div class="gallery-item">
            <h4>${photo.title}</h4>
<img src="../uploads/${photo.filename}" alt="${photo.title}">
            <button onclick="deletePhoto(${photo.id})">Supprimer</button>
          </div>
        `;
      });
    });
}

// Delete photo
function deletePhoto(id) {
  let formData = new FormData();
  formData.append("id", id);

  fetch("../php/delete.php", {
    method: "POST",
    body: formData,
  })
  .then((res) => res.json())
  .then((data) => {
    alert(data.message);
    if (data.status === "success") {
      loadGallery();
    }
  });
}

// Initial load
loadGallery();
