// admin.js - Arafat
// admin dashboard (all orders), manage riders, settings (fare rates and announcements)

function adminStatusClass(status) {
  if (status == "Delivered") { return "delivered"; }
  if (status == "Cancelled") { return "cancelled"; }
  if (status == "On the way") { return "ontheway"; }
  return "pending";
}

function riderClass(status) {
  if (status == "Approved") { return "delivered"; }
  if (status == "Blocked") { return "cancelled"; }
  return "pending";
}

// ---------- admin dashboard: number boxes ----------
function showAdminStats() {
  let delivered = 0;
  for (let i = 0; i < adminOrders.length; i++) {
    if (adminOrders[i].status == "Delivered") {
      delivered++;
    }
  }
  let approved = 0;
  let waiting = 0;
  for (let i = 0; i < riders.length; i++) {
    if (riders[i].status == "Approved") { approved++; }
    if (riders[i].status == "Pending") { waiting++; }
  }
  document.getElementById("orderCount").innerHTML = adminOrders.length;
  document.getElementById("deliveredCount").innerHTML = delivered;
  document.getElementById("riderCount").innerHTML = approved;
  document.getElementById("waitingCount").innerHTML = waiting;
}

// ---------- form 5: search all orders (admin-dashboard.html) ----------
function showAdminOrders(list) {
  let rows = "";
  for (let i = 0; i < list.length; i++) {
    let o = list[i];
    rows += "<tr>";
    rows += "<td>" + o.id + "</td>";
    rows += "<td>" + o.date + "</td>";
    rows += "<td>" + o.customer + "</td>";
    rows += "<td>" + o.pickup + " to " + o.drop + "</td>";
    rows += "<td>" + o.type + "</td>";
    rows += "<td>Tk " + o.fare + "</td>";
    rows += "<td>" + o.rider + "</td>";
    rows += "<td class='" + adminStatusClass(o.status) + "'>" + o.status + "</td>";
    if (o.status == "Pending") {
      rows += "<td><button type='button' class='btn btn-red btn-small' onclick='cancelAdminOrder(" + o.id + ")'>Cancel</button></td>";
    } else {
      rows += "<td>-</td>";
    }
    rows += "</tr>";
  }
  if (list.length == 0) {
    rows = "<tr><td colspan='9' class='empty'>No orders found</td></tr>";
  }
  document.getElementById("adminOrdersBody").innerHTML = rows;
  document.getElementById("resultCount").innerHTML = list.length + " order(s) shown";
}

function filterAdminOrders() {
  let search = getValue("search").toLowerCase();
  let status = document.getElementById("statusFilter").value;
  let type = document.getElementById("typeFilter").value;
  let from = document.getElementById("fromDate").value;
  let to = document.getElementById("toDate").value;

  let result = [];
  for (let i = 0; i < adminOrders.length; i++) {
    let o = adminOrders[i];
    let text = (o.id + " " + o.customer + " " + o.pickup + " " + o.drop).toLowerCase();
    if (search != "" && text.indexOf(search) == -1) { continue; }
    if (status != "all" && o.status != status) { continue; }
    if (type != "all" && o.type != type) { continue; }
    if (from != "" && o.date < from) { continue; }
    if (to != "" && o.date > to) { continue; }
    result.push(o);
  }
  return result;
}

function validateAdminFilter() {
  clearErrors(["search", "fromDate", "toDate"]);
  let ok = true;
  let search = getValue("search");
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
  if (ok) {
    showAdminOrders(filterAdminOrders());
  }
  return false;
}

function showAllAdminOrders() {
  clearErrors(["search", "fromDate", "toDate"]);
  document.getElementById("adminFilterForm").reset();
  showAdminOrders(adminOrders);
}

function cancelAdminOrder(id) {
  if (!confirm("Cancel order #" + id + "?")) {
    return;
  }
  for (let i = 0; i < adminOrders.length; i++) {
    if (adminOrders[i].id == id) {
      adminOrders[i].status = "Cancelled";
      adminOrders[i].rider = "-";
    }
  }
  showAdminOrders(filterAdminOrders());
  showAdminStats();
  showMessage("adminMessage", "Order #" + id + " was cancelled.", "ok");
}

// ---------- form 6: search riders (admin-riders.html) ----------
function showRiders(list) {
  let rows = "";
  for (let i = 0; i < list.length; i++) {
    let r = list[i];
    rows += "<tr>";
    rows += "<td>" + r.name + "</td>";
    rows += "<td>" + r.phone + "</td>";
    rows += "<td>" + r.area + "</td>";
    rows += "<td>" + r.vehicle + "</td>";
    rows += "<td class='" + riderClass(r.status) + "'>" + r.status + "</td>";
    rows += "<td>";
    if (r.status == "Pending") {
      rows += "<button type='button' class='btn btn-green btn-small' onclick='setRiderStatus(" + r.id + ", \"Approved\")'>Approve</button>";
      rows += "<button type='button' class='btn btn-red btn-small' onclick='rejectRider(" + r.id + ")'>Reject</button>";
    } else if (r.status == "Approved") {
      rows += "<button type='button' class='btn btn-red btn-small' onclick='setRiderStatus(" + r.id + ", \"Blocked\")'>Block</button>";
    } else {
      rows += "<button type='button' class='btn btn-grey btn-small' onclick='setRiderStatus(" + r.id + ", \"Approved\")'>Unblock</button>";
    }
    rows += "</td>";
    rows += "</tr>";
  }
  if (list.length == 0) {
    rows = "<tr><td colspan='6' class='empty'>No riders found</td></tr>";
  }
  document.getElementById("ridersBody").innerHTML = rows;
  document.getElementById("riderResultCount").innerHTML = list.length + " rider(s) shown";
}

function filterRiders() {
  let name = getValue("riderName").toLowerCase();
  let status = document.getElementById("riderStatus").value;
  let area = document.getElementById("riderArea").value;

  let result = [];
  for (let i = 0; i < riders.length; i++) {
    let r = riders[i];
    if (name != "" && r.name.toLowerCase().indexOf(name) == -1) { continue; }
    if (status != "all" && r.status != status) { continue; }
    if (area != "all" && r.area != area) { continue; }
    result.push(r);
  }
  return result;
}

function validateRiderSearch() {
  clearErrors(["riderName"]);
  let name = getValue("riderName");
  if (name.length > 30) {
    setError("riderName", "Search text is too long (30 letters max)");
    return false;
  }
  if (name != "" && !isName(name)) {
    setError("riderName", "Rider name has only letters and spaces");
    return false;
  }
  showRiders(filterRiders());
  return false;
}

function showAllRiders() {
  clearErrors(["riderName"]);
  document.getElementById("riderSearchForm").reset();
  showRiders(riders);
}

function setRiderStatus(id, status) {
  let name = "";
  for (let i = 0; i < riders.length; i++) {
    if (riders[i].id == id) {
      riders[i].status = status;
      name = riders[i].name;
    }
  }
  showRiders(filterRiders());
  showMessage("riderMessage", name + " is now " + status + ".", "ok");
}

function rejectRider(id) {
  if (!confirm("Reject and remove this rider request?")) {
    return;
  }
  for (let i = 0; i < riders.length; i++) {
    if (riders[i].id == id) {
      riders.splice(i, 1);
      break;
    }
  }
  showRiders(filterRiders());
  showMessage("riderMessage", "The rider request was rejected.", "ok");
}

// ---------- form 7: fare rates (admin-settings.html) ----------
function showRates() {
  let rates = getRates();
  document.getElementById("base").value = rates.base;
  document.getElementById("perKm").value = rates.perKm;
  document.getElementById("perKg").value = rates.perKg;
  let example = Math.round(rates.base + 10 * rates.perKm + 2 * rates.perKg);
  document.getElementById("rateExample").innerHTML = "Example: a 2 kg parcel for 10 km costs Tk " + example;
}

function validateRates() {
  clearErrors(["base", "perKm", "perKg"]);
  let ok = true;
  let base = document.getElementById("base").value;
  let perKm = document.getElementById("perKm").value;
  let perKg = document.getElementById("perKg").value;

  if (base == "" || Number(base) < 10 || Number(base) > 200) {
    setError("base", "Base fare must be between Tk 10 and Tk 200");
    ok = false;
  }
  if (perKm == "" || Number(perKm) < 1 || Number(perKm) > 100) {
    setError("perKm", "Rate per km must be between Tk 1 and Tk 100");
    ok = false;
  }
  if (perKg == "" || Number(perKg) < 0 || Number(perKg) > 50) {
    setError("perKg", "Rate per kg must be between Tk 0 and Tk 50");
    ok = false;
  }

  if (ok) {
    saveRates({ base: Number(base), perKm: Number(perKm), perKg: Number(perKg) });
    showRates();
    showMessage("rateMessage", "New fare rates saved. New orders will use them.", "ok");
  } else {
    showMessage("rateMessage", "Please fix the red fields.", "bad");
  }
  return false;
}

// ---------- form 8: announcement (admin-settings.html) ----------
function showAnnouncements() {
  let box = document.getElementById("announcementList");
  let html = "";
  for (let i = 0; i < announcements.length; i++) {
    let a = announcements[i];
    html += "<div class='notice'>";
    html += "<button type='button' class='btn btn-red btn-small' onclick='removeAnnouncement(" + a.id + ")'>Delete</button>";
    html += "<p><b>" + a.title + "</b> (for " + a.audience + ", " + a.date + ")</p>";
    html += "<p>" + a.text + "</p>";
    html += "</div>";
  }
  if (announcements.length == 0) {
    html = "<p class='empty'>No announcements yet</p>";
  }
  box.innerHTML = html;
}

function removeAnnouncement(id) {
  for (let i = 0; i < announcements.length; i++) {
    if (announcements[i].id == id) {
      announcements.splice(i, 1);
      break;
    }
  }
  showAnnouncements();
}

function validateAnnouncement() {
  clearErrors(["audience", "title", "text"]);
  let ok = true;
  let audience = document.getElementById("audience").value;
  let title = getValue("title");
  let text = getValue("text");

  if (audience == "") {
    setError("audience", "Please choose who will see it");
    ok = false;
  }
  if (title.length < 5 || title.length > 40) {
    setError("title", "Title must be 5 to 40 characters");
    ok = false;
  }
  if (text.length < 10) {
    setError("text", "Message must be at least 10 characters");
    ok = false;
  } else if (text.length > 150) {
    setError("text", "Message can be 150 characters at most");
    ok = false;
  }

  if (ok) {
    let newId = 1;
    if (announcements.length > 0) {
      newId = announcements[announcements.length - 1].id + 1;
    }
    let today = new Date().toISOString().slice(0, 10);
    announcements.push({ id: newId, date: today, audience: audience, title: title, text: text });
    showAnnouncements();
    document.getElementById("announcementForm").reset();
    showCount("text", "textCount", 150);
    showMessage("announcementMessage", "Announcement sent to " + audience + ".", "ok");
  } else {
    showMessage("announcementMessage", "Please fix the red fields.", "bad");
  }
  return false;
}