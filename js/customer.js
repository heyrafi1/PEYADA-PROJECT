// customer.js - Arafat
// my deliveries, new delivery, track order, saved addresses

function statusClass(status) {
  if (status == "Delivered") { return "delivered"; }
  if (status == "Cancelled") { return "cancelled"; }
  if (status == "On the way") { return "ontheway"; }
  return "pending";
}

// ---------- form 1: search my orders (my-deliveries.html) ----------
function showOrders(list) {
  let rows = "";
  for (let i = 0; i < list.length; i++) {
    let o = list[i];
    rows += "<tr>";
    rows += "<td>" + o.id + "</td>";
    rows += "<td>" + o.date + "</td>";
    rows += "<td>" + o.drop + "</td>";
    rows += "<td>" + o.type + "</td>";
    rows += "<td>Tk " + o.fare + "</td>";
    rows += "<td class='" + statusClass(o.status) + "'>" + o.status + "</td>";
    rows += "<td><a href='track-order.html?id=" + o.id + "'>Track</a></td>";
    rows += "</tr>";
  }
  if (list.length == 0) {
    rows = "<tr><td colspan='7' class='empty'>No orders found</td></tr>";
  }
  document.getElementById("ordersBody").innerHTML = rows;
  document.getElementById("resultCount").innerHTML = list.length + " order(s) shown";
}

function showAllOrders() {
  clearErrors(["search", "fromDate", "toDate"]);
  document.getElementById("filterForm").reset();
  showOrders(orders);
}

function validateFilter() {
  clearErrors(["search", "fromDate", "toDate"]);
  let ok = true;
  let search = getValue("search").toLowerCase();
  let status = document.getElementById("statusFilter").value;
  let from = document.getElementById("fromDate").value;
  let to = document.getElementById("toDate").value;

  if (search.length > 30) {
    setError("search", "Search text is too long (30 letters max)");
    ok = false;
  }
  if (from != "" && to != "" && from > to) {
    setError("toDate", "To date must be after From date");
    ok = false;
  }
  if (!ok) {
    return false;
  }

  let result = [];
  for (let i = 0; i < orders.length; i++) {
    let o = orders[i];
    let text = (o.id + " " + o.pickup + " " + o.drop).toLowerCase();
    if (search != "" && text.indexOf(search) == -1) { continue; }
    if (status != "all" && o.status != status) { continue; }
    if (from != "" && o.date < from) { continue; }
    if (to != "" && o.date > to) { continue; }
    result.push(o);
  }
  showOrders(result);
  return false;
}

// ---------- form 2: new delivery (new-delivery.html) ----------
let points = [];

function mapClick(event) {
  if (points.length == 2) {
    showMessage("orderMessage", "Both points are chosen. Press Reset points to choose again.", "bad");
    return;
  }
  let map = document.getElementById("map");
  let box = map.getBoundingClientRect();
  let x = event.clientX - box.left;
  let y = event.clientY - box.top;
  points.push({ x: x, y: y });

  drawDots();

  if (points.length == 1) {
    document.getElementById("mapHelp").innerHTML = "Step 2: click the drop-off point.";
  } else {
    document.getElementById("mapHelp").innerHTML = "Both points chosen.";
  }
  hideMessage("orderMessage");

  if (points.length == 2) {
    let dx = points[1].x - points[0].x;
    let dy = points[1].y - points[0].y;
    let pixels = Math.sqrt(dx * dx + dy * dy);
    let km = pixels / 40;
    document.getElementById("distance").value = km.toFixed(1);
    calculateFare();
  }
}

// redraw all dots using innerHTML (no DOM createElement / appendChild)
function drawDots() {
  let map = document.getElementById("map");
  let html = "";
  for (let i = 0; i < points.length; i++) {
    let label = "P";
    let cls = "dot pickup";
    if (i == 1) {
      label = "D";
      cls = "dot drop";
    }
    html += "<div class='" + cls + "' style='left:" + (points[i].x - 10) + "px; top:" + (points[i].y - 10) + "px'>" + label + "</div>";
  }
  map.innerHTML = html;
}

function resetPoints() {
  points = [];
  let map = document.getElementById("map");
  map.innerHTML = "";
  document.getElementById("distance").value = "";
  document.getElementById("mapHelp").innerHTML = "Step 1: click the pickup point.";
  document.getElementById("fareText").innerHTML = "Fare will be shown after you select pickup and drop-off";
  hideMessage("orderMessage");
}

// fare = base + rate per km + rate per kg
function calculateFare() {
  let km = Number(document.getElementById("distance").value);
  let weight = Number(document.getElementById("weight").value);
  let fare = document.getElementById("fareText");
  if (km <= 0) {
    fare.innerHTML = "Fare will be shown after you select pickup and drop-off";
    return 0;
  }
  let rates = getRates();
  let total = Math.round(rates.base + km * rates.perKm + weight * rates.perKg);
  fare.innerHTML = "Distance: " + km + " km | Fare: Tk " + total;
  return total;
}

function validateDelivery() {
  clearErrors(["pickup", "drop", "rname", "rphone", "type", "weight", "distance", "note", "payment"]);
  let ok = true;

  let pickup = getValue("pickup");
  let drop = getValue("drop");
  let rname = getValue("rname");
  let rphone = getValue("rphone");
  let type = document.getElementById("type").value;
  let weight = document.getElementById("weight").value;
  let distance = Number(document.getElementById("distance").value);
  let note = document.getElementById("note").value;

  if (pickup == "") {
    setError("pickup", "Pickup address is required");
    ok = false;
  }
  if (drop == "") {
    setError("drop", "Drop-off address is required");
    ok = false;
  } else if (drop.toLowerCase() == pickup.toLowerCase()) {
    setError("drop", "Drop-off must be different from pickup");
    ok = false;
  }
  if (rname == "") {
    setError("rname", "Receiver name is required");
    ok = false;
  } else if (!isName(rname)) {
    setError("rname", "Name can have only letters and spaces");
    ok = false;
  }
  if (!isPhone(rphone)) {
    setError("rphone", "Mobile must be 11 digits and start with 01");
    ok = false;
  }
  if (type == "") {
    setError("type", "Please select a type");
    ok = false;
  }
  if (weight == "" || Number(weight) < 0.1 || Number(weight) > 20) {
    setError("weight", "Weight must be between 0.1 and 20 kg");
    ok = false;
  }
  if (distance <= 0) {
    setError("distance", "Click pickup and drop-off points on the map");
    ok = false;
  }
  if (note.length > 100) {
    setError("note", "Note can be 100 characters at most");
    ok = false;
  }
  if (!document.getElementById("payCash").checked && !document.getElementById("payBkash").checked) {
    setError("payment", "Please choose a payment method");
    ok = false;
  }

  if (!ok) {
    showMessage("orderMessage", "Please fix the red fields.", "bad");
    return false;
  }

  let fare = calculateFare();
  let newId = orders[orders.length - 1].id + 1;
  orders.push({ id: newId, date: "2026-11-23", pickup: pickup, drop: drop, type: type, distance: distance, fare: fare, status: "Pending", rider: "-" });
  document.getElementById("orderForm").reset();
  resetPoints();
  showMessage("orderMessage", "Order #" + newId + " placed. Fare: Tk " + fare + ". <a href='my-deliveries.html'>See my orders</a>", "ok");
  return false;
}

// ---------- form 3: rate the rider (track-order.html) ----------
let currentOrder = null;

function showTrack() {
  let id = 13;
  if (location.search.indexOf("id=") != -1) {
    id = Number(location.search.split("=")[1]);
  }
  for (let i = 0; i < orders.length; i++) {
    if (orders[i].id == id) {
      currentOrder = orders[i];
    }
  }
  if (currentOrder == null) {
    document.getElementById("trackBox").innerHTML = "<p class='empty'>Order not found</p>";
    return;
  }
  drawTrack();
}

function drawTrack() {
  let o = currentOrder;
  document.getElementById("orderTitle").innerHTML = "Order #" + o.id;
  document.getElementById("from").innerHTML = o.pickup;
  document.getElementById("to").innerHTML = o.drop;
  document.getElementById("distText").innerHTML = o.distance + " km";
  document.getElementById("fareValue").innerHTML = "Tk " + o.fare;
  document.getElementById("riderName").innerHTML = o.rider;
  let status = document.getElementById("statusText");
  status.innerHTML = o.status;
  status.className = statusClass(o.status);

  let steps = ["Order placed", "Rider accepted", "Picked up", "On the way", "Delivered"];
  let current = 0;
  if (o.status == "Pending") { current = 1; }
  if (o.status == "On the way") { current = 4; }
  if (o.status == "Delivered") { current = 5; }
  if (o.status == "Cancelled") { current = 1; }

  let list = "";
  for (let i = 0; i < steps.length; i++) {
    if (i < current) {
      list += "<li class='done'>" + steps[i] + "</li>";
    } else {
      list += "<li>" + steps[i] + "</li>";
    }
  }
  if (o.status == "Cancelled") {
    list += "<li class='cancelled'>Order cancelled</li>";
  }
  document.getElementById("steps").innerHTML = list;
  document.getElementById("bar").style.width = (current * 20) + "%";

  if (o.status == "Pending") {
    document.getElementById("cancelBtn").style.display = "inline-block";
  } else {
    document.getElementById("cancelBtn").style.display = "none";
  }
  if (o.status == "Delivered") {
    document.getElementById("rateForm").style.display = "block";
  } else {
    document.getElementById("rateForm").style.display = "none";
  }
}

function cancelOrder() {
  if (confirm("Cancel this order?")) {
    currentOrder.status = "Cancelled";
    currentOrder.rider = "-";
    drawTrack();
    showMessage("trackMessage", "Order cancelled.", "ok");
  }
}

function validateRating() {
  clearErrors(["rating", "comment"]);
  let ok = true;
  let rating = document.getElementById("rating").value;
  let comment = document.getElementById("comment").value;

  if (rating == "") {
    setError("rating", "Please choose a rating");
    ok = false;
  }
  if (comment.length > 100) {
    setError("comment", "Comment can be 100 characters at most");
    ok = false;
  }
  if (rating != "" && Number(rating) <= 2 && comment.trim() == "") {
    setError("comment", "Please tell us what went wrong");
    ok = false;
  }
  if (ok) {
    let stars = "";
    for (let i = 0; i < Number(rating); i++) {
      stars += "&#9733;";
    }
    document.getElementById("rateForm").style.display = "none";
    showMessage("trackMessage", "Thank you! You rated the rider <span class='stars'>" + stars + "</span>", "ok");
  }
  return false;
}

// ---------- form 4: saved addresses (customer-profile.html) ----------
function showAddresses() {
  let list = "";
  for (let i = 0; i < addresses.length; i++) {
    list += "<li>";
    list += "<button type='button' class='btn btn-red btn-small' onclick='removeAddress(" + i + ")'>Remove</button>";
    list += "<b>" + addresses[i].label + "</b><br>" + addresses[i].place;
    list += "</li>";
  }
  if (addresses.length == 0) {
    list = "<li class='empty'>No saved addresses</li>";
  }
  document.getElementById("addressList").innerHTML = list;
  document.getElementById("addressCount").innerHTML = addresses.length + " / 5 addresses saved";
}

function removeAddress(index) {
  addresses.splice(index, 1);
  showAddresses();
}

function validateAddress() {
  clearErrors(["label", "place"]);
  let ok = true;
  let label = document.getElementById("label").value;
  let place = getValue("place");

  if (label == "") {
    setError("label", "Please choose a label");
    ok = false;
  }
  if (place.length < 10) {
    setError("place", "Write the full address (at least 10 characters)");
    ok = false;
  }
  if (ok && addresses.length >= 5) {
    showMessage("addressMessage", "You can save 5 addresses at most. Remove one first.", "bad");
    return false;
  }
  if (ok) {
    addresses.push({ label: label, place: place });
    showAddresses();
    document.getElementById("addressForm").reset();
    showMessage("addressMessage", "Address saved.", "ok");
  } else {
    hideMessage("addressMessage");
  }
  return false;
}