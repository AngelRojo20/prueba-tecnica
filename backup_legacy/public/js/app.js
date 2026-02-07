document.addEventListener("DOMContentLoaded", () => {
  // API URL configuration
  const API_URL = "/api/index.php"; // Example entry point

  // Fetch example
  fetch(API_URL)
    .then((response) => response.json())
    .then((data) => {
      console.log("API Status:", data);
      document.getElementById("app").innerHTML =
        "<p>Conexión exitosa con API: " + JSON.stringify(data) + "</p>";
    })
    .catch((error) => {
      console.error("Error connecting to API:", error);
      document.getElementById("app").innerHTML =
        '<div class="alert alert-danger">Error: API no disponible</div>';
    });
});
