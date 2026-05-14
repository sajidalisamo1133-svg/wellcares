 async function getData() {
  let res = await fetch("https://disease.sh/v3/covid-19/all");
  let data = await res.json();

  document.getElementById("cases").innerText = data.cases.toLocaleString();
  document.getElementById("recovered").innerText = data.recovered.toLocaleString();
  document.getElementById("deaths").innerText = data.deaths.toLocaleString();
}

getData();