// data.js - sample data kept in arrays of objects (no database yet).
// PHP and MySQL will replace these arrays later.

// customer orders (Arafat)
let orders = [
  { id: 11, date: "2026-11-02", pickup: "Gazipur Chowrasta", drop: "Uttara Sector 7", type: "Parcel", distance: 8.5, fare: 160, status: "Delivered", rider: "Rahim" },
  { id: 12, date: "2026-11-10", pickup: "Tongi Station Road", drop: "Mirpur 10", type: "Food", distance: 12.0, fare: 210, status: "Cancelled", rider: "-" },
  { id: 13, date: "2026-11-20", pickup: "Gazipur Chowrasta", drop: "Banani Road 11", type: "Document", distance: 18.2, fare: 290, status: "On the way", rider: "Karim" },
  { id: 14, date: "2026-11-22", pickup: "Board Bazar", drop: "Dhanmondi 27", type: "Parcel", distance: 25.0, fare: 380, status: "Pending", rider: "-" }
];

// saved addresses of the customer (Arafat)
let addresses = [
  { label: "Home", place: "House 12, Road 4, Gazipur" },
  { label: "Office", place: "Level 3, Banani Road 11" }
];

// open orders that a rider can accept (Imran)
let openOrders = [
  { id: 21, pickup: "Gazipur Chowrasta", drop: "Tongi Station Road", area: "Gazipur", type: "Food", distance: 4.5, fare: 95 },
  { id: 22, pickup: "Board Bazar", drop: "Uttara Sector 3", area: "Gazipur", type: "Parcel", distance: 11.0, fare: 190 },
  { id: 23, pickup: "Mirpur 10", drop: "Banani Road 11", area: "Dhaka", type: "Document", distance: 9.0, fare: 150 },
  { id: 24, pickup: "Dhanmondi 27", drop: "Gulshan 2", area: "Dhaka", type: "Parcel", distance: 7.5, fare: 140 }
];

// rider money (Imran)
let balance = 1450;
let cashoutHistory = [
  { date: "2026-11-05", method: "bKash", amount: 500 },
  { date: "2026-11-15", method: "Nagad", amount: 300 }
];

// ---------- admin data (Arafat) ----------

// all orders of all customers
let adminOrders = [
  { id: 11, date: "2026-11-02", customer: "Nusrat Jahan", pickup: "Gazipur Chowrasta", drop: "Uttara Sector 7", type: "Parcel", fare: 160, status: "Delivered", rider: "Rahim" },
  { id: 12, date: "2026-11-10", customer: "Nusrat Jahan", pickup: "Tongi Station Road", drop: "Mirpur 10", type: "Food", fare: 210, status: "Cancelled", rider: "-" },
  { id: 13, date: "2026-11-20", customer: "Nusrat Jahan", pickup: "Gazipur Chowrasta", drop: "Banani Road 11", type: "Document", fare: 290, status: "On the way", rider: "Karim" },
  { id: 14, date: "2026-11-22", customer: "Nusrat Jahan", pickup: "Board Bazar", drop: "Dhanmondi 27", type: "Parcel", fare: 380, status: "Pending", rider: "-" },
  { id: 15, date: "2026-11-23", customer: "Sabbir Hasan", pickup: "Mirpur 10", drop: "Gulshan 2", type: "Food", fare: 150, status: "Pending", rider: "-" },
  { id: 16, date: "2026-11-24", customer: "Mim Akter", pickup: "Uttara Sector 3", drop: "Tongi Station Road", type: "Parcel", fare: 175, status: "On the way", rider: "Sumon" },
  { id: 17, date: "2026-11-24", customer: "Sabbir Hasan", pickup: "Banani Road 11", drop: "Mirpur 10", type: "Document", fare: 120, status: "Delivered", rider: "Rahim" }
];

// all riders
let riders = [
  { id: 1, name: "Rahim Uddin", phone: "01711111111", area: "Gazipur", vehicle: "Motorbike", status: "Approved" },
  { id: 2, name: "Karim Mia", phone: "01822222222", area: "Dhaka", vehicle: "Bicycle", status: "Approved" },
  { id: 3, name: "Sumon Das", phone: "01933333333", area: "Gazipur", vehicle: "Motorbike", status: "Pending" },
  { id: 4, name: "Jabed Hossain", phone: "01644444444", area: "Dhaka", vehicle: "Car", status: "Pending" },
  { id: 5, name: "Tanvir Ahmed", phone: "01555555555", area: "Dhaka", vehicle: "Motorbike", status: "Blocked" }
];

// announcements written by the admin
let announcements = [
  { id: 1, date: "2026-11-20", audience: "All", title: "Friday service hours", text: "On Friday the service is open from 10 am to 10 pm." }
];

// fare rates: the admin changes them, the customer fare calculation reads them
function getRates() {
  let rates = { base: 40, perKm: 12, perKg: 8 };
  try {
    let saved = localStorage.getItem("peyadaRates");
    if (saved != null) {
      rates = JSON.parse(saved);
    }
  } catch (e) {
    // storage not available, so the default rates stay
  }
  return rates;
}

function saveRates(rates) {
  try {
    localStorage.setItem("peyadaRates", JSON.stringify(rates));
  } catch (e) {
    // storage not available, the new rates work only until the page is closed
  }
}
