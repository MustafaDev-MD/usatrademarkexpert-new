(function () {
    "use strict";

    var form = document.getElementById("lookupForm");
    var input = form && form.querySelector('input[name="lk_mark"]');
    var button = document.getElementById("searchButton");
    var results = document.getElementById("searchResults");
    var status = document.getElementById("searchStatus");
    var body = document.getElementById("searchResultsBody");

    if (!form || !input || !button || !results || !status || !body) {
        return;
    }

    function showMessage(message) {
        var row = document.createElement("tr");
        var cell = document.createElement("td");
        cell.colSpan = 4;
        cell.textContent = message;
        row.appendChild(cell);
        body.replaceChildren(row);
    }

    function addResultRow(mark) {
        var row = document.createElement("tr");
        var owner = Array.isArray(mark.owners) && mark.owners.length > 0
            ? mark.owners[0].partyName
            : "N/A";
        var values = [mark.markIdentification, owner, mark.serialNumber, mark.filingDate];

        values.forEach(function (value) {
            var cell = document.createElement("td");
            cell.textContent = value == null || value === "" ? "—" : String(value);
            row.appendChild(cell);
        });

        body.appendChild(row);
    }

    form.addEventListener("submit", async function (event) {
        event.preventDefault();

        var keyword = input.value.trim();
        if (!keyword) {
            input.focus();
            return;
        }

        results.hidden = false;
        status.textContent = "Searching the trademark database…";
        showMessage("Searching…");
        button.disabled = true;
        button.textContent = "Searching…";
        form.setAttribute("aria-busy", "true");

        var controller = new AbortController();
        var timeout = window.setTimeout(function () {
            controller.abort();
        }, 15000);
        var searchUrl = "https://innova-labs.net:9094/trademarks/search?name="
            + encodeURIComponent(keyword)
            + "&page=1&count=5";

        try {
            var response = await fetch(searchUrl, {
                method: "GET",
                headers: { Accept: "application/json" },
                signal: controller.signal
            });

            if (!response.ok) {
                throw new Error("Search provider returned HTTP " + response.status);
            }

            var data = await response.json();
            if (!data || !Array.isArray(data.elements)) {
                throw new Error("Unexpected search provider response");
            }

            var matches = data.elements.slice(0, 5);
            body.replaceChildren();

            if (matches.length === 0) {
                status.textContent = "No matches were returned. This does not establish that the name is available.";
                showMessage("No matches returned for this query.");
                return;
            }

            matches.forEach(addResultRow);
            status.textContent = "Showing " + matches.length + " possible match"
                + (matches.length === 1 ? "" : "es")
                + ". Verify each record and its current status through the official USPTO search system.";
        } catch (error) {
            console.error("Trademark search failed:", error);
            status.textContent = "The search provider could not be reached. Try again later; this is not a no-match result.";
            showMessage("Unable to connect to the trademark search service.");
        } finally {
            window.clearTimeout(timeout);
            button.disabled = false;
            button.textContent = "Search";
            form.removeAttribute("aria-busy");
        }
    });
})();
