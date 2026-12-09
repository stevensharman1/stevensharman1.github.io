
function generateFizzBuzz(event) {

    event.preventDefault();

    const firstName =
        document.getElementById("firstName").value.trim();

    const middleInitial =
        document.getElementById("middleInitial").value.trim();

    const lastName =
        document.getElementById("lastName").value.trim();

    if (middleInitial.length > 1) {
        alert("Middle initial must be one letter.");
        return;
    }

    const defaultWord =
        document.getElementById("defaultWord").value.trim();

    const count =
        Number(document.getElementById("count").value);

    const word1 =
        document.getElementById("word1").value.trim();

    const word2 =
        document.getElementById("word2").value.trim();

    const word3 =
        document.getElementById("word3").value.trim();

    const divisor1 =
        Number(document.getElementById("divisor1").value);

    const divisor2 =
        Number(document.getElementById("divisor2").value);

    const divisor3 =
        Number(document.getElementById("divisor3").value);

    let fullName = firstName;

    if (middleInitial !== "") {
        fullName += " " + middleInitial + ".";
    }

    fullName += " " + lastName;

    let html =
        `<p class="welcome-message">Welcome, ${fullName}!</p><ul style="list-style-type: none; padding-left: 0;">`;

    for (let i = 1; i <= count; i++) {

        let result = "";

        if (i % divisor1 === 0) {
            result += word1;
        }

        if (i % divisor2 === 0) {
            result += (result !== "" ? " " : "") + word2;
        }

        if (i % divisor3 === 0) {
            result += (result !== "" ? " " : "") + word3;
        }

        if (result === "") {
            result = defaultWord + " " + i;
        }

        html += `<li>${result}</li>`;
    }

    html += "</ul>";

    document.getElementById("results").innerHTML =
        `<h3 class="results-heading">Results</h3>${html}`;
}

/* The fizzBuzzForm id allows JavaScript to locate the form and process submissions. */
document.addEventListener("DOMContentLoaded", function () {

    const form =
        document.getElementById("fizzBuzzForm");

    form.addEventListener("submit", generateFizzBuzz);

});
