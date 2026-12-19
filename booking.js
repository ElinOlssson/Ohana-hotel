const arrival = document.querySelector(".arrival");
const departure = document.querySelector(".departure");

arrival.addEventListener("change", () => {
  if (arrival.value === "") {
    departure.min = "2027-01-02"; //om arrivalfältet är tomt/rensas nollställs departure tillbaka till 01.02
    return;
  }
  const arrivalDate = new Date(arrival.value); //omvandlar datumet från sträng till dateformat
  arrivalDate.setDate(arrivalDate.getDate() + 1); //setdate ändrar dagnummet innanför(), ämdrar arrivalDate till dagensdatum +1
  departure.min = arrivalDate.toISOString().slice(0, 10); //sätter vilkor min så departure datumet inte kan vara mindre än arrivals datum +1
  if (arrival.value >= departure.value) {
    departure.value = "";
  }
});

departure.addEventListener("change", () => {
  if (departure.value <= arrival.value) {
    departure.value = "";
  }
});

const navigation = performance.getEntriesByType("navigation")[0];

if (navigation.type === "reload" && window.location.search !== "") {
  window.location.replace(window.location.pathname);
}

