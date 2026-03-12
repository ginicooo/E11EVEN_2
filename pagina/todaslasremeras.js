
    document.addEventListener("DOMContentLoaded", () => {
      const productsEl = document.getElementById("products");
      const sortNameEl = document.getElementById("sortName");
      const sortPriceEl = document.getElementById("sortPrice");
      const searchEl = document.getElementById("search");

      // Ordenar por nombre
      function sortByName(order) {
        const products = Array.from(productsEl.querySelectorAll(".card"));
        products.sort((a, b) => {
          const nameA = a.querySelector(".name").textContent.trim().toLowerCase();
          const nameB = b.querySelector(".name").textContent.trim().toLowerCase();
          return order === "az" ? nameA.localeCompare(nameB, "es") : nameB.localeCompare(nameA, "es");
        });
        products.forEach(p => productsEl.appendChild(p));
      }

      // Ordenar por precio
      function sortByPrice(order) {
        const products = Array.from(productsEl.querySelectorAll(".card"));
        products.sort((a, b) => {
          const priceA = parseFloat(a.querySelector(".price").textContent.replace(/[^0-9.]/g, ""));
          const priceB = parseFloat(b.querySelector(".price").textContent.replace(/[^0-9.]/g, ""));
          return order === "asc" ? priceA - priceB : priceB - priceA;
        });
        products.forEach(p => productsEl.appendChild(p));
      }

      // Buscador en tiempo real
      searchEl.addEventListener("input", () => {
        const query = searchEl.value.trim().toLowerCase();
        const products = Array.from(productsEl.querySelectorAll(".card"));
        products.forEach(p => {
          const name = p.querySelector(".name").textContent.trim().toLowerCase();
          p.style.display = name.includes(query) ? "" : "none";
        });
      });

      // Listeners de selects
      sortNameEl.addEventListener("change", e => sortByName(e.target.value));
      sortPriceEl.addEventListener("change", e => sortByPrice(e.target.value));

      // Orden inicial
      sortByName("az");
    });


    function saludar(){
      alert("Tu compra fue realizada");
    }