// Arpon: AJAX search. Gets JSON from the API and draws the order cards
let form = document.getElementById("searchForm");

function loadOrders() {
  let query = new URLSearchParams(new FormData(form)).toString();
  fetch("../controllers/ApiOrdersController.php?" + query)
    .then(function (response) { return response.json(); })
    .then(function (data) {
      document.getElementById("kmError").textContent = data.error || "";
      let box = document.getElementById("orderList");
      box.innerHTML = "";                       // remove old cards
      (data.orders || []).forEach(function (o) {
        let card = document.createElement("div");
        card.className = "order";
        let text = document.createElement("p");
        text.textContent = "#" + o.id + " (" + o.type + ") " + o.pickup + " to " + o.drop_place + " | " + o.distance + " km | Tk " + o.fare;
        let button = document.createElement("button");
        button.className = "btn btn-green btn-small";
        button.name = "order_id";
        button.value = o.id;
        button.textContent = "Accept";
        card.append(text, button);
        box.appendChild(card);                  // add the card
      });
      if (box.innerHTML === "") { box.textContent = "No open orders match"; }
    });
}

form.onsubmit = function () { loadOrders(); return false; };
loadOrders();
