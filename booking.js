const arrival = document.querySelector(".arrival");
const departure = document.querySelector(".departure");

arrival.addEventListener("change", () => {
  const arrivalDate = new Date(arrival.value);
  arrivalDate.setUTCDate(arrivalDate.getUTCDate() + 1);
  departure.min = arrivalDate.toISOString().slice(0, 10);
  if (arrival.value >= departure.value) {
    departure.value = "";
  }
});

departure.addEventListener("change", () => {
  if (departure.value <= arrival.value) {
    departure.value = "";
  }
});
