/** * Script Mode Terang/Gelap
 * Menggunakan LocalStorage agar pilihan user tersimpan
 */
const body = document.body;
const lightBtn = document.getElementById("lightBtn");
const darkBtn = document.getElementById("darkBtn");

function applyTheme(theme) {
  if (theme === "dark") {
    body.classList.add("dark-mode");
    localStorage.setItem("theme", "dark");
  } else {
    body.classList.remove("dark-mode");
    localStorage.setItem("theme", "light");
  }
}

// Cek status tema saat halaman dibuka
const savedTheme = localStorage.getItem("theme");
if (savedTheme) {
  applyTheme(savedTheme);
}

// Handler klik tombol
if (lightBtn && darkBtn) {
  lightBtn.onclick = () => applyTheme("light");
  darkBtn.onclick = () => applyTheme("dark");
}
