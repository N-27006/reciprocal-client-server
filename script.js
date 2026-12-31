// Client: sends the number to the server and shows the reply
const form = document.getElementById("calcForm");
const input = document.getElementById("number");
const resultText = document.getElementById("result");
const historyBody = document.getElementById("history");
const SERVER_URL = "server/calculate.php";

form.addEventListener("submit", async (event) => {
    event.preventDefault();

    try {
        // POST request: send the number
        const response = await fetch(SERVER_URL, {
            method: "POST",
            body: new FormData(form)
        });
        const data = await response.json();

        if (data.error) {
            resultText.textContent = data.error;
            return;
        }

        resultText.textContent =
            "Reciprocal of " + data.number + " is " + data.reciprocal;
        loadHistory();
    } catch (error) {
        resultText.textContent = "Could not reach the server. Is Apache running?";
    }
});

// GET request: fetch saved calculations
async function loadHistory() {
    try {
        const response = await fetch(SERVER_URL);
        const rows = await response.json();

        if (!Array.isArray(rows) || rows.length === 0) {
            return;
        }

        historyBody.innerHTML = "";
        rows.forEach((row) => {
            const tr = document.createElement("tr");
            [Number(row.input_number), Number(row.reciprocal), row.created_at]
                .forEach((value) => {
                    const td = document.createElement("td");
                    td.textContent = value;
                    tr.appendChild(td);
                });
            historyBody.appendChild(tr);
        });
    } catch (error) {
        console.error("History could not be loaded", error);
    }
}

loadHistory();