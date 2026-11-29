// data.js - Shared data for the project

// open orders that a rider can accept (Needed for Arpon's part)
let openOrders = [
  { id: 21, pickup: "Gazipur Chowrasta", drop: "Tongi Station Road", area: "Gazipur", type: "Food", distance: 4.5, fare: 95 },
  { id: 22, pickup: "Board Bazar", drop: "Uttara Sector 3", area: "Gazipur", type: "Parcel", distance: 11.0, fare: 190 },
  { id: 23, pickup: "Mirpur 10", drop: "Banani Road 11", area: "Dhaka", type: "Document", distance: 9.0, fare: 150 },
  { id: 24, pickup: "Dhanmondi 27", drop: "Gulshan 2", area: "Dhaka", type: "Parcel", distance: 7.5, fare: 140 }
];

// rider money (Needed for Arpon's part)
let balance = 1450;
let cashoutHistory = [
  { date: "2026-11-05", method: "bKash", amount: 500 },
  { date: "2026-11-15", method: "Nagad", amount: 300 }
];