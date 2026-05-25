
// MENIU ȘI SWIPER

const navItems = document.querySelector("#nav__items");
const openNavBtn = document.querySelector("#open__nav-btn");
const closeNavBtn = document.querySelector("#close__nav-btn");

if (openNavBtn && closeNavBtn) {
  openNavBtn.addEventListener("click", () => {
    navItems.style.display = "flex";
    openNavBtn.style.display = "none";
    closeNavBtn.style.display = "inline-block";
  });

  const closeNav = () => {
    navItems.style.display = "none";
    openNavBtn.style.display = "inline-block";
    closeNavBtn.style.display = "none";
  };

  closeNavBtn.addEventListener("click", closeNav);

  if (window.innerWidth < 1024) {
    document.querySelectorAll("#nav__items li a").forEach((navItem) => {
      navItem.addEventListener("click", () => {
        closeNav();
      });
    });
  }
}

// Inițializare Swiper (pentru pagina principală)
if (document.querySelector(".swiper.mySwiper")) {
  var mySwiper = new Swiper(".swiper.mySwiper", {
    slidesPerView: 1,
    spaceBetween: 30,
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    breakpoints: {
      600: { slidesPerView: 2 },
      1024: { slidesPerView: 3 },
    },
  });
}

// VERIFICARE SESIUNE - NAVBAR
document.addEventListener("DOMContentLoaded", () => {
  const loggedIn = localStorage.getItem("logged_in");
  if (loggedIn === "true") {
    const l1 = document.getElementById("nav-auth-links");
    const l2 = document.getElementById("nav-auth-links2");
    const lo = document.getElementById("nav-logout");
    if (l1) l1.style.display = "none";
    if (l2) l2.style.display = "none";
    if (lo) lo.style.display = "inline-block";
  }
});

//  OPERAȚIUNI CRUD PRIN AJAX
document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("appointmentForm");
  const cancelEditBtn = document.getElementById("cancelEditBtn");
  const appIdInput = document.getElementById("appointment_id");

  if (form) {
    loadAppointments();

    form.addEventListener("submit", (e) => {
      e.preventDefault();

      const id = appIdInput.value;
      const data = {
        name: document.getElementById("nume").value,
        phone: document.getElementById("telefon").value,
        date: document.getElementById("date").value,
        doctor: document.getElementById("department").value,
        message: document.getElementById("message").value,
        user_id: localStorage.getItem("user_id")
      };

      if (id) {
        data.id = id;
        fetch("api.php", {
          method: "PUT",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(resData => {
          alert(resData.message);
          resetForm();
          loadAppointments();
        })
        .catch(err => console.error("Eroare la update:", err));
      } else {
        fetch("api.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(resData => {
          alert(resData.message);
          form.reset();
          loadAppointments();
        })
        .catch(err => console.error("Eroare la salvare:", err));
      }
    });

    cancelEditBtn.addEventListener("click", resetForm);
  }
});

// Funcție ce aduce datele din MySQL și le randează în tabel
function loadAppointments() {
  const user_id = localStorage.getItem("user_id");
  fetch("api.php?user_id=" + user_id)
    .then(res => res.json())
    .then(data => {
      const tbody = document.getElementById("appointmentsList");
      if (!tbody) return;
      tbody.innerHTML = "";

      if (data.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" style="text-align:center;">Nu există programări înregistrate.</td></tr>`;
        return;
      }

      data.forEach(app => {
        const tr = document.createElement("tr");
        const safeMessage = app.message ? app.message.replace(/'/g, "\\'") : "";

        tr.innerHTML = `
          <td>${app.name}</td>
          <td>${app.phone}</td>
          <td>${app.appointment_date}</td>
          <td>${app.doctor}</td>
          <td>${app.message || '-'}</td>
          <td>
            <button class="btn-action btn-edit" onclick="editAppointment(${app.id}, '${app.name.replace(/'/g, "\\'")}', '${app.phone}', '${app.appointment_date}', '${app.doctor}', '${safeMessage}')">Edit</button>
            <button class="btn-action btn-delete" onclick="deleteAppointment(${app.id})">Șterge</button>
          </td>
        `;
        tbody.appendChild(tr);
      });
    })
    .catch(err => console.error("Eroare la încărcarea datelor:", err));
}

// update
function editAppointment(id, name, phone, date, doctor, message) {
  document.getElementById("appointment_id").value = id;
  document.getElementById("nume").value = name;
  document.getElementById("telefon").value = phone;
  document.getElementById("date").value = date;
  document.getElementById("department").value = doctor;
  document.getElementById("message").value = message;

  document.getElementById("submitBtn").innerText = "Salvează Modificările";
  document.getElementById("cancelEditBtn").style.display = "inline-block";
}

function resetForm() {
  document.getElementById("appointment_id").value = "";
  document.getElementById("appointmentForm").reset();
  document.getElementById("submitBtn").innerText = "Trimite";
  document.getElementById("cancelEditBtn").style.display = "none";
}

// delete app
function deleteAppointment(id) {
  if (confirm("Sigur vrei să ștergi această programare?")) {
    fetch("api.php", {
      method: "DELETE",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ id: id })
    })
    .then(res => res.json())
    .then(data => {
      alert(data.message);
      loadAppointments();
    })
    .catch(err => console.error("Eroare la ștergere:", err));
  }
}