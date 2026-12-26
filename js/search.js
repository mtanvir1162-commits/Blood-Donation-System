let key = document.getElementById("key");
let table = document.getElementById("result");

key.addEventListener("input", function () {
    let xhttp = new XMLHttpRequest();

    xhttp.onload = function () {
        let rows = JSON.parse(this.responseText);
        table.innerHTML = "";
        if (rows.length == 0) table.insertRow().insertCell().textContent = "Nothing found.";

        rows.forEach(function (item) {
            let row = table.insertRow();
            row.insertCell().textContent = item.name;

            if (item.blood_group) {
                row.insertCell().textContent = item.blood_group;
                row.insertCell().textContent = item.address;
                let button = document.createElement("button");
                button.textContent = "Select";
                button.onclick = function () {
                    document.getElementById("donor_id").value = item.id;
                    document.getElementById("selected").textContent = "Selected donor: " + item.name;
                };
                row.insertCell().appendChild(button);
            } else {
                row.insertCell().textContent = item.email;
                row.insertCell().textContent = item.role;
            }
        });
    };

    xhttp.open("GET", "../control/search_control.php?key=" + encodeURIComponent(key.value));
    xhttp.send();
});
