<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reciprocal of a Number</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card">
        <h1>Reciprocal of a Number</h1>
        <p class="subtitle">Using Client-Server Architecture</p>

        <!-- onsubmit="return false" stops page reload until we connect the server -->
        <form id="calcForm" onsubmit="return false">
            <label for="number">Enter a number</label>
            <input type="number" id="number" name="number" step="any" placeholder="Example: 5" required>
            <button type="submit">Calculate</button>
        </form>

        <section class="result">
            <h2>Result</h2>
            <p id="result">Your answer will appear here</p>
        </section>

        <section>
            <h2>History</h2>
            <table>
                <thead>
                    <tr>
                        <th>Number</th>
                        <th>Reciprocal</th>
                        <th>Date and time</th>
                    </tr>
                </thead>
                <tbody id="history">
                    <tr><td colspan="3">No calculations yet</td></tr>
                </tbody>
            </table>
        </section>
    </main>

    <script src="script.js"></script>
</body>
</html>